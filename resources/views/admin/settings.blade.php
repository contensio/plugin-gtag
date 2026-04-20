@extends('contensio::admin.layout')
@section('title', 'Google Analytics')
@section('breadcrumb')
<a href="{{ route('contensio.settings') }}" class="text-gray-500 hover:text-gray-700">Settings</a>
<span class="mx-2 text-gray-300">/</span>
<span class="font-medium text-gray-700">Google Analytics</span>
@endsection
@section('content')

@if(session('success'))
<div class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
    <svg class="w-4 h-4 shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    {{ session('success') }}
</div>
@endif

<form method="POST" action="{{ route('contensio-gtag.settings.update') }}">
@csrf
<div class="space-y-6 max-w-2xl">

    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-4">
        <h2 class="text-base font-bold text-gray-900">Tracking ID</h2>
        <p class="text-sm text-gray-500 -mt-2">Enter either a GA4 ID or a GTM container ID - not both. GTM takes priority if both are set.</p>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">GA4 Measurement ID</label>
            <input type="text" name="ga4_id" value="{{ old('ga4_id', $config['ga4_id']) }}"
                   placeholder="G-XXXXXXXXXX"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-ember-500 focus:border-transparent">
            @error('ga4_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Google Tag Manager ID</label>
            <input type="text" name="gtm_id" value="{{ old('gtm_id', $config['gtm_id']) }}"
                   placeholder="GTM-XXXXXXX"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-ember-500 focus:border-transparent">
            @error('gtm_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 space-y-3">
        <h2 class="text-base font-bold text-gray-900">Options</h2>
        <label class="flex items-center gap-3">
            <input type="hidden" name="respect_consent" value="0">
            <input type="checkbox" name="respect_consent" value="1" {{ $config['respect_consent'] ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-500">
            <span class="text-sm text-gray-700">Wait for Cookie Consent before loading GA4 <span class="text-gray-400">(recommended)</span></span>
        </label>
        <label class="flex items-center gap-3">
            <input type="hidden" name="anonymize_ip" value="0">
            <input type="checkbox" name="anonymize_ip" value="1" {{ $config['anonymize_ip'] ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-gray-300 text-ember-500 focus:ring-ember-500">
            <span class="text-sm text-gray-700">Anonymize IP addresses</span>
        </label>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-ember-500 hover:bg-ember-600 text-white font-semibold text-sm px-5 py-2 rounded-lg transition-colors">Save settings</button>
    </div>
</div>
</form>
@endsection
