<?php

use App\Services\Cms\SettingsService;

if (! function_exists('cms_setting')) {
    /**
     * Read a global CMS site setting by "group.key".
     *
     *   cms_setting('general.site_name', 'Bodhira')
     *   cms_setting('brand.primary_color', '#C49560')
     */
    function cms_setting(string $key, $default = null)
    {
        return app(SettingsService::class)->get($key, $default);
    }
}

if (! function_exists('cms_settings_group')) {
    /** Read all settings within a group as ['key' => value]. */
    function cms_settings_group(string $group): array
    {
        return app(SettingsService::class)->group($group);
    }
}

if (! function_exists('asset_v')) {
    /**
     * Like asset(), but appends a ?v=<file-modified-time> cache-buster so that
     * when a file is replaced in place (e.g. via the Site Image manager) the
     * browser fetches the new version instead of a stale cached copy.
     */
    function asset_v(string $path): string
    {
        $rel = ltrim($path, '/');
        $abs = public_path($rel);
        $v = is_file($abs) ? filemtime($abs) : null;

        return asset($rel).($v ? '?v='.$v : '');
    }
}
