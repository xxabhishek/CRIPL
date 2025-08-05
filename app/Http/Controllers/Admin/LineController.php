<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Line;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LineController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $lines = Line::with(['client', 'plant'])->get();
        return view('admin.line.index', compact('lines'));
    }

    public function create()
    {
        $clients = Client::all();
        $plants  = Plant::all();
        return view('admin.line.create', compact('clients', 'plants'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'client_id' => 'nullable|exists:clients,client_id',
            'plant_id'  => 'nullable|exists:plants,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Line::create($request->only(['name', 'client_id', 'plant_id']));

        return redirect()->route('line.index')->with('success', 'Line created successfully.');
    }

    public function show($id)
    {
        $line = Line::with(['client', 'plant'])->findOrFail($id);
        return view('admin.line.show', compact('line'));
    }

    public function edit($id)
    {
        $line = Line::findOrFail($id);
        // $clients = Client::all();
        // $plants = Plant::all();
        return view('admin.line.edit', compact('line'));
    }

    public function update(Request $request, $id)
    {
        $line = Line::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'client_id' => 'nullable|exists:clients,client_id',
            'plant_id'  => 'nullable|exists:plants,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $line->update($request->only(['name', 'client_id', 'plant_id']));

        return redirect()->route('line.index')->with('success', 'Line updated successfully.');
    }

    public function destroy($id)
    {
        $line = Line::findOrFail($id);
        $line->delete();
        return response()->json(['message' => 'Line deleted successfully'], 200);
    }
}
