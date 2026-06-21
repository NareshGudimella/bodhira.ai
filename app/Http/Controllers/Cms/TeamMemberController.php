<?php

namespace App\Http\Controllers\Cms;

use App\Models\Cms\TeamMember;

class TeamMemberController extends CmsResourceController
{
    protected function model(): string { return TeamMember::class; }
    protected function routeBase(): string { return 'cms.team'; }
    protected function labels(): array { return ['Team member', 'Team']; }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120'], 'col' => true],
            ['name' => 'role', 'label' => 'Role / Title', 'type' => 'text', 'rules' => ['nullable', 'string', 'max:120'], 'col' => true],
            ['name' => 'photo_url', 'label' => 'Photo', 'type' => 'image', 'rules' => ['nullable', 'string', 'max:255']],
            ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea', 'rules' => ['nullable', 'string']],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'rules' => ['nullable', 'integer', 'min:0', 'max:9999'], 'col' => true],
            ['name' => 'is_active', 'label' => 'Visible', 'type' => 'boolean', 'rules' => ['nullable', 'boolean'], 'col' => true],
        ];
    }
}
