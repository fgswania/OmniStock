<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['name' => 'admin'],
            ['description' => 'Full access to the OmniStock system.']
        );

        Role::firstOrCreate(
            ['name' => 'manager'],
            ['description' => 'Manages inventory and daily business operations.']
        );

        Role::firstOrCreate(
            ['name' => 'staff'],
            ['description' => 'Handles daily sales and assigned inventory tasks.']
        );
    }
}
