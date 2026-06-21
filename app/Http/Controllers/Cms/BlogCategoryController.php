<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\BlogCategory;

class BlogCategoryController extends CmsResourceController
{
    protected function model(): string { return BlogCategory::class; }
    protected function routeBase(): string { return 'cms.categories'; }
    protected function labels(): array { return ['Category', 'Categories']; }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => true],
            ['name' => 'slug', 'label' => 'Slug', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:140'], 'help' => 'Leave blank to auto-generate.', 'col' => true],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:320']],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
