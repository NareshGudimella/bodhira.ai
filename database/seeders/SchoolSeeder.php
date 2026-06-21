<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::updateOrCreate(
            ['code' => 'BDH001'],
            [
                'name' => 'Bodhira Demo School',
                'slug' => 'bodhira-demo',
                'email' => 'info@bodhira.demo',
                'phone' => '+919999900001',
                'city' => 'Hyderabad',
                'state' => 'Telangana',
                'country' => 'India',
                'plan' => 'pro',
                'status' => 'active',
            ]
        );

        School::updateOrCreate(
            ['code' => 'BDH002'],
            [
                'name' => 'Vidya Public School',
                'slug' => 'vidya-public',
                'email' => 'info@vidya.demo',
                'phone' => '+919999900002',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'country' => 'India',
                'plan' => 'free',
                'status' => 'active',
            ]
        );

        $extras = [
            ['code' => 'BDH003', 'name' => 'Sunrise International', 'slug' => 'sunrise-intl', 'city' => 'Mumbai', 'state' => 'Maharashtra', 'plan' => 'enterprise', 'plan_expires_at' => now()->addDays(20), 'status' => 'active'],
            ['code' => 'BDH004', 'name' => 'Greenwood High',         'slug' => 'greenwood-high', 'city' => 'Chennai', 'state' => 'Tamil Nadu', 'plan' => 'starter', 'plan_expires_at' => now()->addDays(45), 'status' => 'active'],
            ['code' => 'BDH005', 'name' => 'Ravindra Public',         'slug' => 'ravindra-public', 'city' => 'Pune', 'state' => 'Maharashtra', 'plan' => 'pro', 'plan_expires_at' => now()->addDays(75), 'status' => 'active'],
            ['code' => 'BDH006', 'name' => 'St. Marys Academy',       'slug' => 'st-marys', 'city' => 'Kochi', 'state' => 'Kerala', 'plan' => 'starter', 'status' => 'inactive'],
            ['code' => 'BDH007', 'name' => 'New Horizons School',     'slug' => 'new-horizons', 'city' => 'Kolkata', 'state' => 'West Bengal', 'plan' => 'pro', 'plan_expires_at' => now()->addDays(15), 'status' => 'active'],
        ];
        foreach ($extras as $row) {
            School::updateOrCreate(['code' => $row['code']], array_merge([
                'email' => strtolower(str_replace(' ', '', $row['slug'])).'@bodhira.demo',
                'phone' => '+9199999'.str_pad((string) random_int(10000, 99999), 5, '0', STR_PAD_LEFT),
                'country' => 'India',
            ], $row));
        }
    }
}
