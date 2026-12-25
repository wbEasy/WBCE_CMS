<?php
/**
 * tinymce_wbce — wysiwyg_modes.php
 * The presets as modes to choose from, for settings of other modules. Loaded by
 * the core, see framework/WysiwygEditor.php, "LETTING THE USER CHOOSE".
 *
 * @license GNU GPL2
 */

if (!defined('WB_PATH')) { return; }

if (!function_exists('tinymce_wbce_wysiwyg_modes')) {

    /** @return array{default: string, modes: array<string, string>} preset id => label */
    function tinymce_wbce_wysiwyg_modes(): array
    {
        require_once __DIR__ . '/presets.php';
        Lang::loadLanguage(__DIR__);
        $cfg   = tinymce_wbce_load_cfg();
        $modes = [];
        // the built-in ones first, from small to large, however they are stored
        foreach (array_replace(array_intersect_key(array_flip(tinymce_wbce_builtin_ids()), $cfg['presets']), $cfg['presets']) as $id => $preset) {
            $modes[$id] = tinymce_wbce_preset_label((string) $id, $preset);
        }
        return ['default' => $cfg['default_preset'], 'modes' => $modes];
    }
}
