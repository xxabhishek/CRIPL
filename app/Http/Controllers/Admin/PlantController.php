<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PlantController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of plants.
     */
    public function index()
    {
        $plants = Plant::all();
        return view('admin.plant.index', compact('plants'));
    }

    /**
     * Show the form for creating a new plant.
     */
    public function create()
    {
        return view('admin.plant.create');
    }

    /**
     * Store a newly created plant in storage.
     */
    public function store(Request $request)
    {
        //dd($request->all());
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Plant::create($request->only(['name']));

        return redirect()->route('plant.index')->with('success', 'Plant created successfully.');
    }

    /**
     * Show the form for editing the specified plant.
     */
    public function edit($id)
    {
        $plant = Plant::findOrFail($id);
        return view('admin.plant.edit', compact('plant'));
    }

    /**
     * Update the specified plant in storage.
     */
    public function update(Request $request, $id)
    {
        $plant = Plant::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $plant->update($request->only(['name']));

        return redirect()->route('plant.index')->with('success', 'Plant updated successfully.');
    }

    /**
     * Remove the specified plant from storage.
     */
    public function destroy($id)
    {
        try {
            $plant = Plant::findOrFail($id);
            $plant->delete();
            return redirect()->route('plant.index')->with('success', 'Plant deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('plant.index')->with('error', $e->getMessage());
        }
    }
}
