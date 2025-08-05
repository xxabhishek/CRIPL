<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientType;
use App\Models\Manufacturer;
use App\Models\Plant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ManufacturerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $manufacturers = Manufacturer::with('clientType')->get();
        return view('admin.manufacturer.index', compact('manufacturers'));
    }

    public function create()
    {
        $clientTypes          = ClientType::all();
        $plants               = Plant::all();
        $nextManufacturerCode = 'MF' . str_pad(Manufacturer::count() + 1, 5, '0', STR_PAD_LEFT);
        return view('admin.manufacturer.create', compact('clientTypes', 'nextManufacturerCode', 'plants'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'manufacturer_name' => 'required|string|max:255',
            'address'           => 'nullable|string',
            'contact_person'    => 'nullable|string|max:100',
            'email'             => 'nullable|email|max:255',
            'mobile'            => 'nullable|string|max:20',
            'client_type_id'    => 'nullable|exists:client_types,id',
            'plant_id.*'        => 'exists:plants,id',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $manufacturer_code = 'MF' . str_pad(Manufacturer::count() + 1, 5, '0', STR_PAD_LEFT);

        Manufacturer::create(array_merge(
            $request->only([
                'manufacturer_name', 'address', 'contact_person',
                'email', 'mobile', 'client_type_id',
            ]),
            ['manufacturer_code' => $manufacturer_code]
        ));

        return redirect()->route('manufacturer.index')->with('success', 'Manufacturer created successfully.');
    }

    public function show($id)
    {
        $manufacturer = Manufacturer::with('clientType')->findOrFail($id);
        return view('admin.manufacturer.show', compact('manufacturer'));
    }

    public function edit($id)
    {
        $manufacturer = Manufacturer::findOrFail($id);
        $clientTypes  = ClientType::all();
        return view('admin.manufacturer.edit', compact('manufacturer', 'clientTypes'));
    }

    public function update(Request $request, $id)
    {
        $manufacturer = Manufacturer::findOrFail($id);
        $plants       = Plant::all();

        $validator = Validator::make($request->all(), [
            'manufacturer_name' => 'required|string|max:255',
            'address'           => 'nullable|string',
            'contact_person'    => 'nullable|string|max:100',
            'email'             => 'nullable|email|max:255',
            'mobile'            => 'nullable|string|max:20',
            'client_type_id'    => 'nullable|exists:client_types,id',
            'plant_id.*'        => 'exists:plants,id',

        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $manufacturer->update($request->only([
            'manufacturer_name', 'address', 'contact_person',
            'email', 'mobile', 'client_type_id',
        ]));

        return redirect()->route('manufacturer.index')->with('success', 'Manufacturer updated successfully.');
    }

    public function destroy($id)
    {
        $manufacturer = Manufacturer::findOrFail($id);
        $manufacturer->delete();
        return response()->json(['message' => 'Manufacturer deleted successfully'], 200);
    }
}
