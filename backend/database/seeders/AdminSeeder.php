<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Seed the one and only admin account.
     * This is the ONLY way an admin account is ever created.
     * There is no registration endpoint that allows admin creation.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@omnistock.com'],
            [
                'name'      => 'System Admin',
                'password'  => Hash::make('Admin@1234'),
                'role_id'   => $adminRole->id,
                'is_active' => true,
            ]
        );
    }
}
