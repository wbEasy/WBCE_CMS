<?php
/**
 * WysiwygEditor — the editor-agnostic entry point for rich-text-editor fields.
 * =============================================================================
 * @author     Christian M. Stefan
 * @copyright  2026 WBCE CMS Project
 * @license    GNU/GPL 2  https://www.gnu.org/licenses/gpl-2.0.html
 *
 * WHAT THIS IS
 * ------------
 * A single, modern facade that a module calls to render a WYSIWYG editor for a
 * field, WITHOUT knowing or caring which editor (TinyMCE, CKEditor, TipTap …) is
 * installed or active. It replaces the ageing global function show_wysiwyg_editor()
 * as the recommended API, while that function lives on as a thin compatibility
 * shim (see "LEGACY" below).
 *
 *     echo WysiwygEditor::render('content5', $html, [
 *         'editor' => 'tinymce>tiptap',       // which editor (fallback chain)
 *         'config' => 'inline>small>default', // which preset inside it (fallback chain)
 *         'height' => 350,
 *     ]);
 *
 * TWO FALLBACK CHAINS
 * -------------------
 *   1. editor chain  (option 'editor'):  "tinymce>tiptap"
 *      → which editor MODULE handles the field. The dispatcher walks the chain
 *        and picks the FIRST one that is actually installed (see below). An empty
 *        chain, or the literal token "default", means the site's default editor
 *        (the WYSIWYG_EDITOR setting).
 *
 *   2. config chain  (option 'config'):  "inline>small>default"
 *      → which named PRESET/profile inside that editor. The dispatcher passes it
 *        through untouched; the chosen editor resolves it against its own presets
 *        (TinyMCE: tinymce_wbce_resolve_preset_chain()). "default" = that editor's
 *        default preset.
 *
 * HOW AN EDITOR MODULE PLUGS IN  (no registration, discovery + convention)
 * -----------------------------------------------------------------------
 * There is deliberately NO registry to call. The dispatcher discovers editors and
 * finds their render entry by CONVENTION:
 *
 *   • Discovery: an editor module is "installed" when it has a row in {TP}addons
 *     with type='module' and function containing 'wysiwyg' (the same authoritative
 *     query WBCE uses for its editor dropdown).
 *
 *   • Entry point: each editor module's include.php defines ONE function named
 *     "<module_directory>_wysiwyg_render", e.g.
 *
 *         function tinymce_wbce_wysiwyg_render(string $id, string $content, array $opts): string
 *         {
 *             // build the editor for $id/$content honouring $opts (config chain,
 *             // width, height, name …) and RETURN the HTML.
 *         }
 *
 *     The dispatcher resolves the editor chain to a directory, includes that
 *     module's include.php if needed, and calls "<dir>_wysiwyg_render()".
 *
 * Because each editor exposes its OWN render function (not the shared global
 * show_wysiwyg_editor name), different editors can even be used for different
 * fields on the SAME page without colliding.
 *
 * BACK-COMPAT BRIDGE FOR NOT-YET-MIGRATED EDITORS
 * -------------------------------------------------
 * Some editor modules (e.g. the bundled CKEditor 4) predate this dispatcher and
 * only ever defined the old GLOBAL show_wysiwyg_editor() — never a
 * "<dir>_wysiwyg_render()" of their own. Without help, such a module would be
 * silently skipped by render() (its candidate slot just fails and the chain
 * moves on), which is how migrating wysiwyg/modify.php away from the legacy
 * call site quietly broke CKEditor-only installs: no crash, just a plain
 * <textarea> (or the wrong editor, if another one happened to be installed too).
 *
 * So when a candidate has no "<dir>_wysiwyg_render()", the dispatcher also tries
 * its legacy show_wysiwyg_editor() before giving up on that candidate — no
 * per-editor wrapper function required, this module never has to change.
 *
 * The catch: show_wysiwyg_editor() is a single GLOBAL name, so only ONE editor
 * module can ever hold it in a given request. If a DIFFERENT legacy editor's
 * include.php already defined it earlier in the same request, blindly calling
 * it here would silently render the WRONG editor. The bridge guards against
 * that with a cheap ReflectionFunction check: it only trusts the currently
 * defined show_wysiwyg_editor() when that function's own source file actually
 * lives inside THIS candidate's module directory — i.e. it PROVES the
 * definition is this module's, not a leftover from an earlier candidate.
 * (Two not-yet-migrated legacy editors can still never coexist in one request —
 * that was already true before this dispatcher existed — but a single legacy
 * editor now degrades gracefully instead of vanishing.)
 *
 * LETTING THE USER CHOOSE  (a setting "which editor for this field")
 * -----------------------------------------------------------------
 * choices() lists the installed editors and their modes for a <select>. The value
 * is "<dir>" or "<dir>:<mode>", '' is the site's default editor. Give the saved
 * value to choiceOptions() and the result to render():
 *
 *     echo WysiwygEditor::render($id, $html, WysiwygEditor::choiceOptions($saved) + ['height' => 350]);
 *
 * An editor with several modes names them in modules/<dir>/wysiwyg_modes.php, with
 * a function <dir>_wysiwyg_modes() that returns
 * ['default' => 'full', 'modes' => ['small' => 'Small', 'full' => 'Full']]. It is a
 * file of its own because include.php of an old editor may print something or
 * claim show_wysiwyg_editor(). Without the file the editor is one entry.
 *
 * If nothing usable is found at all, render() falls back to a plain <textarea>
 * — so a caller never has to guard with function_exists() the way old code did.
 *
 * CLIENT-SIDE FLUSH CONVENTION  (editor-agnostic AJAX save / Ctrl+S)
 * -----------------------------------------------------------------
 * Some editors keep their form <textarea> in sync live (TipTap); others only on
 * submit (TinyMCE). For AJAX saves — where no submit event fires — a page-global
 * array lets save code flush whatever editor is active WITHOUT knowing which:
 *
 *     window.WBCE_WYSIWYG_FLUSH  // Array<function()>
 *
 * Each editor that does NOT live-sync pushes a callback that syncs its instances
 * into their textareas (TinyMCE pushes tinymce.triggerSave()). Save code runs:
 *
 *     (window.WBCE_WYSIWYG_FLUSH || []).forEach(function (fn) { try { fn(); } catch (e) {} });
 *     // then read the field by NAME (not element id — ids may differ per editor):
 *     var content = form.elements['content42'].value; // or querySelector('[name=…]')
 *
 * OPTIONS (array $opts)
 * ---------------------
 *   name    string  form field name               (default: $id)
 *   editor  string  editor fallback chain         (default: '' → default editor)
 *   config  string  preset fallback chain         (default: '' → editor's default)
 *   width   string  CSS width, e.g. '100%'        (default: '100%')
 *   height  string  '350' | '350px' | '' (auto)   (default: '')
 *   section_id int  section the field belongs to, for editors that keep files
 *                   per section; 0 = none          (default: $GLOBALS['section_id'])
 *   (reserved for later: save, mode, readonly, placeholder …)
 *
 * LEGACY
 * ------
 * show_wysiwyg_editor($name,$id,$content,$width,$height,$toolbar) stays valid; the
 * active editor module still defines it. New code should prefer WysiwygEditor.
 *
 * @author   C
 * @license  GNU GPL2
 */

defined('WB_PATH') or die('Access denied');

class WysiwygEditor
{
    /** @var string[]|null Cached list of installed editor module directories. */
    private static $installed = null;

    /** @var array<string, string> Names of the installed editors by directory. */
    private static $names = [];

    // ── Public API ──────────────────────────────────────────────────────────

    /**
     * Render the editor for a field and RETURN the HTML.
     *
     * @param string $id       DOM id / textarea id of the field.
     * @param string $content  Initial HTML content, HTML-escaped by the caller
     *                         (htmlspecialchars()), as for show_wysiwyg_editor():
     *                         every editor and the textarea fallback put it into
     *                         their <textarea> unchanged.
     * @param array  $opts     See the class doc block ("OPTIONS").
     * @return string          Editor HTML (or a <textarea> fallback).
     */
    public static function render(string $id, string $content = '', array $opts = []): string
    {
        // Walk the editor chain candidates in order; the first one that both
        // exists and yields markup wins. This makes the chain a REAL fallback:
        // e.g. "tiptap_editor>tinymce_wbce" uses TinyMCE while TipTap hasn't yet
        // exposed its <dir>_wysiwyg_render() convention function.
        foreach (self::editorCandidates((string) ($opts['editor'] ?? '')) as $dir) {
            $html = self::renderViaProvider($dir, $id, $content, $opts);
            if ($html !== null) { return $html; }

            // The convention function is missing — try the legacy global bridge
            // before giving up on this candidate (see class doc "BACK-COMPAT
            // BRIDGE" above).
            $html = self::renderViaLegacyShim($dir, $id, $content, $opts);
            if ($html !== null) { return $html; }
        }
        return self::textarea($id, $content, $opts);
    }

    /**
     * Convenience: render() and echo it immediately (matches the old contract's
     * "prints directly" behaviour).
     */
    public static function init(string $id, string $content = '', array $opts = []): void
    {
        echo self::render($id, $content, $opts);
    }

    /**
     * Queue what the published page needs to show editor content (styles and
     * scripts). index.php calls this once with the finished page, so a module
     * that prints such content has nothing to do.
     *
     * Every installed editor is asked, not only the default one: content stays
     * as it is when the site switches editors. An editor takes part with
     * modules/<dir>/frontend_assets.php defining <dir>_wysiwyg_assets(string $html),
     * which looks for its own markup and queues through AssetQueue (I::).
     */
    public static function frontendAssets(string $html): void
    {
        foreach (self::installedEditors() as $dir) {
            $file = WB_PATH . '/modules/' . $dir . '/frontend_assets.php';
            if (!is_file($file)) { continue; }
            try {
                include_once $file;
                $fn = $dir . '_wysiwyg_assets';
                if (function_exists($fn)) { $fn($html); }
            } catch (\Throwable $e) {
                // a broken editor module must not take the page down
                error_log('WysiwygEditor::frontendAssets (' . $dir . '): ' . $e->getMessage());
            }
        }
    }

    /**
     * Installed editor module directories (type=module, function contains 'wysiwyg').
     * Cached for the request. Public so tooling/diagnostics can list them.
     *
     * @return string[]
     */
    public static function installedEditors(): array
    {
        if (self::$installed !== null) { return self::$installed; }

        self::$installed = [];
        global $database;
        if (isset($database) && is_object($database)) {
            $rows = $database->fetchAll(
                "SELECT `directory`, `name` FROM `{TP}addons`
                  WHERE `type` = 'module' AND `function` LIKE '%wysiwyg%'"
            );
            foreach (($rows ?: []) as $row) {
                $dir = self::sanitizeDir((string) ($row['directory'] ?? ''));
                if ($dir === '') { continue; }
                self::$installed[] = $dir;
                self::$names[$dir] = trim(strip_tags((string) ($row['name'] ?? ''))) ?: $dir;
            }
        }
        return self::$installed;
    }

    /**
     * The installed editors and their modes, for a <select>; the site's default
     * editor comes first. Labels are plain text, escape them.
     *
     * @return list<array{dir: string, name: string, default: string, modes: array<string, string>}>
     *         modes: value to save => label; an editor without modes has one entry,
     *         its directory. default: the value of its default mode
     */
    public static function choices(): array
    {
        $dirs = array_filter(self::installedEditors(), static fn (string $dir): bool => is_dir(WB_PATH . '/modules/' . $dir));
        usort($dirs, static fn (string $a, string $b): int => ($b === self::defaultEditor()) <=> ($a === self::defaultEditor()));

        $choices = [];
        foreach ($dirs as $dir) {
            $modes = [];
            $own   = self::modes($dir);
            foreach ($own['modes'] as $mode => $label) {
                $modes[$dir . ':' . $mode] = (string) $label;
            }
            $choices[] = [
                'dir'     => $dir,
                'name'    => self::$names[$dir] ?? $dir,
                'default' => $modes ? $dir . ':' . $own['default'] : $dir,
                'modes'   => $modes ?: [$dir => self::$names[$dir] ?? $dir],
            ];
        }
        return $choices;
    }

    /**
     * What a saved choice means now: a value of choices(), or '' for the site's
     * default editor — also when the editor or the mode is gone.
     *
     * "default:<mode>" is this mode of the default editor, if it has one of that
     * name. Meant for the default of a setting; choices() does not list it.
     */
    public static function resolveChoice(string $choice): string
    {
        if (strncmp($choice, 'default:', 8) === 0) {
            $choice = self::defaultEditor() . substr($choice, 7);
        }
        foreach (self::choices() as $editor) {
            if (isset($editor['modes'][$choice])) { return $choice; }
        }
        return '';
    }

    /**
     * The options for render() that belong to a saved choice.
     *
     * @return array{editor: string, config: string}
     */
    public static function choiceOptions(string $choice): array
    {
        $parts = explode(':', self::resolveChoice($choice), 2);
        return ['editor' => $parts[0], 'config' => $parts[1] ?? ''];
    }

    /** Name of the default editor and its mode, "TinyMCE Editor: Standard"; '' if there is none. */
    public static function defaultLabel(): string
    {
        // the first one: the default editor, or what render() uses if that is gone
        $editor = self::defaultEditor() === 'none' ? null : (self::choices()[0] ?? null);
        if ($editor === null) { return ''; }
        $mode = $editor['default'] === $editor['dir'] ? '' : ($editor['modes'][$editor['default']] ?? '');
        return $editor['name'] . ($mode !== '' ? ': ' . $mode : '');
    }

    // ── Internals ───────────────────────────────────────────────────────────

    /** The site's default editor (Settings), 'none' for a plain textarea. */
    private static function defaultEditor(): string
    {
        return defined('WYSIWYG_EDITOR') ? self::sanitizeDir((string) WYSIWYG_EDITOR) : '';
    }

    /**
     * The modes an editor module names in wysiwyg_modes.php, see class doc.
     *
     * @return array{default: string, modes: array<string, string>}
     */
    private static function modes(string $dir): array
    {
        $none = ['default' => '', 'modes' => []];
        $file = WB_PATH . '/modules/' . $dir . '/wysiwyg_modes.php';
        if (!is_file($file)) { return $none; }
        try {
            include_once $file;
            $fn    = $dir . '_wysiwyg_modes';
            $modes = function_exists($fn) ? $fn() : [];
            return is_array($modes['modes'] ?? null) ? ['default' => (string) ($modes['default'] ?? ''), 'modes' => $modes['modes']] : $none;
        } catch (\Throwable $e) {
            // a broken editor module must not take the page down
            error_log('WysiwygEditor::modes (' . $dir . '): ' . $e->getMessage());
            return $none;
        }
    }

    /**
     * Ordered list of installed editor directories to try for a chain.
     * Tokens are module directories, or the literal "default" (= WYSIWYG_EDITOR).
     * Order: the chain's installed tokens first, then the default editor, then any
     * remaining installed editors — so render() always has a fallback to try.
     * Only installed editors are included; duplicates are removed.
     *
     * @return string[]
     */
    private static function editorCandidates(string $chain): array
    {
        $installed = self::installedEditors();
        $default   = self::defaultEditor();
        $out       = [];

        $add = function (string $dir) use (&$out, $installed) {
            if ($dir !== '' && in_array($dir, $installed, true) && !in_array($dir, $out, true)) {
                $out[] = $dir;
            }
        };

        foreach (explode('>', $chain) as $tok) {
            $tok = trim($tok);
            if ($tok === '') { continue; }
            $add($tok === 'default' ? $default : self::sanitizeDir($tok));
        }

        // WYSIWYG editor "none" (Settings > Advanced): the default editor is a
        // plain textarea. Only an editor the chain names explicitly is used —
        // no other installed editor steps in for "default" (render() falls
        // through to textarea()).
        if ($default === 'none') {
            return $out;
        }

        $add($default);
        foreach ($installed as $dir) { $add($dir); }

        return $out;
    }

    /**
     * Try the modern convention entry point "<dir>_wysiwyg_render()" for a
     * candidate. Returns the rendered HTML, or null if this candidate has no
     * such function (or it returned nothing usable) — meaning the caller should
     * keep looking (legacy shim, then the next candidate).
     */
    private static function renderViaProvider(string $dir, string $id, string $content, array $opts): ?string
    {
        $fn = $dir . '_wysiwyg_render';
        if (!function_exists($fn)) {
            self::includeModule($dir);
        }
        if (function_exists($fn)) {
            $html = $fn($id, $content, $opts);
            if (is_string($html) && $html !== '') { return $html; }
        }
        return null;
    }

    /**
     * Back-compat bridge to the legacy global show_wysiwyg_editor() for editor
     * modules that never adopted "<dir>_wysiwyg_render()". Returns null (never
     * calls the function) unless a ReflectionFunction check PROVES the currently
     * defined show_wysiwyg_editor() actually lives inside this candidate's own
     * module directory — see the class doc "BACK-COMPAT BRIDGE" for why that
     * check exists (the function name is global; a different, earlier-loaded
     * legacy editor may already hold it).
     *
     * The legacy signature only understands name/id/content/width/height — the
     * 6th "$toolbar" parameter is editor-specific and NOT the same thing as our
     * config chain, so it is deliberately left at that editor's own default
     * rather than guessed at.
     */
    private static function renderViaLegacyShim(string $dir, string $id, string $content, array $opts): ?string
    {
        if (!function_exists('show_wysiwyg_editor')) {
            self::includeModule($dir);
        }
        if (!function_exists('show_wysiwyg_editor')) { return null; }

        $modDir = realpath(WB_PATH . '/modules/' . $dir);
        if ($modDir === false) { return null; }

        try {
            $definedIn = (new \ReflectionFunction('show_wysiwyg_editor'))->getFileName();
        } catch (\ReflectionException $e) {
            return null;
        }
        if ($definedIn === false || strpos($definedIn, $modDir . DIRECTORY_SEPARATOR) !== 0) {
            return null; // belongs to a different, already-loaded legacy editor
        }

        $name   = (string) ($opts['name']  ?? $id);
        $width  = (string) ($opts['width'] ?? '100%');
        $height = trim((string) ($opts['height'] ?? ''));

        ob_start();
        show_wysiwyg_editor($name, $id, $content, $width, $height !== '' ? $height : '350px');
        $html = (string) ob_get_clean();
        return $html !== '' ? $html : null;
    }

    /** Include a candidate module's include.php once, if it exists. */
    private static function includeModule(string $dir): void
    {
        $inc = WB_PATH . '/modules/' . $dir . '/include.php';
        if (is_file($inc)) { include_once $inc; }
    }

    /** Keep a directory token safe to use in a path / function name. */
    private static function sanitizeDir(string $dir): string
    {
        return preg_replace('/[^a-zA-Z0-9_\-]/', '', $dir);
    }

    /**
     * Plain <textarea> fallback — used when no editor is installed or a provider
     * failed to return markup. Mirrors the old "degrade to a textarea" behaviour.
     *
     * $content arrives HTML-escaped (see render()), exactly as the editors get
     * it, so it goes into the textarea as is. Escaping it again showed the
     * markup as entities (&lt;p&gt;), and the next save stored them.
     */
    private static function textarea(string $id, string $content, array $opts): string
    {
        $name  = htmlspecialchars((string) ($opts['name'] ?? $id), ENT_QUOTES);
        $idAtt = htmlspecialchars($id, ENT_QUOTES);
        $width = htmlspecialchars((string) ($opts['width'] ?? '100%'), ENT_QUOTES);

        $height = trim((string) ($opts['height'] ?? ''));
        if ($height !== '' && ctype_digit($height)) { $height .= 'px'; }
        $style = 'width:' . $width . ';'
               . ($height !== '' ? 'height:' . htmlspecialchars($height, ENT_QUOTES) . ';' : '');

        return '<textarea name="' . $name . '" id="' . $idAtt . '" style="' . $style . '">'
             . $content . '</textarea>';
    }
}
