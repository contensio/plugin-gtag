<?php

/**
 * Google Analytics - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Plugins\Gtag\Support;

use Contensio\Models\Setting;

/**
 * Reads and writes Google Analytics plugin settings.
 * Stored as a single JSON blob:
 *   module = 'plugin_gtag', setting_key = 'config'
 */
class GtagConfig
{
    protected static array $defaults = [
        'ga4_id'          => '',    // G-XXXXXXXXXX
        'gtm_id'          => '',    // GTM-XXXXXXX
        'respect_consent' => true,  // wait for Cookie Consent plugin before loading
        'anonymize_ip'    => true,
    ];

    public static function all(): array
    {
        try {
            $raw = Setting::where('module', 'plugin_gtag')
                ->where('setting_key', 'config')
                ->value('value');

            if ($raw) {
                $decoded = json_decode($raw, true);
                if (is_array($decoded)) {
                    return array_merge(static::$defaults, $decoded);
                }
            }
        } catch (\Throwable) {}

        return static::$defaults;
    }

    public static function get(string $key): mixed
    {
        return static::all()[$key] ?? (static::$defaults[$key] ?? null);
    }

    public static function save(array $values): void
    {
        Setting::updateOrCreate(
            ['module' => 'plugin_gtag', 'setting_key' => 'config'],
            ['value'  => json_encode([
                'ga4_id'          => trim($values['ga4_id']  ?? ''),
                'gtm_id'          => trim($values['gtm_id']  ?? ''),
                'respect_consent' => (bool) ($values['respect_consent'] ?? false),
                'anonymize_ip'    => (bool) ($values['anonymize_ip']    ?? false),
            ], JSON_UNESCAPED_SLASHES)]
        );
    }

    public static function isConfigured(): bool
    {
        $c = static::all();
        return $c['ga4_id'] !== '' || $c['gtm_id'] !== '';
    }
}
