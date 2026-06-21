<?php

namespace App\Http\Resources;

use App\Enums\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role?->value,
            'role_label' => $this->role instanceof Role ? $this->role->label() : null,
            'avatar' => $this->avatar,
            'grade' => $this->grade,
            'gender' => $this->gender,
            'dob' => $this->dob?->toDateString(),
            'status' => $this->status,
            'school' => $this->whenLoaded('school', fn () => [
                'id' => $this->school->id,
                'name' => $this->school->name,
                'code' => $this->school->code,
                'logo' => $this->school->logo,
            ]),
            'email_verified' => (bool) $this->email_verified_at,
            'phone_verified' => (bool) $this->phone_verified_at,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
