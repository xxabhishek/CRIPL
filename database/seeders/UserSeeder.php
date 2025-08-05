<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Define the permissions
    //     $permissions = [

    //         //plant
    //         'add-plant',
    //         'show-plant',
    //         'edit-plant',
    //         'update-plant',
    //         'delete-plant',

    //         //client
    //         'add-client',
    //         'show-client',
    //         'edit-client',
    //         'update-client',
    //         'delete-client',

    //         //ClientType
    //         'add-clienttype',
    //         'show-clienttype',
    //         'edit-clienttype',
    //         'update-clienttype',
    //         'delete-clienttype',

    //         //line
    //         'add-line',
    //         'show-line',
    //         'edit-line',
    //         'update-line',
    //         'delete-line',

    //         //manufacturer
    //         'add-manufacturer',
    //         'show-manufacturer',
    //         'edit-manufacturer',
    //         'update-manufacturer',
    //         'delete-manufacturer',

    //         //manufacturer type
    //         'add-manufacturertype',
    //         'show-manufacturertype',
    //         'edit-manufacturertype',
    //         'update-manufacturertype',
    //         'delete-manufacturertype',

    //         //inward
    //         'add-inward',
    //         'show-inward',
    //         'edit-inward',
    //         'update-inward',
    //         'delete-inward',

    //         //plan
    //         'add-plan',
    //         'show-plan',
    //         'edit-plan',
    //         'update-plan',
    //         'delete-plan',

    //         //user
    //         'add-user',
    //         'show-user',
    //         'edit-user',
    //         'update-user',
    //         'delete-user',

    //         //role
    //         'add-role',
    //         'show-role',
    //         'edit-role',
    //         'update-role',
    //         'delete-role',


    //     ];

    //     // Create permissions if they do not exist
    //     foreach ($permissions as $permission) {
    //         if (!Permission::where('name', $permission)->exists()) {
    //             Permission::create(['name' => $permission]);
    //         }
    //     }

    //     // Assign permissions to the admin role
    //     $adminRole = Role::findByName('admin');
    //     $permissions = Permission::all(); // Get all permissions
    //     $adminRole->givePermissionTo($permissions); // Give all permissions to the admin



    //     // Check if the employee role exists, if not, create it
    //     if (!Role::where('name', 'InwProd')->exists()) {
    //         $employeeRole = Role::create(['name' => 'InwProd']);
    //     } else {
    //         $employeeRole = Role::findByName('InwProd');
    //     }



    //     // Permissions specific to the employee
    //     $employeePermissions = [

    //         //inward
    //         'add-inward',
    //         'show-inward',
    //         'edit-inward',
    //         'update-inward',
    //         'delete-inward',
    //         //plan
    //         'add-plan',
    //         'show-plan',
    //         'edit-plan',
    //         'update-plan',
    //         'delete-plan',
    //     ];

    //     // Assign permissions to the employee role
    //     $employeeRole->givePermissionTo($employeePermissions);
    }
}
