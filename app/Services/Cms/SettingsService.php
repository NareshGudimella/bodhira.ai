<?php

namespace App\Services\Cms;

use App\Models\Cms\SiteSetting;
use Illuminate\Support\Facades\Cache;

/**
 * Cached accessor for global site settings (brand, SEO, contact, footer, theme).
 * Values are stored one-per-row in `site_settings` as JSON; this flattens them
 * into a "group.key" => value map cached forever and busted on save.
 */
class SettingsService
{
    protected const CACHE_KEY = 'cms.site_settings';

    /** All settings as a flat ['group.key' => value] map. */
    public function all(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY, function () {
                return SiteSetting::all()
                    ->mapWithKeys(fn (SiteSetting $s) => ["{$s->group}.{$s->key}" => $this->unwrap($s->value)])
                    ->all();
            });
        } catch (\Illuminate\Database\QueryException $e) {
            // site_settings table not migrated yet — callers fall back to their
            // own defaults. Nothing is cached, so it self-heals after migrate.
            return [];
        }
    }

    /** Get one setting by "group.key" (e.g. "general.site_name"). */
    public function get(string $key, $default = null)
    {
        return $this->all()[$key] ?? $default;
    }

    /** All settings within a group as ['key' => value]. */
    public function group(string $group): array
    {
        $prefix = $group.'.';
        $out = [];
        foreach ($this->all() as $key => $value) {
            if (str_starts_with($key, $prefix)) {
                $out[substr($key, strlen($prefix))] = $value;
            }
        }

        return $out;
    }

    /** Upsert a single setting and bust the cache. */
    public function set(string $group, string $key, $value, string $type = 'text', ?string $label = null): SiteSetting
    {
        $setting = SiteSetting::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $this->wrap($value), 'type' => $type, 'label' => $label],
        );

        $this->flush();

        return $setting;
    }

    /** Bulk upsert: ['group.key' => value, ...]. */
    public function setMany(array $pairs): void
    {
        foreach ($pairs as $compound => $value) {
            [$group, $key] = explode('.', $compound, 2);
            SiteSetting::updateOrCreate(
                ['group' => $group, 'key' => $key],
                ['value' => $this->wrap($value)],
            );
        }

        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Stored value column is JSON-cast to array; scalars get wrapped under a sentinel. */
    protected function wrap($value): array
    {
        return is_array($value) ? $value : ['_' => $value];
    }

    protected function unwrap($value)
    {
        if (is_array($value) && array_keys($value) === ['_']) {
            return $value['_'];
        }

        return $value;
    }
}
