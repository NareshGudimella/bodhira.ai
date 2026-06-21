<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BrandTextSweepSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            'blog_posts', 'testimonials', 'page_sections', 'pages',
            'features', 'services', 'faqs', 'team_members',
        ];

        foreach ($tables as $t) {
            if (! Schema::hasTable($t)) {
                continue;
            }
            $cols = Schema::getColumnListing($t);

            foreach (DB::table($t)->get() as $row) {
                $changes = [];
                foreach ($cols as $c) {
                    $v = $row->$c ?? null;
                    if (is_string($v) && preg_match('/Bodhira(?!\.ai)/', $v)) {
                        // Drop redundant " LMS" right after the brand, then unify.
                        $new = preg_replace('/Bodhira LMS/', 'Bodhira.ai', $v);
                        $new = preg_replace('/Bodhira(?!\.ai)/', 'Bodhira.ai', $new);
                        if ($new !== $v) {
                            $changes[$c] = $new;
                        }
                    }
                }
                if ($changes) {
                    DB::table($t)->where('id', $row->id)->update($changes);
                    $this->command?->info("{$t}#{$row->id}: " . implode(', ', array_keys($changes)));
                }
            }
        }
    }
}
