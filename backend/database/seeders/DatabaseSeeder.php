<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Test Branch
        $branch = \App\Models\Branch::create([
            'name' => 'Main Branch',
            'slug' => 'main-branch',
            'address' => '123 Gym Street',
        ]);

        // 2. Create Super Admin
        $admin = \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'admin@ultragym.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'is_super_admin' => true,
            'last_active_branch_id' => $branch->id,
        ]);

        // 3. Create a test receptionist Role for the branch
        $role = \App\Models\Role::create([
            'name' => 'Receptionist',
            'branch_id' => $branch->id,
        ]);

        // 4. Set team context for RBAC assignment
        setPermissionsTeamId($branch->id);

        $admin->assignRole($role);
    }
}
