<?php

namespace App\Models\Cms;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NavigationMenu extends Model
{
    protected $fillable = ['key', 'name'];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }

    /** Top-level items only, with their children eager-loaded. */
    public function rootItems(): HasMany
    {
        return $this->items()->whereNull('parent_id')->with('children');
    }

    public function getRouteKeyName(): string
    {
        return 'key';
    }
}
