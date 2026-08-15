<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create([
            'name' => 'admin',
            'description' => 'Full access to the OmniStock system.',
        ]);

        Role::create([
            'name' => 'manager',
            'description' => 'Manages inventory and daily business operations.',
        ]);

        Role::create([
            'name' => 'staff',
            'description' => 'Handles daily sales and assigned inventory tasks.',
        ]);
    }
}