<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
// use Spatie\Permission\Contracts\Role;
use Spatie\Permission\Models\Role;


class AuthController extends Controller
{
    //

public function login(Request $request)
{
    try {
        $credentials = $request->only('email', 'password');
        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if (!$user) {
            return redirect()->back()->withErrors([
                'login' => 'Invalid email address.'
            ]);
        }

        if (!Hash::check($credentials['password'], $user->password)) {
            return redirect()->back()->withErrors([
                'login' => 'Incorrect password.'
            ]);
        }

        if ($user->status !== 'Active') {
            return redirect()->back()->withErrors([
                'login' => 'Your account is inactive. Please contact the administrator.'
            ]);
        }

        Auth::login($user);
        return redirect()->route('home');

    } catch (\Exception $e) {
        return redirect()->back()->withErrors([
            'login' => 'An error occurred while processing your request. Please try again later.'
        ]);
    }
}


    //Register
    public function register(Request $request)
{
    // Validate the request
    $validatedData = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|confirmed|min:6',
    ]);

    // Create the new user
    $user = User::create([
        'name' => $validatedData['name'],
        'email' => $validatedData['email'],
        'password' => Hash::make($validatedData['password']),
    ]);

    // Assign the 'demo' role if it exists
    $role = Role::where('name', 'demo')->first();
    if ($role) {
        $user->assignRole($role);
    } else {
        // Optionally create the role if it doesn't exist
        $role = Role::create(['name' => 'demo']);
        $user->assignRole($role);
    }

    // Redirect to login page with success message
    return redirect()->route('login')->with('success', 'Registration successful! Please log in.');

    // Assign default permissions if required (uncomment and implement if needed)
    // $defaultPermissions = User::UserDefaultPermission();
    // $user->givePermissionTo($defaultPermissions);

    // Redirect to login page with success message
    // return redirect()->route('login')->with('success', 'Registration successful! Please log in.');
}




    public function logout(){
        Auth::logout();
        return redirect()->route('login');

    }
}
