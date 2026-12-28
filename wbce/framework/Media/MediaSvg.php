<?php
/**
 * framework/Media/MediaSvg.php — class MediaSvg
 *
 * Size of an SVG, and what is done to one before it goes into the media folder.
 *
 * @package    WBCE\Media
 * @author     Christian M. Stefan  (https://www.wbEasy.de)
 * @copyright  2026 Christian M. Stefan
 * @copyright  2026 WBCE CMS Project
 * @since      WBCE 1.7.0
 * @license    GNU/GPL v2 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

defined('WB_PATH') or die('No direct access');

/**
 * An SVG is a document: it may hold script, other HTML and addresses of other
 * servers. prepare() lets through what draws and nothing else, and adds what a
 * browser needs to show and scale the file.
 *
 * Only elements in ELEMENTS stay; a list of what is forbidden would always miss
 * something. media/.htaccess, which stops script in files that are opened
 * directly, remains the second line of defence.
 */
final class MediaSvg
{
    /** size() reads this much; the <svg> tag has to be within it. */
    private const HEAD = 65536;

    /** Largest file (bytes) that is accepted. */
    private const LARGE = 33554432;

    private const NS    = 'http://www.w3.org/2000/svg';
    private const XLINK = 'http://www.w3.org/1999/xlink';
    private const XML   = 'http://www.w3.org/XML/1998/namespace';

    /** Units in px. Percent and em depend on the page, so they say nothing here. */
    private const UNITS = ['' => 1, 'px' => 1, 'pt' => 4 / 3, 'pc' => 16, 'mm' => 96 / 25.4, 'cm' => 96 / 2.54, 'in' => 96];

    /** Not in it, as they are no drawing: script, foreignObject, iframe, audio, video, handler. */
    private const ELEMENTS = [
        'svg', 'g', 'defs', 'symbol', 'use', 'switch', 'a', 'view', 'title', 'desc', 'metadata', 'style',
        'path', 'rect', 'circle', 'ellipse', 'line', 'polyline', 'polygon', 'image',
        'text', 'tspan', 'tref', 'textPath', 'altGlyph', 'altGlyphDef', 'altGlyphItem', 'glyphRef',
        'font', 'font-face', 'font-face-src', 'font-face-name', 'glyph', 'missing-glyph', 'hkern', 'vkern',
        'marker', 'mask', 'clipPath', 'pattern', 'linearGradient', 'radialGradient', 'stop', 'solidcolor',
        'meshgradient', 'meshrow', 'meshpatch', 'mesh', 'hatch', 'hatchpath', 'color-profile',
        'animate', 'animateColor', 'animateMotion', 'animateTransform', 'mpath', 'set',
        'filter', 'feBlend', 'feColorMatrix', 'feComponentTransfer', 'feComposite', 'feConvolveMatrix',
        'feDiffuseLighting', 'feDisplacementMap', 'feDistantLight', 'feDropShadow', 'feFlood', 'feFuncA',
        'feFuncB', 'feFuncG', 'feFuncR', 'feGaussianBlur', 'feImage', 'feMerge', 'feMergeNode', 'feMorphology',
        'feOffset', 'fePointLight', 'feSpecularLighting', 'feSpotLight', 'feTile', 'feTurbulence',
    ];

    /** Notes of drawing programs (layers, guides, author), which browsers ignore. */
    private const NOTES = '~^(?:http://www\.inkscape\.org/|http://sodipodi\.|http://(?:www\.)?serif\.com/|https://www\.affinity\.studio/'
        . '|http://www\.w3\.org/1999/02/22-rdf-syntax-ns#|http://creativecommons\.org/ns#|http://web\.resource\.org/cc/|http://purl\.org/dc/)~';

    /**
     * Width and height in px as the file states them, else those of its
     * viewBox; null if it has neither.
     *
     * @return array{0: int, 1: int}|null
     */
    public static function size(string $file): ?array
    {
        $tag = self::tag((string) @file_get_contents($file, false, null, 0, self::HEAD));
        if ($tag === null) {
            return null;
        }
        $attr = self::attributes($tag[0]);
        $w    = self::pixels($attr['width'] ?? '');
        $h    = self::pixels($attr['height'] ?? '');
        $box  = self::viewBox($attr['viewBox'] ?? '');
        if ($box !== null && (!$w || !$h)) {
            [$w, $h] = match (true) {
                $w > 0  => [$w, $w * $box[1] / $box[0]],
                $h > 0  => [$h * $box[0] / $box[1], $h],
                default => $box,
            };
        }
        return $w && $h ? [max(1, (int) round($w)), max(1, (int) round($h))] : null;
    }

    /**
     * Make a received SVG ready before it is saved: only what draws, in UTF-8,
     * with namespaces and a viewBox. The file is replaced.
     *
     * Without PHP's DOM extension nothing is removed.
     *
     * @throws DomainException message = key of MEDIA_LIBRARY; ERR_NO_IMAGE for
     *                         everything that cannot be read as an SVG
     */
    public static function prepare(string $file): void
    {
        $size = (int) @filesize($file);
        if ($size > self::LARGE || !self::fitsInMemory(4 * $size)) {
            throw new DomainException('ERR_TOO_LARGE');
        }
        $was = (string) @file_get_contents($file);
        // measured: what an element and an attribute take in the document
        if (!self::fitsInMemory(4 * $size + 600 * substr_count($was, '<') + 300 * substr_count($was, '='))) {
            throw new DomainException('ERR_TOO_LARGE');
        }
        $code = self::withoutDoctype(self::toUtf8($was) ?? '');
        $code = $code === null ? null : self::withoutComments($code);
        $code = $code === null ? null : self::complete($code);
        if ($code !== null && class_exists(DOMDocument::class)) {
            $code = self::clean($code);
        }
        if ($code === null) {
            throw new DomainException('ERR_NO_IMAGE');
        }
        if ($code !== $was && @file_put_contents($file, $code) !== strlen($code)) {
            throw new DomainException('ERR_WRITE');
        }
    }

    // ── Text ────────────────────────────────────────────────────────────────

    /** The code in UTF-8 and without XML declaration; null for an encoding no drawing program uses. */
    private static function toUtf8(string $code): ?string
    {
        $from = match (true) {
            str_starts_with($code, "\xFF\xFE") => 'UTF-16LE',
            str_starts_with($code, "\xFE\xFF") => 'UTF-16BE',
            default                            => '',
        };
        if ($from !== '') {
            $code = (string) @iconv($from, 'UTF-8', substr($code, 2));
        } elseif (preg_match('/^\s*<\?xml\s[^>]*?encoding\s*=\s*["\']([^"\']*)["\']/', $code, $m)) {
            $from = strtolower($m[1]);
            if (preg_match('/^(?:iso-8859-\d+|windows-125\d)$/', $from)) {
                $code = (string) @iconv($from, 'UTF-8', $code);
            } elseif (!in_array($from, ['utf-8', 'utf8', 'utf-16', 'us-ascii', 'ascii'], true)) {
                return null;
            }
        }
        $code = (string) preg_replace('/^\xEF\xBB\xBF/', '', $code);
        if (!preg_match('//u', $code)) {             // says UTF-8 and is not
            $code = (string) @iconv('WINDOWS-1252', 'UTF-8//IGNORE', $code);
        }
        return (string) preg_replace('/^\s*<\?xml\s[^>]*\?>\s*/', '', $code);
    }

    /**
     * Without doctype. Illustrator puts namespaces into entities, so simple ones
     * are filled in; done here, the parser never meets an entity that opens a
     * file or grows without end.
     */
    private static function withoutDoctype(string $code): ?string
    {
        $quoted  = '"[^"]*+"|\'[^\']*+\'';
        $doctype = '/\A((?:\s++|<\?.*?\?>|<!--.*?-->)*+)<!DOCTYPE((?:[^>\["\']++|' . $quoted . '|\[(?:<!--.*?-->|[^\]"\'<]++|' . $quoted . '|<)*+\])*+)>/is';
        if (preg_match($doctype, $code, $m)) {
            $code = $m[1] . substr($code, strlen($m[0]));
            preg_match_all('/<!ENTITY\s+([\w.:-]+)\s+(?:"([^"&<%]{0,500})"|\'([^\'&<%]{0,500})\')\s*>/', $m[2], $all, PREG_SET_ORDER);
            $entities = [];
            $growth   = 0;
            foreach ($all as $e) {
                $entities['&' . $e[1] . ';'] = $e[3] ?? $e[2];
                $growth += substr_count($code, '&' . $e[1] . ';') * strlen($e[3] ?? $e[2]);
            }
            if ($growth > 1048576) {
                return null;
            }
            $code = $entities ? strtr($code, $entities) : $code;
        }
        return stripos($code, '<!DOCTYPE') === false ? $code : null;
    }

    /**
     * Without comments and processing instructions, which could end earlier if the
     * SVG is written into an HTML page; null if one has no end. Not left to the
     * parser: for every "--" in a comment it copies the comment into
     * an error message, so a small file could keep it busy for minutes.
     */
    private static function withoutComments(string $code): ?string
    {
        $clean = '';
        $from  = 0;
        while (preg_match('/<(?:!--|\?|!\[CDATA\[)/', $code, $m, PREG_OFFSET_CAPTURE, $from)) {
            [$open, $at] = $m[0];
            $close = ['<!--' => '-->', '<?' => '?>'][$open] ?? ']]>';
            $end   = strpos($code, $close, $at + strlen($open));
            if ($end === false) {
                return null;
            }
            $end   += strlen($close);
            $clean .= substr($code, $from, ($close === ']]>' ? $end : $at) - $from);
            $from   = $end;
        }
        return $clean . substr($code, $from);
    }

    /**
     * Add what code copied from an HTML page often lacks: the namespaces, without
     * which browsers show nothing, and the viewBox, without which it does not scale.
     */
    private static function complete(string $code): string
    {
        $tag = self::tag($code);
        if ($tag === null) {
            return $code;
        }
        $attr = self::attributes($tag[0]);
        $add  = isset($attr['xmlns']) ? '' : ' xmlns="' . self::NS . '"';
        if (!isset($attr['xmlns:xlink']) && preg_match('/\sxlink:\w+\s*=/', $code) && !str_contains($code, 'xmlns:xlink')) {
            $add .= ' xmlns:xlink="' . self::XLINK . '"';
        }
        $w = self::pixels($attr['width'] ?? '');
        $h = self::pixels($attr['height'] ?? '');
        if (!isset($attr['viewBox']) && $w && $h) {
            $add .= ' viewBox="0 0 ' . round($w, 3) . ' ' . round($h, 3) . '"';
        }
        return $add === '' ? $code : substr_replace($code, $add, $tag[1] + 4, 0);
    }

    /** @return array{0: string, 1: int}|null the <svg …> tag and where it starts */
    private static function tag(string $head): ?array
    {
        // before it may stand: XML declaration, comments, doctype (with entities)
        $before = '(?:\s++|<\?.*?\?>|<!--.*?-->|<!(?i:DOCTYPE)(?:[^>\[]++|\[[^\]]*+\])*+>)*+';
        $found  = preg_match('/\A(?:\xEF\xBB\xBF)?' . $before . '\K<svg(?=[\s\/>])(?:[^>"\']++|"[^"]*+"|\'[^\']*+\')*+>/s', $head, $m, PREG_OFFSET_CAPTURE);
        return $found === 1 ? $m[0] : null;
    }

    /** @return array<string, string> */
    private static function attributes(string $tag): array
    {
        preg_match_all('/([^\s=<>\/"\']+)\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/', $tag, $all, PREG_SET_ORDER);
        $attr = [];
        foreach ($all as $m) {
            $attr[$m[1]] = $m[3] ?? $m[2];
        }
        return $attr;
    }

    /** '10mm' => 37.8; 0 for nothing and for units that depend on the page. */
    private static function pixels(string $value): float
    {
        return preg_match('/^\s*(\d*\.?\d+)\s*([a-z]*)\s*$/i', $value, $m)
            ? (float) $m[1] * (self::UNITS[strtolower($m[2])] ?? 0)
            : 0.0;
    }

    /** @return array{0: float, 1: float}|null its width and height */
    private static function viewBox(string $value): ?array
    {
        $n = preg_split('/[\s,]+/', trim($value));
        return count($n) === 4 && is_numeric($n[2]) && is_numeric($n[3]) && $n[2] > 0 && $n[3] > 0
            ? [(float) $n[2], (float) $n[3]]
            : null;
    }

    // ── Document ────────────────────────────────────────────────────────────

    /** Only what is allowed; null if it is no SVG. */
    private static function clean(string $code): ?string
    {
        if (trim($code) === '') {
            return null;
        }
        // PARSEHUGE only for large embedded images; it lifts other limits as well
        $flags  = LIBXML_NONET | LIBXML_COMPACT | (strlen($code) > 9000000 ? LIBXML_PARSEHUGE : 0);
        $before = libxml_use_internal_errors(true);
        $dom    = new DOMDocument();
        // not with $dom->recover, which is slow; browsers do not show a faulty SVG either
        $read   = $dom->loadXML($code, $flags);
        libxml_clear_errors();
        libxml_use_internal_errors($before);
        $root = $read ? $dom->documentElement : null;
        if ($root === null || $root->localName !== 'svg' || $root->namespaceURI !== self::NS) {
            return null;
        }

        $open = [$root];
        while ($node = array_pop($open)) {
            self::cleanAttributes($node);
            foreach (iterator_to_array($node->childNodes) as $child) {
                if ($child instanceof DOMElement && self::isAllowed($child)) {
                    $open[] = $child;
                } elseif ($child instanceof DOMCdataSection) {
                    $node->replaceChild($dom->createTextNode($child->data), $child);
                } elseif (!$child instanceof DOMText) {
                    $node->removeChild($child);
                }
            }
            if ($node->localName === 'style') {
                $css  = $node->textContent;
                $safe = self::cleanCss($css);
                if ($safe !== $css) {
                    while ($node->firstChild) {
                        $node->removeChild($node->firstChild);
                    }
                    $safe === '' || $node->appendChild($dom->createTextNode($safe));
                }
            }
        }
        $dom->encoding = 'UTF-8';
        return $dom->saveXML($root) . "\n";
    }

    private static function isAllowed(DOMElement $node): bool
    {
        if ($node->namespaceURI !== self::NS) {
            return $node->namespaceURI !== null && preg_match(self::NOTES, $node->namespaceURI) === 1;
        }
        return in_array($node->localName, self::ELEMENTS, true)
            // an animation may put in a link what is not allowed to stand there
            && !preg_match('/href|^\s*on/i', $node->getAttribute('attributeName'));
    }

    private static function cleanAttributes(DOMElement $node): void
    {
        foreach (iterator_to_array($node->attributes) as $attr) {
            $name  = $attr->localName;
            $space = $attr->namespaceURI;
            $keep  = match (true) {
                $space === null, $space === self::XLINK => !str_contains($attr->nodeName, ':') || $space !== null,
                $space === self::XML                    => $name !== 'base',
                default                                 => preg_match(self::NOTES, $space) === 1,
            };
            if ($keep && in_array(strtolower($name), ['href', 'src'], true)) {
                $keep = self::isSafeLink($node->localName, $attr->value);
            }
            if (!$keep || stripos($name, 'on') === 0) {
                $node->removeAttributeNode($attr);
            } elseif ($space === null && preg_match('/url|image-set|\\\\/i', $attr->value)) {
                $safe = self::cleanCss($attr->value);
                if ($safe !== $attr->value) {
                    $node->setAttribute($name, $safe);
                }
            }
        }
    }

    /** Parts of the drawing itself, embedded images, and for <a> ordinary addresses. */
    private static function isSafeLink(string $element, string $value): bool
    {
        // browsers leave out line breaks and tabs in an address
        $value = (string) preg_replace('/[\x00-\x20]+/', '', substr($value, 0, 2000));
        return $value === '' || $value[0] === '#' || match ($element) {
            'a'                => preg_match('~^(?:https?:|mailto:|tel:|[^:]*$)~i', $value) === 1,
            'image', 'feImage' => preg_match('~^data:image/(?:png|jpe?g|gif|webp|avif|bmp|svg\+xml)[;,]~i', $value) === 1,
            default            => false,
        };
    }

    /** CSS without addresses of other servers. */
    private static function cleanCss(string $css): string
    {
        // u\72l( is url( as well
        $plain = (string) preg_replace_callback(
            '/\\\\(?:([0-9a-f]{1,6})\s?|([g-z]))/i',
            static fn (array $m): string => isset($m[2]) ? $m[2] : (hexdec($m[1]) >= 32 && hexdec($m[1]) < 127 ? chr((int) hexdec($m[1])) : $m[0]),
            $css
        );
        if ($plain !== $css && preg_match('/url|import|image-set/i', $plain)) {
            $css = $plain;
        }
        return (string) preg_replace([
            '/@import[^;]*;?/i',
            '/(?:-webkit-)?image-set\([^;}]*/i',
            '/url\(\s*+(?!["\']?\s*+(?:#|data:|http:\/\/www\.w3\.org\/))(?:"[^"]*(?:"|$)|\'[^\']*(?:\'|$)|[^)"\']*)\s*(?:\)|$)/i',
        ], ['', 'none', 'none'], $css);
    }

    private static function fitsInMemory(int $bytes): bool
    {
        $limit = trim((string) ini_get('memory_limit'));
        if ((int) $limit <= 0) {
            return true;
        }
        $limit = (int) $limit * match (strtolower(substr($limit, -1))) {
            'g' => 1 << 30, 'm' => 1 << 20, 'k' => 1 << 10, default => 1,
        };
        return $bytes < $limit - memory_get_usage(true);
    }
}
