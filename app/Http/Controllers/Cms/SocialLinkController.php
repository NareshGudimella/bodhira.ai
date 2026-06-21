<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\SocialLink;

class SocialLinkController extends CmsResourceController
{
    protected function model(): string { return SocialLink::class; }
    protected function routeBase(): string { return 'cms.social'; }
    protected function labels(): array { return ['Social link', 'Social Links']; }

    protected function fields(): array
    {
        return [
            ['name' => 'platform', 'label' => 'Platform', 'type' => 'text', 'rules' => ['required', 'string', 'max:40'], 'col' => true, 'help' => 'facebook, x, instagram, youtube, linkedin'],
            ['name' => 'url', 'label' => 'URL', 'type' => 'text', 'rules' => ['required', 'url', 'max:255'], 'col' => true],
            ['name' => 'icon', 'label' => 'Icon (Font Awesome class)', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:60'], 'help' => 'e.g. fab fa-instagram'],
            ['name' => 'label', 'label' => 'Label', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:80']],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999'], 'col' => true],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
