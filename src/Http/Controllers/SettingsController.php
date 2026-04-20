<?php

/**
 * Google Analytics - Contensio plugin.
 * https://contensio.com
 *
 * @copyright   Copyright (c) 2026 Iosif Gabriel Chimilevschi
 * @license     https://www.gnu.org/licenses/agpl-3.0.txt  AGPL-3.0-or-later
 */

namespace Contensio\Plugins\Gtag\Http\Controllers;

use Contensio\Plugins\Gtag\Support\GtagConfig;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SettingsController extends Controller
{
    public function edit()
    {
        return view('contensio-gtag::admin.settings', ['config' => GtagConfig::all()]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'ga4_id' => ['nullable', 'string', 'max:30', 'regex:/^(G-[A-Z0-9]+)?$/i'],
            'gtm_id' => ['nullable', 'string', 'max:20', 'regex:/^(GTM-[A-Z0-9]+)?$/i'],
        ]);

        GtagConfig::save($request->only('ga4_id', 'gtm_id', 'respect_consent', 'anonymize_ip'));

        return back()->with('success', 'Google Analytics settings saved.');
    }
}
