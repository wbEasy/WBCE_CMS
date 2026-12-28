<?php
/**
 * WBCE CMS
 * Way Better Content Editing.
 * Visit https://wbce.org to learn more and to join the community.
 *
 * @copyright WBCE Project (2015-)
 * @license GNU GPL2 (or any later version)
 */

declare(strict_types=1);

/**
 * How the backend is shown to one user: {TP}users.ui_cfg, a JSON object.
 *
 * Only display choices belong here — nothing that decides about rights and
 * nothing SQL has to search by; that stays a column of its own. A new choice
 * is one entry in KEYS plus a field in "My data", no new column.
 *
 * Login puts the choices into the session; get() reads them from there.
 *
 * @since 1.7.0
 */
final class UiCfg
{
    /**
     * key => pattern its value must match. '' is "not chosen" for every key:
     * the default, or what the site has set; it is not stored.
     */
    private const KEYS = [
        'color_vision'          => '/^(cvd)?$/',          // red-green friendly colours
        'page_visibility_icons' => '/^[a-z0-9_-]{0,40}$/', // icon set, see VisibilityIcons
    ];

    /** @return list<string> */
    public static function keys(): array
    {
        return array_keys(self::KEYS);
    }

    /**
     * The stored JSON as [key => value], every known key present; anything
     * missing or not valid is ''.
     *
     * @return array<string, string>
     */
    public static function decode(?string $json): array
    {
        $stored = self::raw($json);
        $cfg    = [];
        foreach (self::KEYS as $key => $pattern) {
            $cfg[$key] = self::valid($key, $stored[$key] ?? '') ? (string) ($stored[$key] ?? '') : '';
        }
        return $cfg;
    }

    /**
     * The JSON to store: $changes laid over what is stored already. Keys that
     * are not part of $changes keep their value (a form need not send all);
     * unknown keys and invalid values in $changes are ignored.
     *
     * @param array<string, mixed> $changes
     */
    public static function encode(array $changes, ?string $stored = null): string
    {
        $cfg = self::raw($stored);
        foreach ($changes as $key => $value) {
            if (!self::valid((string) $key, $value)) {
                continue;
            }
            if ($value === '') {
                unset($cfg[$key]);
            } else {
                $cfg[$key] = $value;
            }
        }
        return (string) json_encode((object) $cfg, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /** Put the stored choices into the session (at sign-in and after saving). */
    public static function load(?string $json): void
    {
        $_SESSION['UI_CFG'] = self::decode($json);
    }

    /** The logged-in user's choice, '' when there is none. */
    public static function get(string $key): string
    {
        $value = $_SESSION['UI_CFG'][$key] ?? '';
        return self::valid($key, $value) ? (string) $value : '';
    }

    private static function valid(string $key, mixed $value): bool
    {
        return isset(self::KEYS[$key]) && is_string($value) && preg_match(self::KEYS[$key], $value) === 1;
    }

    /** @return array<string, mixed> */
    private static function raw(?string $json): array
    {
        $data = $json === null || $json === '' ? null : json_decode($json, true);
        return is_array($data) ? $data : [];
    }
}
