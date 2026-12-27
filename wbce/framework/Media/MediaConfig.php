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

    /** name => default; the type of the default is the type of the setting. */
    private const DEFAULTS = [
        'fetch_url'  => true,       // fetch files from internet addresses
        'trash'      => true,       // off: files are deleted at once, nothing can be undone
        'trash_days' => 30,         // until a file is deleted for good; 0 = until someone empties the trash
        'zip_create' => true,       // create ZIP archives, download as ZIP
        'zip_unpack' => true,       // unpack ZIP archives
    ];

    /** Smallest and largest value of the numbers. */
    private const RANGE = ['trash_days' => [0, 3650]];

    /** @return array<string, bool|int> every setting */
    public static function all(): array
    {
        return self::clean(self::stored()) + self::DEFAULTS;
    }

    /** @throws InvalidArgumentException there is no such setting */
    public static function get(string $name): bool|int
    {
        return self::all()[$name] ?? throw new InvalidArgumentException("MediaConfig: no setting \"$name\"");
    }

    /**
     * Change some settings; unknown names and values that make no sense are
     * left out.
     *
     * @return bool whether it could be stored
     */
    public static function save(array $values): bool
    {
        $json = json_encode(self::clean($values) + self::all(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return Settings::set(self::NAME, $json) === false;      // false = no error
    }

    private static function stored(): array
    {
        $json = Settings::get(self::NAME, '');
        $list = is_string($json) ? json_decode($json, true) : null;
        return is_array($list) ? $list : [];
    }

    /** What of it is a setting, with the right type. */
    private static function clean(array $values): array
    {
        $clean = [];
        foreach (self::DEFAULTS as $name => $default) {
            $value = $values[$name] ?? null;
            if (is_bool($default) && is_bool($value)) {
                $clean[$name] = $value;
            } elseif (is_int($default) && is_int($value)) {
                $clean[$name] = min(max($value, self::RANGE[$name][0]), self::RANGE[$name][1]);
            }
        }
        return $clean;
    }
}
