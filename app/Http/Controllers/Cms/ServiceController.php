<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\Service;

class ServiceController extends CmsResourceController
{
    protected function model(): string { return Service::class; }
    protected function routeBase(): string { return 'cms.services'; }
    protected function labels(): array { return ['Service', 'Services']; }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:160'], 'col' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:180'], 'help' => 'Leave blank to auto-generate from the title.'],
            ['name' => 'icon', 'label' => 'Icon (Font Awesome class)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60'], 'help' => 'e.g. fa-book-open'],
            ['name' => 'excerpt', 'label' => 'Short description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:400']],
            ['name' => 'body', 'label' => 'Full content', 'type' => 'richtext', 'rules' => ['nullable', 'string']],
            ['name' => 'image_url', 'label' => 'Image', 'type' => 'image', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999'], 'col' => true],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
