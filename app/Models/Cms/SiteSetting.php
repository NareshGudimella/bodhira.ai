<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'group', 'key', 'value', 'type', 'label', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'array',   // JSON-encoded; scalars are wrapped/unwrapped by SettingsService
        ];
    }

    public function scopeGroup($q, string $group)
    {
        return $q->where('group', $group);
    }
}
