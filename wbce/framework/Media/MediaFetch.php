<?php
/**
 * framework/Media/MediaFetch.php — class MediaFetch
 *
 * Fetches a file from an internet address into the media library.
 * For modules: optional — whenever an address comes from a user.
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
 * Lets the server download a file and saves it like an upload.
 *
 *   $path = (new MediaFetch($library))->fetch('https://example.com/foto.jpg', 'bilder');
 *
 * The server stands where the user does not: behind the firewall, next to the
 * database and the router. So an address may only lead to the public internet.
 * Every host is looked up first, all of its addresses have to be public, and
 * the connection goes to exactly the address that was checked; the same again
 * for every redirect. No other protocols, ports, or names and passwords in the
 * address.
 *
 * Who may do this in the media library is the setting "fetch_url" (MediaConfig);
 * it is not asked here.
 */
final class MediaFetch
{
    /** Largest file in bytes. */
    public const MAX_BYTES = 268435456;

    private const REDIRECTS = 5;

    /** Seconds for one file, and until a server has to answer. */
    private const TIME    = 300;
    private const CONNECT = 10;

    private const PORTS = ['http' => 80, 'https' => 443];

    /** Endings by content, for addresses like /download?id=7; the first one is given. */
    private const TYPES = [
        'image/jpeg'         => ['jpg', 'jpeg'],
        'image/png'          => ['png'],
        'image/gif'          => ['gif'],
        'image/webp'         => ['webp'],
        'image/avif'         => ['avif'],
        'image/bmp'          => ['bmp'],
        'image/x-ms-bmp'     => ['bmp'],
        'image/svg+xml'      => ['svg'],
        'application/pdf'    => ['pdf'],
        'application/zip'    => ['zip'],
        'video/mp4'          => ['mp4'],
        'video/webm'         => ['webm'],
        'video/quicktime'    => ['mov'],
        'audio/mpeg'         => ['mp3'],
        'audio/ogg'          => ['ogg'],
        'audio/x-wav'        => ['wav'],
        'audio/x-m4a'        => ['m4a'],
        'audio/flac'         => ['flac'],
    ];

    private string $dir;

    /** @var Closure(string): list<string> */
    private Closure $lookup;

    /**
     * @param ?string  $dir    another place for unfinished files (tests)
     * @param ?Closure $lookup host name => IP addresses (tests)
     */
    public function __construct(private MediaLibrary $library, ?string $dir = null, ?Closure $lookup = null)
    {
        $this->dir    = $dir ?? WB_PATH . '/var/media_uploads';
        $this->lookup = $lookup ?? self::resolve(...);
    }

    /** Whether this server can do it. */
    public static function available(): bool
    {
        return function_exists('curl_init');
    }

    /**
     * Fetch a file and return its path in the library.
     *
     * @throws DomainException message = key of MEDIA_LIBRARY
     */
    public function fetch(string $url, string $folder): string
    {
        if (!self::available()) {
            throw new DomainException('ERR_FETCH_OFF');
        }
        $this->library->checkUpload($folder, 'file.jpg');   // the right to upload there; the name comes later
        if (function_exists('set_time_limit')) {
            @set_time_limit(self::TIME + 60);
        }
        if (!is_dir($this->dir) && !@mkdir($this->dir, defined('OCTAL_DIR_MODE') ? OCTAL_DIR_MODE : 0755, true) && !is_dir($this->dir)) {
            throw new DomainException('ERR_WRITE');
        }
        $part = $this->dir . '/' . bin2hex(random_bytes(32)) . '.part';   // MediaUpload clears away old ones
        try {
            $answer = $this->download(trim($url), $part);
            return $this->library->addFile($folder, self::nameFor($answer['url'], $answer['disposition'], $part), $part);
        } finally {
            if (is_file($part)) {
                @unlink($part);
            }
        }
    }

    // ── Addresses ───────────────────────────────────────────────────────────

    /**
     * Check an address before anything is sent there.
     *
     * @return array{url: string, host: string, port: int, ip: string}
     * @throws DomainException
     */
    public function check(string $url): array
    {
        // control characters, spaces and "\" are read differently by different programs
        $parts = preg_match('/[\x00-\x20\x7F\\\\]/', $url) ? false : parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host   = strtolower(trim((string) ($parts['host'] ?? ''), '[]'));
        if (!$parts || !isset(self::PORTS[$scheme]) || $host === '' || isset($parts['user']) || isset($parts['pass'])) {
            throw new DomainException('ERR_URL');
        }
        $port = $parts['port'] ?? self::PORTS[$scheme];
        if ($port !== self::PORTS[$scheme]) {
            throw new DomainException('ERR_URL_HOST');
        }
        if (preg_match('/[^\x21-\x7E]/', $host)) {
            $host = function_exists('idn_to_ascii') ? (string) idn_to_ascii($host, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) : '';
        }
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $ips = [$host];
        } else {
            // "2130706433", "0x7f.1", "127.1": other ways to write an IP address
            $name = rtrim($host, '.');
            if (!preg_match('/^(?!-)[a-z0-9_-]+(\.[a-z0-9_-]+)+$/', $name) || preg_match('/(^|\.)(\d+|0x[0-9a-f]*)$/', $name)) {
                throw new DomainException('ERR_URL_HOST');
            }
            $ips = ($this->lookup)($name);
            if (!$ips) {
                throw new DomainException('ERR_URL_GONE');
            }
        }
        foreach ($ips as $ip) {
            if (!self::isPublic($ip)) {
                throw new DomainException('ERR_URL_HOST');
            }
        }
        $path  = preg_replace_callback('/[^\x21-\x7E]/', static fn (array $m): string => rawurlencode($m[0]), $parts['path'] ?? '/');
        $query = preg_replace_callback('/[^\x21-\x7E]/', static fn (array $m): string => rawurlencode($m[0]), $parts['query'] ?? '');
        $shown = str_contains($host, ':') ? '[' . $host . ']' : $host;
        return [
            'url'  => $scheme . '://' . $shown . $path . ($query === '' ? '' : '?' . $query),
            'host' => $host,
            'port' => $port,
            'ip'   => $ips[0],
        ];
    }

    /** Whether an IP address belongs to the public internet. */
    public static function isPublic(string $ip): bool
    {
        $bytes = @inet_pton($ip);
        if ($bytes === false) {
            return false;
        }
        if (strlen($bytes) === 4) {
            foreach ([
                '0.0.0.0/8', '10.0.0.0/8', '100.64.0.0/10', '127.0.0.0/8', '169.254.0.0/16', '172.16.0.0/12',
                '192.0.0.0/24', '192.0.2.0/24', '192.88.99.0/24', '192.168.0.0/16', '198.18.0.0/15',
                '198.51.100.0/24', '203.0.113.0/24', '224.0.0.0/3',
            ] as $range) {
                if (self::within($bytes, $range)) {
                    return false;
                }
            }
            return true;
        }
        // Only what is given out as public; the rest is local, or an IPv4 address in disguise
        return self::within($bytes, '2000::/3') && !self::within($bytes, '2001::/23')
            && !self::within($bytes, '2001:db8::/32') && !self::within($bytes, '2002::/16') && !self::within($bytes, '3fff::/20');
    }

    private static function within(string $bytes, string $range): bool
    {
        [$net, $bits] = explode('/', $range);
        $net  = (string) inet_pton($net);
        $full = intdiv((int) $bits, 8);
        $rest = (int) $bits % 8;
        return strncmp($bytes, $net, $full) === 0
            && ($rest === 0 || (ord($bytes[$full]) ^ ord($net[$full])) >> (8 - $rest) === 0);
    }

    /** @return list<string> all addresses of a host, IPv4 first */
    private static function resolve(string $host): array
    {
        $ips = @gethostbynamel($host) ?: [];
        foreach (function_exists('dns_get_record') ? (@dns_get_record($host, DNS_AAAA) ?: []) : [] as $record) {
            $ips[] = $record['ipv6'];
        }
        return $ips;
    }

    // ── Download ────────────────────────────────────────────────────────────

    /** @return array{url: string, disposition: string} the last address and its Content-Disposition */
    private function download(string $url, string $target): array
    {
        for ($i = 0; $i <= self::REDIRECTS; $i++) {
            $to     = $this->check($url);
            $answer = $this->request($to, $target);
            if ($answer['location'] === '') {
                return ['url' => $to['url'], 'disposition' => $answer['disposition']];
            }
            $url = self::absolute($answer['location'], $to['url']);
        }
        throw new DomainException('ERR_URL_GONE');
    }

    /** @return array{location: string, disposition: string} location: where to go on, '' = the file is there */
    private function request(array $to, string $target): array
    {
        $file = @fopen($target, 'wb');
        if (!$file) {
            throw new DomainException('ERR_WRITE');
        }
        $headers = [];
        $error   = '';
        $size    = 0;
        $limit   = $this->limit();
        $curl    = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $to['url'],
            CURLOPT_PROTOCOLS      => CURLPROTO_HTTP | CURLPROTO_HTTPS,
            CURLOPT_FOLLOWLOCATION => false,           // download() does, and checks
            CURLOPT_PROXY          => '',              // it would look up the host by itself
            // the address that was checked, not what the name leads to by now
            CURLOPT_RESOLVE        => [$to['host'] . ':' . $to['port'] . ':' . (str_contains($to['ip'], ':') ? '[' . $to['ip'] . ']' : $to['ip'])],
            CURLOPT_CONNECTTIMEOUT => self::CONNECT,
            CURLOPT_TIMEOUT        => self::TIME,
            CURLOPT_LOW_SPEED_LIMIT => 512,
            CURLOPT_LOW_SPEED_TIME => 30,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_USERAGENT      => 'WBCE CMS',
            CURLOPT_HTTPHEADER     => ['Accept: */*'],
            CURLOPT_HEADERFUNCTION => static function ($curl, string $line) use (&$headers, &$error, $limit): int {
                if (str_starts_with($line, 'HTTP/')) {
                    $headers = [];                     // "100 Continue" comes before the real answer
                    if (!self::isPublic((string) curl_getinfo($curl, CURLINFO_PRIMARY_IP))) {
                        $error = 'ERR_URL_HOST';
                        return -1;
                    }
                } elseif (str_contains($line, ':')) {
                    [$name, $value] = explode(':', $line, 2);
                    $headers[strtolower(trim($name))] = trim($value);
                    if (strtolower(trim($name)) === 'content-length' && (float) $value > $limit) {
                        $error = 'ERR_URL_SIZE';
                        return -1;
                    }
                }
                return strlen($line);
            },
            CURLOPT_WRITEFUNCTION  => static function ($curl, string $data) use ($file, &$size, &$error, $limit): int {
                $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
                if ($code !== 200) {                   // the page of a redirect or an error
                    return strlen($data);
                }
                $size += strlen($data);
                if ($size > $limit) {
                    $error = 'ERR_URL_SIZE';
                    return -1;
                }
                if (@fwrite($file, $data) !== strlen($data)) {
                    $error = 'ERR_WRITE';
                    return -1;
                }
                return strlen($data);
            },
        ]);
        $ok   = curl_exec($curl);
        $code = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
        $why  = curl_errno($curl);
        unset($curl);
        fclose($file);

        if ($error !== '') {
            throw new DomainException($error);
        }
        if (in_array($code, [301, 302, 303, 307, 308], true) && ($headers['location'] ?? '') !== '') {
            return ['location' => $headers['location'], 'disposition' => ''];
        }
        if (!$ok) {
            throw new DomainException($why === CURLE_OPERATION_TIMEDOUT ? 'ERR_URL_TIME' : 'ERR_URL_GONE');
        }
        if ($code !== 200 || $size === 0) {
            throw new DomainException(in_array($code, [401, 403], true) ? 'ERR_URL_DENIED' : 'ERR_URL_GONE');
        }
        return ['location' => '', 'disposition' => $headers['content-disposition'] ?? ''];
    }

    /** What may be fetched: MAX_BYTES, less if the disk is nearly full. */
    private function limit(): int
    {
        $free = function_exists('disk_free_space') ? @disk_free_space($this->dir) : false;
        return $free === false ? self::MAX_BYTES : (int) max(0, min(self::MAX_BYTES, $free - 52428800));
    }

    /** The target of a redirect, which may be given without the host. */
    private static function absolute(string $location, string $from): string
    {
        if (preg_match('#^[a-z][a-z0-9+.-]*:#i', $location)) {
            return $location;
        }
        $base = parse_url($from);
        $host = $base['scheme'] . '://' . $base['host'];
        return match (true) {
            str_starts_with($location, '//') => $base['scheme'] . ':' . $location,
            str_starts_with($location, '/')  => $host . $location,
            str_starts_with($location, '?')  => $host . ($base['path'] ?? '/') . $location,
            default => $host . substr($base['path'] ?? '/', 0, (int) strrpos($base['path'] ?? '/', '/') + 1) . $location,
        };
    }

    // ── Name and type ───────────────────────────────────────────────────────

    /**
     * What the file will be called: as the server names it, else as in the
     * address. The ending follows the content where the content can tell.
     *
     * @throws DomainException if it is a web page
     */
    public static function nameFor(string $url, string $disposition, string $file): string
    {
        $name = rawurldecode(basename((string) parse_url($url, PHP_URL_PATH)));
        if (preg_match("/filename\*\s*=\s*utf-8'[^']*'([^;\s]+)/i", $disposition, $m)) {
            $name = rawurldecode($m[1]);
        } elseif (preg_match('/filename\s*=\s*(?:"([^"]*)"|([^;]+))/i', $disposition, $m)) {
            $name = trim($m[2] ?? '') ?: $m[1];
        }
        $name = ltrim(basename(str_replace('\\', '/', $name)), '. ');
        if (!mb_check_encoding($name, 'UTF-8')) {
            $name = mb_convert_encoding($name, 'UTF-8', 'ISO-8859-1');
        }
        $ext  = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        $mime = class_exists('finfo') ? (string) @(new finfo(FILEINFO_MIME_TYPE))->file($file) : '';
        $head = ltrim((string) @file_get_contents($file, false, null, 0, 512), "\xEF\xBB\xBF \t\r\n");
        if (in_array($mime, ['text/html', 'application/xhtml+xml'], true) || preg_match('/^(<!doctype html|<html|<head|<\?php)/i', $head)) {
            throw new DomainException('ERR_URL_PAGE');
        }
        $types = self::TYPES[$mime] ?? [];
        // docx and epub are ZIP files too: only an ending that says nothing is replaced
        $wrong = str_starts_with($mime, 'image/') ? !in_array($ext, $types, true) : $ext === '' || strlen($ext) > 5 || preg_match('/^(php\d?|aspx?|cgi|jsp|do)$/', $ext);
        if ($types && $wrong) {
            $stem = $ext === '' ? $name : substr($name, 0, -strlen($ext) - 1);
            $name = ($stem === '' ? 'file' : $stem) . '.' . $types[0];
        }
        if (pathinfo($name, PATHINFO_EXTENSION) === '') {
            throw new DomainException('ERR_URL_TYPE');
        }
        return $name;
    }
}
