<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Services\Cms\SettingsService;
use App\Services\FileUploadService;
use App\Support\Audit;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Declarative schema for every editable global setting, grouped by tab.
     * Adding a field here makes it appear in the admin and persist — no migration.
     */
    public static function schema(): array
    {
        return [
            'general' => ['label' => 'General', 'icon' => 'fa-globe', 'fields' => [
                ['key' => 'site_name', 'label' => 'Site name', 'type' => 'text'],
                ['key' => 'tagline', 'label' => 'Tagline', 'type' => 'text'],
                ['key' => 'logo_light', 'label' => 'Logo (light bg)', 'type' => 'image'],
                ['key' => 'logo_dark', 'label' => 'Logo (dark bg)', 'type' => 'image'],
                ['key' => 'favicon', 'label' => 'Favicon', 'type' => 'image'],
                ['key' => 'default_og', 'label' => 'Default OG image', 'type' => 'image'],
            ]],
            'brand' => ['label' => 'Brand', 'icon' => 'fa-palette', 'fields' => [
                ['key' => 'primary_color', 'label' => 'Primary color', 'type' => 'color'],
                ['key' => 'secondary_color', 'label' => 'Secondary color', 'type' => 'color'],
                ['key' => 'accent_color', 'label' => 'Accent color', 'type' => 'color'],
                ['key' => 'font_display', 'label' => 'Display font', 'type' => 'text'],
                ['key' => 'font_body', 'label' => 'Body font', 'type' => 'text'],
            ]],
            'contact' => ['label' => 'Contact', 'icon' => 'fa-address-book', 'fields' => [
                ['key' => 'email', 'label' => 'Email', 'type' => 'text'],
                ['key' => 'phone', 'label' => 'Phone', 'type' => 'text'],
                ['key' => 'whatsapp', 'label' => 'WhatsApp', 'type' => 'text'],
                ['key' => 'address', 'label' => 'Address', 'type' => 'textarea'],
                ['key' => 'map_embed', 'label' => 'Google Maps embed', 'type' => 'code'],
            ]],
            'seo' => ['label' => 'SEO & Analytics', 'icon' => 'fa-magnifying-glass-chart', 'fields' => [
                ['key' => 'title_suffix', 'label' => 'Meta title suffix', 'type' => 'text'],
                ['key' => 'meta_description', 'label' => 'Default meta description', 'type' => 'textarea'],
                ['key' => 'robots', 'label' => 'Robots directive', 'type' => 'text'],
                ['key' => 'ga_id', 'label' => 'Google Analytics ID', 'type' => 'text'],
                ['key' => 'gtm_id', 'label' => 'Google Tag Manager ID', 'type' => 'text'],
                ['key' => 'fb_pixel', 'label' => 'Facebook Pixel ID', 'type' => 'text'],
                ['key' => 'sitemap_enabled', 'label' => 'Enable sitemap.xml', 'type' => 'boolean'],
            ]],
            'footer' => ['label' => 'Footer', 'icon' => 'fa-shoe-prints', 'fields' => [
                ['key' => 'about', 'label' => 'About blurb', 'type' => 'textarea'],
                ['key' => 'copyright', 'label' => 'Copyright line', 'type' => 'text'],
            ]],
            'theme' => ['label' => 'Theme', 'icon' => 'fa-paintbrush', 'fields' => [
                ['key' => 'mode', 'label' => 'Default mode (light/dark)', 'type' => 'text'],
                ['key' => 'radius', 'label' => 'Corner radius (px)', 'type' => 'number'],
            ]],
        ];
    }

    public function index(Request $request, SettingsService $settings)
    {
        $schema = self::schema();
        $active = $request->query('tab', 'general');
        if (! isset($schema[$active])) {
            $active = 'general';
        }

        return view('cms.settings', [
            'schema' => $schema,
            'active' => $active,
            'values' => $settings->all(),
        ]);
    }

    public function update(Request $request, string $group, SettingsService $settings, FileUploadService $uploads)
    {
        $schema = self::schema();
        abort_unless(isset($schema[$group]), 404);

        $pairs = [];
        foreach ($schema[$group]['fields'] as $field) {
            $key = $field['key'];
            $type = $field['type'];
            $compound = "{$group}.{$key}";

            if ($type === 'image') {
                if ($request->hasFile($key.'_file')) {
                    $request->validate([$key.'_file' => ['image', 'max:10240']]);
                    $uploads->deleteCloud($settings->get($compound));
                    $pairs[$compound] = $uploads->storeCloud($request->file($key.'_file'), 'image');
                } elseif ($request->filled($key)) {
                    $pairs[$compound] = $request->input($key);
                }
                continue;
            }

            $pairs[$compound] = match ($type) {
                'boolean' => $request->boolean($key),
                'number'  => (int) $request->input($key, 0),
                default   => $request->input($key),
            };
        }

        $settings->setMany($pairs);
        Audit::log('cms.settings.updated', null, ['group' => $group]);

        return redirect()->route('cms.settings.index', ['tab' => $group])
            ->with('status', ucfirst($group).' settings saved.');
    }
}
