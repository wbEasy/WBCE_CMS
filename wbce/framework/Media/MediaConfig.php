<?php
/**
 * framework/Media/MediaConfig.php — class MediaConfig
 *
 * The settings of the media library: one JSON object in {TP}settings.
 * For modules: read only, with get().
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
 * What an administrator sets in the media library, for all users.
 *
 *   if (MediaConfig::get('trash')) { … }
 *   if (MediaConfig::allows('zip_create', $library->isAdmin())) { … }
 *   MediaConfig::save(['trash_days' => 14]);        // the others stay as they are
 *
 * Stored as the setting "media_cfg". What is missing there, or makes no sense,
 * has its default, so a new setting needs no update of the database.
 *
 * save() asks for no rights: whoever calls it checks "settings_advanced" first.
 */
final class MediaConfig
{
    /** The name in {TP}settings. */
    public const NAME = 'media_cfg';

    /** Who may do something: administrators, and all others who may use the media library. */
    private const EVERYONE = ['admins' => true, 'others' => true];

    /** name => default; the type of the default is the type of the setting. */
    private const DEFAULTS = [
        'trash'         => true,            // off: files are deleted at once, nothing can be undone
        'trash_days'    => 30,              // until a file is deleted for good; 0 = until someone empties the trash
        'ask_replace'   => true,            // off: an upload replaces a file with the same name without asking
        'fetch_url'     => self::EVERYONE,  // fetch files from internet addresses
        'zip_create'    => self::EVERYONE,  // create ZIP archives, download as ZIP
        'zip_unpack'    => self::EVERYONE,  // unpack ZIP archives
        'crop_sizes_on' => false,           // offer the sizes below when an image is edited
        'crop_sizes'    => [                // on: false keeps a size without offering it
            ['w' => 1200, 'h' => 750, 'name' => '', 'on' => true],
            ['w' => 900, 'h' => 350, 'name' => 'Slider', 'on' => true],
            ['w' => 1200, 'h' => 630, 'name' => 'Social Media', 'on' => false],
        ],
    ];

    /** Smallest and largest value of the numbers. */
    private const RANGE = ['trash_days' => [0, 3650]];

    /** Longest side of a crop size in pixels, and how many sizes there may be. */
    public const CROP_SIDE  = 10000;
    public const CROP_SIZES = 50;

    /** @return array<string, bool|int|array> every setting */
    public static function all(): array
    {
        return self::merge(self::DEFAULTS, self::stored());
    }

    /** @throws InvalidArgumentException there is no such setting */
    public static function get(string $name): bool|int|array
    {
        return self::all()[$name] ?? throw new InvalidArgumentException("MediaConfig: no setting \"$name\"");
    }

    /** Whether administrators, or the others, may do this: fetch_url, zip_create or zip_unpack. */
    public static function allows(string $name, bool $admin): bool
    {
        return self::get($name)[$admin ? 'admins' : 'others'];
    }

    /** @return list<array{w: int, h: int, name: string, on: bool}> the sizes offered for cropping */
    public static function cropSizes(): array
    {
        $all = self::all();
        return $all['crop_sizes_on'] ? array_values(array_filter($all['crop_sizes'], static fn (array $size): bool => $size['on'])) : [];
    }

    /**
     * Change some settings; unknown names and values that make no sense are
     * left out.
     *
     * @return bool whether it could be stored
     */
    public static function save(array $values): bool
    {
        $json = json_encode(self::merge(self::all(), $values), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return Settings::set(self::NAME, $json) === false;      // false = no error
    }

    private static function stored(): array
    {
        $json = Settings::get(self::NAME, '');
        $list = is_string($json) ? json_decode($json, true) : null;
        return is_array($list) ? $list : [];
    }

    /** Put values over others, as far as they are settings and have the right type. */
    private static function merge(array $all, array $values): array
    {
        foreach (self::DEFAULTS as $name => $default) {
            $value = $values[$name] ?? null;
            if ($name === 'crop_sizes') {
                $all[$name] = is_array($value) ? self::sizes($value) : $all[$name];
            } elseif (is_array($default)) {
                $value      = is_bool($value) ? array_fill_keys(array_keys($default), $value) : (array) $value;
                $all[$name] = array_filter(array_intersect_key($value, $default), 'is_bool') + $all[$name];
            } elseif (is_bool($default) && is_bool($value)) {
                $all[$name] = $value;
            } elseif (is_int($default) && is_int($value)) {
                $all[$name] = min(max($value, self::RANGE[$name][0]), self::RANGE[$name][1]);
            }
        }
        return $all;
    }

    /** The crop sizes in a list that make sense. */
    private static function sizes(array $list): array
    {
        $sizes = [];
        foreach ($list as $size) {
            [$w, $h] = is_array($size) ? [$size['w'] ?? 0, $size['h'] ?? 0] : [0, 0];
            if (!is_int($w) || !is_int($h) || min($w, $h) < 1 || max($w, $h) > self::CROP_SIDE) {
                continue;
            }
            $name    = is_string($size['name'] ?? null) ? preg_replace('/[\s\p{C}]+/u', ' ', $size['name']) : '';
            $sizes[] = ['w' => $w, 'h' => $h, 'name' => mb_substr(trim((string) $name), 0, 60), 'on' => ($size['on'] ?? true) === true];
        }
        return array_slice($sizes, 0, self::CROP_SIZES);
    }
}
