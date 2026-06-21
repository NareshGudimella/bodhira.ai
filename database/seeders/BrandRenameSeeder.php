<?php

namespace Database\Seeders;

use App\Models\Cms\SiteSetting;
use Illuminate\Database\Seeder;

class BrandRenameSeeder extends Seeder
{
    public function run(): void
    {
        $updates = [
            'general.site_name' => 'Bodhira.ai',
            'seo.title_suffix'  => ' — Bodhira.ai',
            'footer.about'      => 'Bodhira.ai is a modern learning platform built around the way your school already teaches.',
            'footer.copyright'  => '© 2026 Bodhira.ai. All rights reserved.',
        ];

        foreach ($updates as $full => $val) {
            [$group, $key] = explode('.', $full, 2);
            $row = SiteSetting::where('group', $group)->where('key', $key)->first();
            if (! $row) {
                $this->command?->warn("MISSING: {$full}");
                continue;
            }
            $v = $row->value;
            if (is_array($v) && array_key_exists('_', $v)) {
                $v['_'] = $val;
            } else {
                $v = $val;
            }
            $row->value = $v;
            $row->save();
            $this->command?->info("OK: {$full}");
        }
    }
}
