<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\Testimonial;

class TestimonialController extends CmsResourceController
{
    protected function model(): string { return Testimonial::class; }
    protected function routeBase(): string { return 'cms.testimonials'; }
    protected function labels(): array { return ['Testimonial', 'Testimonials']; }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => true],
            ['name' => 'role', 'label' => 'Role', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120'], 'col' => true],
            ['name' => 'company', 'label' => 'Company / School', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120']],
            ['name' => 'avatar_url', 'label' => 'Avatar', 'type' => 'image', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'quote', 'label' => 'Quote', 'type' => 'textarea', 'rules' => ['required', 'string']],
            ['name' => 'rating', 'label' => 'Rating (1-5)', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:1', 'max:5'], 'col' => true],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999']],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
