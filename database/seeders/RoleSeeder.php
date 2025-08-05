<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    public function run()
    {
        // Check if 'admin' role exists before creating (avoid duplication)
        if (!Role::where('name', 'admin')->where('guard_name', 'web')->exists()) {
            Role::create(['name' => 'admin', 'guard_name' => 'web']);
        }

        // Check if 'InwProd' role exists before creating
        if (!Role::where('name', 'Production')->where('guard_name', 'web')->exists()) {
            Role::create(['name' => 'Production', 'guard_name' => 'web']);
        }

        // Check if 'DispatchEncharge' role exists before creating
        if (!Role::where('name', 'DispatchEncharge')->where('guard_name', 'web')->exists()) {
            Role::create(['name' => 'DispatchEncharge', 'guard_name' => 'web']);
        }

        // Check if 'Masters' role exists before creating
        if (!Role::where('name', 'Masters')->where('guard_name', 'web')->exists()) {
            Role::create(['name' => 'Masters', 'guard_name' => 'web']);
        }

        $superAdminRole = Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'web']);

        // SuperAdmin User (SuperAdmin has all roles and permissions)
        $superAdminUser = User::firstOrCreate([
            'email' => 'admin@gmail.com', // Add your superadmin email
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('superadmin1234'), // Add your superadmin password
        ]);
        $superAdminUser->assignRole($superAdminRole);  // Assign
    }
}
