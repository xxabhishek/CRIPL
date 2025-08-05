<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;


use App\Services\PlantService;
use App\Models\User;
use App\Models\Plant;

use Spatie\Permission\Models\Role;
use DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

use Illuminate\Support\Arr;

class UserController extends Controller
{



 public function __construct(


    ) {
        $this->middleware('auth');
        $this->middleware('permission:show-users', ['only' => ['index']]);
        $this->middleware('permission:add-users', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-users', ['only' => ['edit', 'update']]);
        $this->middleware('permission:destroy-users', ['only' => ['destroy']]);

    }



    public function index(Request $request)
    {

        $data = User::orderBy('id', 'DESC')->get();

        return view('admin.users.index', compact('data'))
            ->with('i', ($request->input('page', 1) - 1) * 5);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $roles = Role::all();
        // dd($roles);

        // $plants = Plant::where('deleted_at', null)->pluck('name', 'name')->all();

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'             => 'required|string|max:255',
            'email'            => 'required|email|unique:users,email',
            'password'         => 'required|min:6',
            'confirm_password' => 'required|same:password',
            'role'             => 'required|string|max:100',
            'status'           => 'required|string|max:300',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    public function show($id)
    {
        $user        = User::findOrFail($id);
        $roles       = $user->getRoleNames();
        $permissions = $user->getPermissionNames();

        return view('admin.users.show', compact('user', 'roles', 'permissions'));
    }

    public function edit(User $user)
    {
        // Check permission
        $this->authorize('edit-users');

        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('edit-users');

        $request->validate([
            'status' => 'required|in:Active,Inactive',
        ]);

        $user->status = $request->status;
        $user->save();

        return redirect()->route('users.index')->with('success', 'User status updated successfully.');
    }

    public function toggleStatus(Request $request, User $user)
    {
        if (! auth()->user()->can('change-user-status')) {
            abort(403, 'Unauthorized.');
        }

        $user->status = $user->status === 'Active' ? 'Inactive' : 'Active';
        $user->save();

        return back()->with('success', 'User status updated successfully.');
    }
}
