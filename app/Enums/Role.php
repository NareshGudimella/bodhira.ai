<?php

namespace App\Enums;

enum Role: string
{
    case Student = 'student';
    case Teacher = 'teacher';
    case Parent = 'parent';
    case Admin = 'admin';
    case SuperAdmin = 'super_admin';
    case ContentManager = 'content_manager';
    case WebAdmin = 'web_admin';

    public function label(): string
    {
        return match ($this) {
            self::Student => 'Student',
            self::Teacher => 'Teacher',
            self::Parent => 'Parent',
            self::Admin => 'School Admin',
            self::SuperAdmin => 'Super Admin',
            self::ContentManager => 'Content Manager',
            self::WebAdmin => 'Web Admin',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
