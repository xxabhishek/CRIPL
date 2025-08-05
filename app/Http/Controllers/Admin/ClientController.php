<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\ClientType;
use App\Models\Plant;
use App\Models\state;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Log;
use Storage;

class ClientController extends Controller
{
    public function __construct()
    {
        // Apply authentication middleware
        $this->middleware('auth');
    }

    /**
     * Display a listing of clients.
     */
    public function index()
    {
        $clients = Client::all();
        // dd($clients);
        return view('admin.client.index', compact('clients'));
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        // Generate client code
        $client_code = 'CL' . str_pad(Client::count() + 1, 5, '0', STR_PAD_LEFT);
        $clientTypes = ClientType::all();
        $states      = State::all();
        $plants      = Plant::all();

        return view('admin.client.create', compact('client_code', 'clientTypes', 'plants', 'states'));
    }

    // public function store(Request $request)
    // {
    //     // dd($request->all());
    //     // Validate the request
    //     $validator = Validator::make($request->all(), [
    //         'client_name'     => 'required|string|max:255',
    //         'client_code'     => 'required|string|max:50|unique:clients,client_code',
    //         'client_type_id'  => 'nullable|exists:client_types,id',
    //         'address'         => 'nullable|string',
    //         'contact_person'  => 'nullable|string|max:100',
    //         'email'           => 'nullable|email|max:255',
    //         'mobile'          => 'nullable|string|max:20',
    //         'plant_id'        => 'required|array',
    //         'plant_id.*'      => 'exists:plants,id',
    //         'acc_no'          => 'nullable|string|max:100',
    //         'bank_name'       => 'nullable|string|max:200',
    //         'ifsc_code'       => 'nullable|string|max:100',
    //         'acc_holder_name' => 'nullable|string|max:200',
    //         'gst_no'          => 'nullable|string|max:100',
    //         'pan_no'          => 'nullable|string|max:100',
    //         'upload_invoice'  => 'nullable|file|mimes:pdf,jpg,jpeg,png,xlsx,xls|max:2048',
    //         'state'           => 'nullable|string|exists:states,state',
    //         'state_code'      => 'nullable|string|exists:states,state_code',

    //         'state_id'        => 'nullable|exists:states,id',
    //     ], [
    //         'upload_invoice.file'  => 'The invoice must be a valid file.',
    //         'upload_invoice.mimes' => 'The invoice must be a PDF, JPG, JPEG, or PNG file.',
    //         'upload_invoice.max'   => 'The invoice file size must not exceed 2MB.',
    //     ]);

    //     if ($validator->fails()) {
    //         return redirect()->back()->withErrors($validator)->withInput();
    //     }

    //     // Use a transaction for database operations
    //     DB::beginTransaction();
    //     try {
    //         // Create a new Client instance
    //         $client = new Client();
    //         $client->fill([
    //             'client_name'     => $request->client_name,
    //             'client_code'     => $request->client_code,
    //             'client_type_id'  => $request->client_type_id,
    //             'address'         => $request->address,
    //             'contact_person'  => $request->contact_person,
    //             'email'           => $request->email,
    //             'mobile'          => $request->mobile,
    //             'acc_no'          => $request->acc_no,
    //             'bank_name'       => $request->bank_name,
    //             'ifsc_code'       => $request->ifsc_code,
    //             'acc_holder_name' => $request->acc_holder_name,
    //             'gst_no'          => $request->gst_no,
    //             'pan_no'          => $request->pan_no,

    //         ]);

    //         if ($request->state && ! $request->state_code) {
    //             $state              = State::where('state', $request->state)->first();
    //             $client->state_code = $state ? $state->state_code : null;
    //         } else {
    //             $client->state_code = $request->state_code;
    //         }

    //         // Handle file upload
    //         if ($request->hasFile('upload_invoice') && $request->file('upload_invoice')->isValid()) {
    //             $file = $request->file('upload_invoice');
    //             // Sanitize file name
    //             $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '', $file->getClientOriginalName());
    //             try {
    //                 $filePath               = $file->storeAs('invoices', $fileName, 'public');
    //                 $client->upload_invoice = $filePath;
    //             } catch (\Exception $e) {
    //                 throw new \Exception('Failed to upload invoice: ' . $e->getMessage());
    //             }
    //         }

    //         // Save client to database
    //         $client->save();

    //         // Sync plant IDs
    //         if ($request->has('plant_id')) {
    //             $client->plants()->sync($request->plant_id);
    //         }

    //         DB::commit();
    //         return redirect()->route('client.index')->with('success', 'Client created successfully.');
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return redirect()->back()->with('error', 'Failed to create client: ' . $e->getMessage())->withInput();
    //     }
    // }

    /**
     * Show the form for editing the specified client.
     */

    public function store(Request $request)
    {
        // dd($request->all());
        // Log request data for debugging
        \Log::debug('Store Client Request', $request->all());

        // Validate the request
        $validator = Validator::make($request->all(), [
            'client_name'     => 'required|string|max:255',
            'client_code'     => 'required|string|max:50|unique:clients,client_code',
            'client_type_id'  => 'nullable|exists:client_types,id',
            'address'         => 'nullable|string',
            'contact_person'  => 'nullable|string|max:100',
            'email'           => 'nullable|email|max:255',
            'mobile'          => 'nullable|string|max:20',
            'plant_id'        => 'required|array',
            'plant_id.*'      => 'exists:plants,id',
            'acc_no'          => 'nullable|string|max:100',
            'bank_name'       => 'nullable|string|max:200',
            'ifsc_code'       => 'nullable|string|max:100',
            'acc_holder_name' => 'nullable|string|max:200',
            'gst_no'          => 'nullable|string|max:100',
            'pan_no'          => 'nullable|string|max:100',
            'upload_invoice'  => 'nullable|file|mimes:pdf,jpg,jpeg,png,xlsx,xls|max:2048',
            'state'           => 'nullable|string|exists:states,state',
            'state_code'      => 'nullable|string|exists:states,state_code',
            'state_id'        => 'nullable|exists:states,id', // Kept for consistency, but may not be used
        ], [
            'upload_invoice.file'  => 'The invoice must be a valid file.',
            'upload_invoice.mimes' => 'The invoice must be a PDF, JPG, JPEG, PNG, XLSX, or XLS file.',
            'upload_invoice.max'   => 'The invoice file size must not exceed 2MB.',
        ]);

        if ($validator->fails()) {
            \Log::error('Validation failed in store client', ['errors' => $validator->errors()->all()]);
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Use a transaction for database operations
        DB::beginTransaction();
        try {
            // Create a new Client instance
            $client = new Client();
            $client->fill([
                'client_name'     => $request->client_name,
                'client_code'     => $request->client_code,
                'client_type_id'  => $request->client_type_id,
                'address'         => $request->address,
                'contact_person'  => $request->contact_person,
                'email'           => $request->email,
                'mobile'          => $request->mobile,
                'acc_no'          => $request->acc_no,
                'bank_name'       => $request->bank_name,
                'ifsc_code'       => $request->ifsc_code,
                'acc_holder_name' => $request->acc_holder_name,
                'gst_no'          => $request->gst_no,
                'pan_no'          => $request->pan_no,
                'state'           => $request->state, // Added to store state
            ]);

            // Handle state and state_code
            if ($request->state && ! $request->state_code) {
                $state              = State::where('state', $request->state)->first();
                $client->state_code = $state ? $state->state_code : null;
            } else {
                $client->state_code = $request->state_code;
            }

            // Handle file upload
            if ($request->hasFile('upload_invoice') && $request->file('upload_invoice')->isValid()) {
                $file     = $request->file('upload_invoice');
                $fileName = time() . '_' . preg_replace('/[^A-Za-z0-9\-\_\.]/', '', $file->getClientOriginalName());
                try {
                    $filePath               = $file->storeAs('invoices', $fileName, 'public');
                    $client->upload_invoice = $filePath;
                } catch (\Exception $e) {
                    throw new \Exception('Failed to upload invoice: ' . $e->getMessage());
                }
            }

            // Save client to database
            $client->save();

            // Sync plant IDs
            if ($request->has('plant_id')) {
                $client->plants()->sync($request->plant_id);
            }

            DB::commit();
            \Log::info('Client created successfully', ['client_id' => $client->client_id, 'state' => $client->state]);
            return redirect()->route('client.index')->with('success', 'Client created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Failed to create client: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return redirect()->back()->with('error', 'Failed to create client: ' . $e->getMessage())->withInput();
        }
    }

    public function edit($id)
    {
        $client      = Client::with('plants')->findOrFail($id);
        $clientTypes = ClientType::all();
        $plants      = Plant::all();
        $states      = State::all();
        return view('admin.client.edit', compact('client', 'clientTypes', 'plants', 'states'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'client_name'     => 'required|string|max:255',
            'client_code'     => 'nullable|string|max:50|',
            'client_type_id'  => 'nullable|exists:client_types,id',
            'address'         => 'nullable|string',
            'contact_person'  => 'nullable|string|max:100',
            'email'           => 'nullable|email|max:255',
            'mobile'          => 'nullable|string|max:20',
            'plant_id'        => 'required|array',
            'plant_id.*'      => 'exists:plants,id',

            'acc_no'          => 'nullable|string|max:100',
            'bank_name'       => 'nullable|string|max:200',
            'ifsc_code'       => 'nullable|string|max:100',
            'acc_holder_name' => 'nullable|string|max:200',
            'gst_no'          => 'nullable|string|max:100',
            'pan_no'          => 'nullable|string|max:100',
            'upload_invoice'  => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10000',
            'state'           => 'nullable|string|exists:states,state',
            'state_code'      => 'nullable|string|exists:states,state_code',
        ]);

        // dd($request);
        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Find the client by ID
        $client = Client::findOrFail($id);

        // Update client fields
        $client->client_name     = $request->client_name;
        $client->client_code     = $request->client_code;
        $client->client_type_id  = $request->client_type_id;
        $client->address         = $request->address;
        $client->state           = $request->input('state');
        $client->contact_person  = $request->contact_person;
        $client->email           = $request->email;
        $client->mobile          = $request->mobile;
        $client->acc_no          = $request->acc_no;
        $client->bank_name       = $request->bank_name;
        $client->ifsc_code       = $request->ifsc_code;
        $client->acc_holder_name = $request->acc_holder_name;
        $client->gst_no          = $request->gst_no;
        $client->pan_no          = $request->pan_no;

        if ($request->input('state') && ! $request->input('state_code')) {
            $state              = State::where('state', $request->input('state'))->first();
            $client->state_code = $state ? $state->state_code : null;
        } else {
            $client->state_code = $request->input('state_code');
        }

        // Handle file upload for upload_invoice
        if ($request->hasFile('upload_invoice')) {
            // Delete old invoice if exists
            if ($client->upload_invoice && Storage::disk('public')->exists($client->upload_invoice)) {
                Storage::disk('public')->delete($client->upload_invoice);
            }
            $file                   = $request->file('upload_invoice');
            $fileName               = time() . '_' . $file->getClientOriginalName();
            $filePath               = $file->storeAs('invoices', $fileName, 'public');
            $client->upload_invoice = $filePath;
        }

        // Save the updated client
        $client->save();

        // Sync plants (assuming a many-to-many relationship)
        if ($request->has('plant_id')) {
            $client->plants()->sync($request->plant_id);
        }

        return redirect()->route('client.index')->with('success', 'Client updated successfully.');
    }
    /**
     * Display the specified client.
     */
    public function show($id)
    {
        $client = Client::with('plants')->findOrFail($id);
        $states = state::all();
        return view('admin.client.show', compact('client', 'states'));
    }

    /**
     * Remove the specified client from storage.
     */
    public function destroy($id)
    {
        $client = Client::findOrFail($id);
        $client->plants()->detach();
        $client->delete();
        return response()->json(['message' => 'Client deleted successfully'], 200);
    }

    public function createAddress(Request $request)
    {
        $clients            = Client::select('client_id', 'client_name', 'client_code', 'delivery_address')->get();
        $editMode           = false;
        $client_id          = null;
        $delivery_addresses = [];

        if ($request->has('edit_client_id')) {
            $client             = Client::findOrFail($request->input('edit_client_id'));
            $editMode           = true;
            $client_id          = $client->client_id;
            $delivery_addresses = $client->delivery_address ?? [];
        }

        return view('admin.deladdress.create', compact('clients', 'editMode', 'client_id', 'delivery_addresses'));
    }

    // Show the delivery addresses index page
    public function indexAddresses()
    {
        $clients = Client::select('client_id', 'client_name', 'client_code', 'delivery_address')->get();
        return view('admin.deladdress.index', compact('clients'));
    }

    // Store new delivery addresses
    public function storeAddresses(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id'            => 'required|exists:clients,client_id',
            'delivery_addresses'   => 'required|array|min:1',
            'delivery_addresses.*' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            Log::error('Validation errors: ' . json_encode($validator->errors()->all()));
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $client                   = Client::findOrFail($request->client_id);
        $existingAddresses        = is_array($client->delivery_address) ? $client->delivery_address : [];
        $newAddresses             = array_filter($request->delivery_addresses, 'trim');
        $deliveryAddresses        = array_values(array_unique(array_merge($existingAddresses, $newAddresses)));
        $client->delivery_address = $deliveryAddresses;
        $client->save();

        Log::info('Delivery addresses saved for client_id: ' . $request->client_id, ['addresses' => $deliveryAddresses]);

        return redirect()->route('client.addresses.index')->with('success', 'Delivery addresses saved successfully.');
    }

    // Update existing delivery addresses
    public function updateAddresses(Request $request, Client $client)
    {
        $validator = Validator::make($request->all(), [
            'delivery_addresses'   => 'required|array|min:1',
            'delivery_addresses.*' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            Log::error('Validation errors: ' . json_encode($validator->errors()->all()));
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $deliveryAddresses        = array_values(array_unique(array_filter($request->delivery_addresses, 'trim')));
        $client->delivery_address = $deliveryAddresses;
        $client->save();

        Log::info('Delivery addresses updated for client_id: ' . $client->client_id, ['addresses' => $deliveryAddresses]);

        return redirect()->route('client.addresses.index')->with('success', 'Delivery addresses updated successfully.');
    }

    // Autocomplete for delivery addresses
    public function addressAutocomplete(Request $request)
    {
        $term      = $request->get('term');
        $addresses = [];

        $clients = Client::whereNotNull('delivery_address')->get();
        foreach ($clients as $client) {
            if (is_array($client->delivery_address)) {
                foreach ($client->delivery_address as $address) {
                    if (stripos($address, $term) !== false) {
                        $addresses[] = $address;
                    }
                }
            }
        }

        $addresses = array_unique($addresses);
        $addresses = array_slice($addresses, 0, 10);

        return response()->json($addresses ?: ['No addresses found']);
    }

    public function getStateCode($state)
    {
        $state = State::where('state', urldecode($state))->first();
        if ($state) {
            return response()->json(['state_code' => $state->state_code]);
        }
        return response()->json(['state_code' => ''], 404);
    }
}
