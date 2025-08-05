<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClientTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $clientTypes = ClientType::all();
        return view('admin.client_type.index', compact('clientTypes'));
    }

    public function create()
    {
        return view('admin.client_type.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:client_types,name',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        ClientType::create($request->only('name'));

        return redirect()->route('client_type.index')->with('success', 'Client Type created successfully.');
    }

    public function show($id)
    {
        $clientType = ClientType::findOrFail($id);
        return view('admin.client_type.show', compact('clientType'));
    }

    public function edit($id)
    {
        $clientType = ClientType::findOrFail($id);
        return view('admin.client_type.edit', compact('clientType'));
    }

    public function update(Request $request, $id)
    {
        $clientType = ClientType::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:client_types,name,' . $id,
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $clientType->update($request->only('name'));

        return redirect()->route('client_type.index')->with('success', 'Client Type updated successfully.');
    }

    public function destroy($id)
    {
        $clientType = ClientType::findOrFail($id);
        $clientType->delete();
        return response()->json(['message' => 'Client Type deleted successfully'], 200);
    }
}