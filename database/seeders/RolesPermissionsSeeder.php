<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Define all permissions
        $permissions = [
            // Plant-related permissions
            'add-plant',
            'show-plant',
            'edit-plant',
            'update-plant',
            'delete-plant',

            // Client-related permissions
            'add-client',
            'show-client',
            'edit-client',
            'update-client',
            'delete-client',

            // Client Type-related permissions
            'add-clienttype',
            'show-clienttype',
            'edit-clienttype',
            'update-clienttype',
            'delete-clienttype',

            // Line-related permissions
            'add-line',
            'show-line',
            'edit-line',
            'update-line',
            'delete-line',

            // Manufacturer-related permissions
            'add-manufacturer',
            'show-manufacturer',
            'edit-manufacturer',
            'update-manufacturer',
            'delete-manufacturer',

            // Manufacturer Type-related permissions
            'add-manufacturertype',
            'show-manufacturertype',
            'edit-manufacturertype',
            'update-manufacturertype',
            'delete-manufacturertype',

            // Inward-related permissions
            'add-inward',
            'show-inward',
            'edit-inward',
            'update-inward',
            'delete-inward',
            'check-coil-no',
            'check-crr-no',
            'get-next-crr-no',
            'grades-search',
            'get-plant-clients',

            // Plan-related permissions
            'plans/create',
            'show-plan',
            'edit-plan',
            'update-plan',
            'destroy-plan',
            'approve-plan',
            'under-production-plan',
            'completed-plan',
            'ready-to-dispatch-plan',
            'dispatched-plan',
            'recreate-plan',
            'get-crr-info',
            'get-client-info',
            'list-plans',
            'reject-plan',
            'download-excel-plan',
            'save-under-production',
            'save-dispatch',
            'save-production',
            'update-cuts',
            'clear-local-storage',

            // Dispatch-related permissions
            'add-dispatch',
            'show-dispatch',
            'edit-dispatch',
            'update-dispatch',
            'delete-dispatch',
            'ready-to-dispatch',
            'mark-ready-to-dispatch',

            // Scrap-related permissions
            'add-scrap',
            'show-scrap',
            'edit-scrap',
            'update-scrap',
            'delete-scrap',
            'get-coil-details',
            'save-scrap',

            // User-related permissions
            'add-users',
            'show-users',
            'show-user', // Add this
            'edit-users',
            'delete-users',
            'manage-permissions',

            // Role-related permissions
            'add-role',
            'show-role',
            'edit-role',
            'update-role',
            'delete-role',
            'roles',

            // Summary-related permissions
            'show-summary',
            'scrap-summary',
        ];

        // Create permissions in the database
        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name'       => $permission,
                'guard_name' => 'web',
            ]);
        }

        // Fetch all permissions from the database
        $allPermissions = Permission::all()->pluck('name')->toArray();

        // Create SuperAdmin role and assign all permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'web']);
        $superAdminRole->syncPermissions($allPermissions);

        // Create the SuperAdmin user
        $superAdminUser = User::firstOrCreate([
            'email' => 'superadmin@gmail.com',
        ], [
            'name'     => 'Super Admin',
            'password' => Hash::make('superadmin1234'),
            'status'   => 'Active',
        ]);
        $superAdminUser->assignRole($superAdminRole);

        // Create other roles without permissions
        $adminRole    = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $inwProdRole  = Role::firstOrCreate(['name' => 'Production', 'guard_name' => 'web']);
        $dispatchRole = Role::firstOrCreate(['name' => 'DispatchEncharge', 'guard_name' => 'web']);
        $mastersRole  = Role::firstOrCreate(['name' => 'Masters', 'guard_name' => 'web']);

        // Create Admin user
        $admin = User::firstOrCreate([
            'email' => 'Santosh.bhoyate@classicroofindia.com',
        ], [
            'name'     => 'Santosh Bhoyate',
            'password' => Hash::make('santosh1234'),
            'status'   => 'Active',
        ]);
        $admin->assignRole($adminRole);

        // Create Production user
        $inwProdUser = User::firstOrCreate([
            'email' => 'Production.cripl@gmail.com',
        ], [
            'name'     => 'Production User',
            'password' => Hash::make('production1234'),
            'status'   => 'Active',
        ]);
        $inwProdUser->assignRole($inwProdRole);

        // Create Dispatch user
        $dispatch = User::firstOrCreate([
            'email' => 'diwakar.mahajan@cripl.com',
        ], [
            'name'     => 'Diwakar Mahajan',
            'password' => Hash::make('dispatch1234'),
            'status'   => 'Active',
        ]);
        $dispatch->assignRole($dispatchRole);

        // Create Masters user
        $mastersUser = User::firstOrCreate([
            'email' => 'abhishekadatrao701@gmail.com',
        ], [
            'name'     => 'Abhishek',
            'password' => Hash::make('abhishek1234'),
            'status'   => 'Active',
        ]);
        $mastersUser->assignRole($mastersRole);

        // Create Excess user with Masters role
        $excessUser = User::firstOrCreate([
            'email' => 'yogesh.landge@cripl.com',
        ], [
            'name'     => 'Yogesh Landge',
            'password' => Hash::make('excessuser1234'),
            'status'   => 'Active',
        ]);
        $excessUser->assignRole($mastersRole);
    }
}

// namespace Database\Seeders;

// use App\Models\User;
// use Illuminate\Database\Seeder;
// use Illuminate\Support\Facades\Hash;
// use Spatie\Permission\Models\Permission;
// use Spatie\Permission\Models\Role;

// class RolesPermissionsSeeder extends Seeder
// {
//     public function run()
//     {
//         // Define all permissions, including those derived from routes
//         $permissions = [
//             // Plant-related permissions
//             'add-plant',
//             'show-plant',
//             'edit-plant',
//             'update-plant',
//             'delete-plant',

//             // Client-related permissions
//             'add-client',
//             'show-client',
//             'edit-client',
//             'update-client',
//             'delete-client',

//             // Client Type-related permissions
//             'add-clienttype',
//             'show-clienttype',
//             'edit-clienttype',
//             'update-clienttype',
//             'delete-clienttype',

//             // Line-related permissions
//             'add-line',
//             'show-line',
//             'edit-line',
//             'update-line',
//             'delete-line',

//             // Manufacturer-related permissions
//             'add-manufacturer',
//             'show-manufacturer',
//             'edit-manufacturer',
//             'update-manufacturer',
//             'delete-manufacturer',

//             // Manufacturer Type-related permissions
//             'add-manufacturertype',
//             'show-manufacturertype',
//             'edit-manufacturertype',
//             'update-manufacturertype',
//             'delete-manufacturertype',

//             // Inward-related permissions
//             'add-inward',
//             'show-inward',
//             'edit-inward',
//             'update-inward',
//             'delete-inward',
//             'check-coil-no',     // For checkCoilNo route
//             'check-crr-no',      // For checkCrrNo route
//             'get-next-crr-no',   // For getNextCrrNo route
//             'grades-search',     // For getGradesSearch route
//             'get-plant-clients', // For getplantclients route

//             // Plan-related permissions
//             'plans/create',
//             'show-plan',
//             'edit-plan',
//             'update-plan',
//             'destroy-plan',
//             'approve-plan',
//             'under-production-plan',
//             'completed-plan',
//             'ready-to-dispatch-plan',
//             'dispatched-plan',
//             'recreate-plan',         // For recreate route
//             'get-crr-info',          // For getCrrinfoInward route
//             'get-client-info',       // For getClientinfoInward route
//             'list-plans',            // For plans.list route
//             'reject-plan',           // For reject route
//             'download-excel-plan',   // For downloadExcel route
//             'save-under-production', // For saveUnderProduction route
//             'save-dispatch',         // For saveDispatch route
//             'save-production',       // For saveProduction route
//             'update-cuts',           // For updateCuts route
//             'clear-local-storage',   // For clearLocalStorage route

//             // Dispatch-related permissions
//             'add-dispatch',
//             'show-dispatch',
//             'edit-dispatch',
//             'update-dispatch',
//             'delete-dispatch',
//             'ready-to-dispatch', // For readyToDispatch and markReadyToDispatch routes

//             // Scrap-related permissions
//             'add-scrap',
//             'show-scrap',
//             'edit-scrap',
//             'update-scrap',
//             'delete-scrap',
//             'get-coil-details', // For getCoilDetails route
//             'save-scrap',       // For saveScrap route

//             // User-related permissions
//             'add-users',
//             'show-users',
//             'edit-users',
//             'delete-users',
//             'manage-permissions', // For managePermissions and updatePermissions routes

//             // Role-related permissions
//             'add-role',
//             'show-role',
//             'edit-role',
//             'update-role',
//             'delete-role',
//             'roles',

//                              // Summary-related permissions
//             'show-summary',  // For summary route
//             'scrap-summary', // For scrap route in SummaryController
//         ];

//         // Create permissions
//         foreach ($permissions as $permission) {
//             Permission::firstOrCreate([
//                 'name'       => $permission,
//                 'guard_name' => 'web',
//             ]);
//         }

//         // Create SuperAdmin role and assign all permissions
//         $superAdminRole = Role::firstOrCreate(['name' => 'SuperAdmin', 'guard_name' => 'web']);
//         $superAdminRole->syncPermissions($permissions);

//         // Create the SuperAdmin user
//         $superAdminUser = User::firstOrCreate([
//             'email' => 'superadmin@gmail.com',
//         ], [
//             'name'     => 'Super Admin',
//             'password' => Hash::make('superadmin1234'),
//             'status'   => 'Active',
//         ]);
//         $superAdminUser->assignRole($superAdminRole);

//         // Create Admin role and assign most permissions (excluding user/role management)
//         $adminRole = Role::firstOrCreate(['name' => 'Admin']);
//         $adminRole->syncPermissions([
//             // Plant-related permissions
//             'add-plant',
//             'show-plant',
//             'edit-plant',
//             'update-plant',
//             'delete-plant',

//             // Client-related permissions
//             'add-client',
//             'show-client',
//             'edit-client',
//             'update-client',
//             'delete-client',

//             // Client Type-related permissions
//             'add-clienttype',
//             'show-clienttype',
//             'edit-clienttype',
//             'update-clienttype',
//             'delete-clienttype',

//             // Line-related permissions
//             'add-line',
//             'show-line',
//             'edit-line',
//             'update-line',
//             'delete-line',

//             // Manufacturer-related permissions
//             'add-manufacturer',
//             'show-manufacturer',
//             'edit-manufacturer',
//             'update-manufacturer',
//             'delete-manufacturer',

//             // Manufacturer Type-related permissions
//             'add-manufacturertype',
//             'show-manufacturertype',
//             'edit-manufacturertype',
//             'update-manufacturertype',
//             'delete-manufacturertype',

//             // Inward-related permissions
//             'add-inward',
//             'show-inward',
//             'edit-inward',
//             'update-inward',
//             'delete-inward',
//             'check-coil-no',
//             'check-crr-no',
//             'get-next-crr-no',
//             'grades-search',
//             'get-plant-clients',

//             // Plan-related permissions
//             'plans/create',
//             'show-plan',
//             'edit-plan',
//             'update-plan',
//             'destroy-plan',
//             'approve-plan',
//             'under-production-plan',
//             'completed-plan',
//             'ready-to-dispatch-plan',
//             'dispatched-plan',
//             'recreate-plan',
//             'get-crr-info',
//             'get-client-info',
//             'list-plans',
//             'reject-plan',
//             'download-excel-plan',
//             'save-under-production',
//             'save-dispatch',
//             'save-production',
//             'update-cuts',
//             'clear-local-storage',

//             // Dispatch-related permissions
//             'add-dispatch',
//             'show-dispatch',
//             'edit-dispatch',
//             'update-dispatch',
//             'delete-dispatch',
//             'ready-to-dispatch',

//             // Scrap-related permissions
//             'add-scrap',
//             'show-scrap',
//             'edit-scrap',
//             'update-scrap',
//             'delete-scrap',
//             'get-coil-details',
//             'save-scrap',

//             // Summary-related permissions
//             'show-summary',
//             'scrap-summary',
//         ]);

//         // Create Admin user
//         $admin = User::firstOrCreate([
//             'email' => 'Santosh.bhoyate@classicroofindia.com',
//         ], [
//             'name'     => 'Santosh Bhoyate',
//             'password' => Hash::make('santosh1234'),
//             'status'   => 'Active',
//         ]);
//         $admin->assignRole($adminRole);

//         // Create Production role and assign inward and plan permissions
//         $inwProdRole = Role::firstOrCreate(['name' => 'Production']);
//         $inwProdRole->syncPermissions([
//             'add-inward',
//             'show-inward',
//             'edit-inward',
//             'update-inward',
//             'delete-inward',
//             'check-coil-no',
//             'check-crr-no',
//             'get-next-crr-no',
//             'grades-search',
//             'get-plant-clients',
//             'plans/create',
//             'show-plan',
//             'edit-plan',
//             'update-plan',
//             'destroy-plan',
//             'approve-plan',
//             'under-production-plan',
//             'completed-plan',
//             'recreate-plan',
//             'get-crr-info',
//             'get-client-info',
//             'list-plans',
//             'reject-plan',
//             'download-excel-plan',
//             'save-under-production',
//             'save-production',
//             'update-cuts',
//             'clear-local-storage',
//             'show-summary',
//             'scrap-summary',
//         ]);

//         // Create Production user
//         $inwProdUser = User::firstOrCreate([
//             'email' => 'Production.cripl@gmail.com',
//         ], [
//             'name'     => 'Production User',
//             'password' => Hash::make('production1234'),
//             'status'   => 'Active',
//         ]);
//         $inwProdUser->assignRole('Production');

//         // Create DispatchEncharge role and assign dispatch permissions
//         $dispatchRole = Role::firstOrCreate(['name' => 'DispatchEncharge']);
//         $dispatchRole->syncPermissions([
//             'add-dispatch',
//             'show-dispatch',
//             'edit-dispatch',
//             'update-dispatch',
//             'delete-dispatch',
//             'ready-to-dispatch',
//             'save-dispatch',
//             'show-summary',
//             'scrap-summary',
//         ]);

//         // Create Dispatch user
//         $dispatch = User::firstOrCreate([
//             'email' => 'diwakar.mahajan@cripl.com',
//         ], [
//             'name'     => 'Diwakar Mahajan',
//             'password' => Hash::make('dispatch1234'),
//             'status'   => 'Active',
//         ]);
//         $dispatch->syncRoles(['DispatchEncharge']);

//         // Create Masters role and assign all permissions
//         $mastersRole = Role::firstOrCreate(['name' => 'Masters']);
//         $mastersRole->syncPermissions($permissions);

//         // Create Masters user
//         $mastersUser = User::firstOrCreate([
//             'email' => 'abhishekadatrao701@gmail.com',
//         ], [
//             'name'     => 'Abhishek',
//             'password' => Hash::make('abhishek1234'),
//             'status'   => 'Active',
//         ]);
//         $mastersUser->assignRole('Masters');

//         // Create Excess user with Masters role
//         $excessUser = User::firstOrCreate([
//             'email' => 'yogesh.landge@cripl.com',
//         ], [
//             'name'     => 'Yogesh Landge',
//             'password' => Hash::make('excessuser1234'),
//             'status'   => 'Active',
//         ]);
//         $excessUser->assignRole('Masters');
//     }
// }
