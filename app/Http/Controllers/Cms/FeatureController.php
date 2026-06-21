<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\Feature;

class FeatureController extends CmsResourceController
{
    protected function model(): string { return Feature::class; }
    protected function routeBase(): string { return 'cms.features'; }
    protected function labels(): array { return ['Feature', 'Features']; }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'col' => true],
            ['name' => 'icon', 'label' => 'Icon (Font Awesome class)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60'], 'help' => 'e.g. fa-shield-halved'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:500']],
            ['name' => 'color', 'label' => 'Accent color', 'type' => 'color', 'rules' => ['nullable', 'string', 'max:20']],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999'], 'col' => true],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
