<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    //
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function managePermissions(User $user)
    {
        $roles       = Role::all();
        $permissions = Permission::all();
        return view('admin.users.permission', compact('user', 'roles', 'permissions'));
    }

//      public function updatePermissions(Request $request, User $user)
// {
//     try {
//         $this->authorize('manage-permissions', $user);

//         $request->validate([
//             'roles' => 'array|exists:roles,name',
//             'permissions' => 'array|exists:permissions,name',
//         ]);

//         \Log::info('Updating permissions for user ID ' . $user->id, [
//             'input_roles' => $request->input('roles', []),
//             'input_permissions' => $request->input('permissions', []),
//         ]);
//  dd($request);
//         $user->syncRoles($request->input('roles', []));
//         $user->syncPermissions($request->input('permissions', []));

//         return redirect()->route('users.permissions', $user->id)->with('success', 'Permissions updated successfully.');
//     } catch (\Exception $e) {
//         \Log::error('Error updating permissions for user ID ' . $user->id . ': ' . $e->getMessage());
//         return redirect()->back()->with('error', 'Failed to update permissions: ' . $e->getMessage());
//     }
// }

    public function updatePermissions(Request $request, User $user)
    {
        try {
            // Authorization check
            $this->authorize('manage-permissions', $user);

            // Validate the request data
            $request->validate([
                'roles'         => 'nullable|array',
                'roles.*'       => 'string|exists:roles,name',
                'permissions'   => 'nullable|array',
                'permissions.*' => 'string',
            ]);

            // Log input for debugging
            \Log::info('Updating roles/permissions for user ID: ' . $user->id, [
                'roles'       => $request->roles,
                'permissions' => $request->permissions,
            ]);

            // Validate permissions exist in DB
            $allPermissionNames   = \Spatie\Permission\Models\Permission::pluck('name')->toArray();
            $submittedPermissions = $request->permissions ?? [];
            $invalidPermissions   = array_diff($submittedPermissions, $allPermissionNames);

            if (! empty($invalidPermissions)) {
                \Log::error('Invalid permissions submitted: ', $invalidPermissions);
                return redirect()->back()->with('error', 'Some permissions are invalid: ' . implode(', ', $invalidPermissions));
            }

            // Sync roles and permissions
            $user->syncRoles($request->roles ?? []);
            $user->syncPermissions($submittedPermissions);

            // Reload user permissions to reflect in UI immediately
            $user->load('roles', 'permissions');

            return redirect()->route('users.permissions', $user->id)->with('success', 'Permissions updated successfully.');
        } catch (\Exception $e) {
            \Log::error("Failed to update permissions for user ID {$user->id}: {$e->getMessage()}");

            return redirect()->back()->with('error', 'Failed to update permissions: ' . $e->getMessage());
        }
    }

    // In UserController.php
    public function destroy(User $user)
    {
        dd('deleted');
        try {
            $user->delete();

            return redirect()->route('users.index')->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            \Log::error('Error deleting user: ' . $e->getMessage());

            return redirect()->route('users.index')->with('error', 'Failed to delete user. Please try again later.');
        }
    }

}
