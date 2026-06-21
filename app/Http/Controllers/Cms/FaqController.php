<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\Faq;

class FaqController extends CmsResourceController
{
    protected function model(): string { return Faq::class; }
    protected function routeBase(): string { return 'cms.faqs'; }
    protected function labels(): array { return ['FAQ', 'FAQs']; }

    protected function fields(): array
    {
        return [
            ['name' => 'question', 'label' => 'Question', 'type' => 'text', 'rules' => ['required', 'string', 'max:320'], 'col' => true],
            ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'rules' => ['required', 'string']],
            ['name' => 'category', 'label' => 'Category', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80'], 'col' => true, 'help' => 'Group questions into tabs.'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999'], 'col' => true],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
