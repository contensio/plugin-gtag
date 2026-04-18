<?php

/**
 * Google Analytics — Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Plugins\Gtag;

use Contensio\Plugins\Gtag\Support\GtagConfig;
use Contensio\Support\Hook;
use Illuminate\Support\ServiceProvider;

class GtagServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'gtag');
        $this->loadRoutesFrom(__DIR__ . '/../routes/web.php');

        Hook::add('contensio/admin/settings-cards', function (): string {
            return view('gtag::partials.settings-hub-card')->render();
        });

        Hook::add('contensio/frontend/head', function (): string {
            try {
                $c = GtagConfig::all();
            } catch (\Throwable) {
                return '';
            }
            if (! $c['ga4_id'] && ! $c['gtm_id']) {
                return '';
            }
            return view('gtag::partials.head', compact('c'))->render();
        });

        Hook::add('contensio/frontend/body-start', function (): string {
            try {
                $gtm = GtagConfig::get('gtm_id');
            } catch (\Throwable) {
                return '';
            }
            if (! $gtm) {
                return '';
            }
            return view('gtag::partials.body-start', ['gtm' => $gtm])->render();
        });
    }
}
