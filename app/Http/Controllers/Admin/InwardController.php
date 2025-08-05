<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Coil;
use App\Models\Grade;
use App\Models\Inward;
use App\Models\Manufacturer;
use App\Models\MaterialType;
use App\Models\Plan;
use App\Models\Plant;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Reader\Xls\Style\Border;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Reader\Xml\Style\Fill;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InwardController extends Controller
{

    public function __construct(

    ) {
        $this->middleware('auth');
        $this->middleware('permission:show-inward', ['only' => ['index']]);
        $this->middleware('permission:add-inward', ['only' => ['create', 'store']]);
        $this->middleware('permission:edit-inward', ['only' => ['edit', 'update']]);
        $this->middleware('permission:delete-inward', ['only' => ['delete']]);

    }



    //    public function index()
// {
//     $plans = Plan::with(['client', 'coil', 'grade'])->get();
//     $coils = Coil::all();
//     $inwards = Inward::with([
//         'client:client_id,client_name',
//         'manufacturer:manufacturer_id,manufacturer_name',
//         'coils' => function ($query) {
//             $query->select('coil_id', 'inward_id', 'coil_no', 'net_weight', 'crr_no');
//         },
//         'plans' => function ($query) {
//             $query->select('inward_id', 'status');
//         },
//     ])->latest()->paginate(10);
//     return view('admin.inward.index', compact('plans', 'inwards', 'coils'));
// }

    public function index()
    {
        $plans = Plan::with(['client', 'coil', 'grade'])->get();
        $coils = Coil::all();
        $inwards = Inward::with([
            'client:client_id,client_name',
            'manufacturer:manufacturer_id,manufacturer_name',
            'coils' => function ($query) {
                $query->select('coil_id', 'inward_id', 'coil_no', 'net_weight', 'crr_no');
            },
            'plans' => function ($query) {
                $query->select('id', 'inward_id', 'status');
            },
        ])->latest()->paginate(perPage: 30);
        return view('admin.inward.index', compact('plans', 'inwards', 'coils'));
    }

    public function create()
    {
        $plants = Plant::all();
        $clients = Client::all();
        // $grades = Grade::all();
        $manufacturers = Manufacturer::all();
        $count = Inward::count();

        if ($count > 0) {
            // Handle case when records exist
            $nextInwardCode = 'INW' . str_pad($count + 1, 6, '0', STR_PAD_LEFT);
            $grn_no = 'GRN' . str_pad($count + 1, 5, '0', STR_PAD_LEFT);
        } else {
            // Handle case when no records are found
            $nextInwardCode = 'INW00001';
            $grn_no = 'GRN00001';
        }
        $nextCrrNo = $this->generateNextCrrNo();
        // dd($nextCrrNo);
        $materialTypes = MaterialType::all();

        return view('admin.inward.create', compact('plants', 'clients', 'manufacturers', 'nextInwardCode', 'grn_no', 'nextCrrNo', 'materialTypes'));
    }


    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Log request data for debugging
            Log::info('Inward Store Request Data:', $request->all());

            // Validation
            $request->validate([
                'plant_id' => 'required|integer|exists:plants,id',
                'inward_code' => 'required|string|max:50|unique:inwards,inward_code',
                'inward_date' => 'required|date',
                'grn_no' => 'required|string|max:50|unique:inwards,grn_no',
                'vehicle_registration_number' => 'required|string|max:20',
                'challan_no' => 'required|string|max:50',
                'challan_date' => 'required|date',
                'client_id' => 'required|integer|exists:clients,client_id',
                'manufacturer_id' => 'required|integer|exists:manufacturers,manufacturer_id',
                'invoice_no' => 'nullable|string|max:50',
                'invoice_date' => 'required|date',
                'upload_invoice' => 'required|file|mimes:pdf,jpg,png|max:2048',
                'hsn_code' => 'required|string|max:50',
                'coils' => 'required|array|min:1',
                'coils.*.crr_no' => 'required|string|max:50',
                'coils.*.coil_no' => 'required|string|max:50',
                'coils.*.grade_id' => 'nullable|integer|exists:grades,id',
                'coils.*.grade_name' => 'nullable|string|max:255',
                'coils.*.thickness' => 'required|numeric|min:0',
                'coils.*.width' => 'required|numeric|min:0',
                'coils.*.net_weight' => 'required|numeric|min:0',
                'coils.*.gross_weight' => 'required|numeric|min:0',
                'coils.*.used_coil' => 'required|numeric|min:0',
                'coils.*.balance_coil' => 'required|numeric|min:0',
                'coils.*.scrap_wt' => 'required|numeric|min:0',
                'coils.*.material_type_id' => 'required|integer|exists:material_types,id',
                'coils.*.basic_rate_per_ton' => 'required|numeric|min:0',
                'coils.*.location' => 'nullable|string|max:255',
                'coils.*.remark' => 'nullable|string|max:255',
            ], [
                'coils.*.grade_id.exists' => 'The selected grade is invalid.',
                'coils.*.grade_name.string' => 'The grade name must be a valid string.',
                'upload_invoice.required' => 'The invoice file is required.',
                'upload_invoice.mimes' => 'The invoice file must be a PDF, JPG, or PNG.',
                'upload_invoice.max' => 'The invoice file must not exceed 2MB.',
            ]);

            // Custom validation: Ensure either grade_id or grade_name is provided
            foreach ($request->coils as $index => $coil) {
                if (empty($coil['grade_id']) && empty($coil['grade_name'])) {
                    return redirect()->back()->withErrors([
                        "coils.$index.grade_id" => 'Either a grade must be selected or a grade name must be provided.',
                    ])->withInput();
                }
            }

            // Custom validation: Check for duplicate coil_no and crr_no
            foreach ($request->coils as $index => $coil) {
                if (Coil::where('coil_no', strtoupper($coil['coil_no']))->exists()) {
                    return redirect()->back()->withErrors([
                        "coils.$index.coil_no" => 'The coil number already exists.',
                    ])->withInput();
                }
                if (Coil::where('crr_no', strtoupper($coil['crr_no']))->exists()) {
                    return redirect()->back()->withErrors([
                        "coils.$index.crr_no" => 'The CRR number already exists.',
                    ])->withInput();
                }
            }

            // Save Inward
            $inward = new Inward();
            $inward->plant_id = $request->plant_id;
            $inward->inward_code = $request->inward_code;
            $inward->inward_date = $request->inward_date;
            $inward->grn_no = $request->grn_no;
            $inward->vehicle_registration_number = $request->vehicle_registration_number;
            $inward->challan_no = $request->challan_no;
            $inward->challan_date = $request->challan_date;
            $inward->client_id = $request->client_id;
            $inward->manufacturer_id = $request->manufacturer_id;
            $inward->invoice_no = $request->invoice_no;
            $inward->invoice_date = $request->invoice_date;
            $inward->hsn_code = $request->hsn_code;

            // Handle file upload
            if ($request->hasFile('upload_invoice')) {
                $file = $request->file('upload_invoice');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('invoices', $fileName, 'public');
                $inward->upload_invoice = $filePath;
            }

            $inward->save();
            Log::info('Inward saved with ID: ' . $inward->inward_id);

            // Save Coils
            foreach ($request->coils as $coil) {
                $gradeId = $coil['grade_id'];

                // Create new grade if grade_id is empty and grade_name is provided
                if (empty($gradeId) && !empty($coil['grade_name'])) {
                    $grade = Grade::firstOrCreate(
                        ['grade_name' => trim($coil['grade_name'])],
                        ['grade_name' => trim($coil['grade_name'])]
                    );
                    $gradeId = $grade->id;
                    Log::info("Created new grade: {$coil['grade_name']} with ID: {$gradeId}");
                }

                $newCoil = new Coil();
                $newCoil->inward_id = $inward->inward_id;
                $newCoil->crr_no = $coil['crr_no'];
                $newCoil->coil_no = $coil['coil_no'];
                $newCoil->grade_id = $gradeId;
                $newCoil->thickness = $coil['thickness'];
                $newCoil->width = $coil['width'];
                $newCoil->balance_width = $coil['width']; // Set balance_width to width
                $newCoil->net_weight = $coil['net_weight'];
                $newCoil->gross_weight = $coil['gross_weight'];
                $newCoil->used_coil = $coil['used_coil'];
                $newCoil->balance_coil = $coil['balance_coil'];
                $newCoil->scrap_wt = $coil['scrap_wt'];
                $newCoil->material_type_id = $coil['material_type_id'];
                $newCoil->basic_rate_per_ton = $coil['basic_rate_per_ton'];
                $newCoil->location = $coil['location'] ?? null;
                $newCoil->remark = $coil['remark'] ?? null;
                $newCoil->save();
                Log::info('Coil saved for inward_id: ' . $inward->inward_id);
            }

            DB::commit();
            return redirect()->route('inward.index')->with('success', 'Inward and Coil data saved successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation Error: ' . json_encode($e->errors()), [
                'request' => $request->all(),
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Inward Store Error: ' . $e->getMessage(), [
                'request' => $request->all(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to save data: ' . $e->getMessage())->withInput();
        }
    }

    public function checkCoilNo(Request $request)
    {
        $exists = Coil::where('coil_no', strtoupper($request->coil_no))->exists();
        return response()->json(['exists' => $exists]);
    }

    public function checkCrrNo(Request $request)
    {
        $exists = Coil::where('crr_no', strtoupper($request->crr_no))->exists();
        return response()->json(['exists' => $exists]);
    }

    private function generateNextCrrNo()
    {
        $lastCoil = Coil::orderBy('coil_id', 'desc')->first();
        // dd($lastCoil);
        if (!$lastCoil || !preg_match('/CRR([A-Z]{2})(\d{5})/', $lastCoil->crr_no, $matches)) {
            return 'CRRAA00001';
        }

        $letterCode = $matches[1];
        $number = (int) $matches[2];

        $number++;
        if ($number > 99999) {
            $number = 1;
            $letterCode = $this->incrementLetterCode($letterCode);
        }

        return 'CRR' . $letterCode . str_pad($number, 5, '0', STR_PAD_LEFT);
    }

    private function incrementLetterCode($code)
    {
        $first = $code[0];
        $second = $code[1];
        if ($second === 'Z') {
            if ($first === 'Z') {
                return 'AA';
            }
            $first = chr(ord($first) + 1);
            $second = 'A';
        } else {
            $second = chr(ord($second) + 1);
        }
        return $first . $second;
    }

    public function getGradesSearch(Request $request)
    {
        $query = $request->get('query');
        $grades = Grade::where('grade_name', 'LIKE', "{$query}%")->get();
        // dd($grades);
        return response()->json($grades);
    }

    public function getplantclients(Request $request, $plantId)
    {
        // dd('ok',$request);

        // dd($plantId);
        $clients = Client::query();

        if ($plantId) {
            $clients->join('client_plant', 'client_plant.client_id', '=', 'clients.client_id')
                ->where('client_plant.plant_id', $plantId)
                ->select('clients.client_id', 'clients.client_name');
        }
        $clients = $clients->get();

        // return response()->json($clients, 200);
        return response()->json([
            'status' => 'success',
            'clients' => $clients,
        ]);

    }

    public function show($id)
    {
        $inward = Inward::with(['plant', 'client', 'manufacturer', 'coils.grade', 'coils.materialType'])->findOrFail($id);
        return view('admin.inward.show', compact('inward'));
    }

    public function edit($id)
    {
        $inward = Inward::with(['coils'])->findOrFail($id);
        $plants = Plant::all();
        $clients = Client::all();
        $manufacturers = Manufacturer::all();
        $materialTypes = MaterialType::all();
        $grades = Grade::all();

        return view('admin.inward.edit', compact('inward', 'plants', 'clients', 'manufacturers', 'materialTypes', 'grades'));
    }

    public function update(Request $request, $id)
    {
        // dd($request);
        DB::beginTransaction();

        try {
            // Validation
            $request->validate([
                'plant_id' => 'required|integer|exists:plants,id',
                'inward_code' => 'required|string|max:50|unique:inwards,inward_code,' . $id . ',inward_id',
                'inward_date' => 'required|date',
                'grn_no' => 'required|string|max:50|unique:inwards,grn_no,' . $id . ',inward_id',
                'vehicle_registration_number' => 'required|string|max:20',
                'challan_no' => 'required|string|max:50',
                'challan_date' => 'required|date',
                'client_id' => 'required|integer|exists:clients,client_id',
                'manufacturer_id' => 'required|integer|exists:manufacturers,manufacturer_id',
                'invoice_no' => 'required|string|max:50',
                'invoice_date' => 'required|date',
                'hsn_code' => 'required|string|max:50',
                'coils' => 'required|array|min:1',
                'coils.*.crr_no' => 'required|string|max:50|unique:coils,crr_no,' . $id . ',inward_id',
                'coils.*.coil_no' => 'required|string|max:50|unique:coils,coil_no,' . $id . ',inward_id',
                'coils.*.grade_id' => 'nullable|integer|exists:grades,id',
                'coils.*.grade_name' => 'nullable|string|max:255',
                'coils.*.thickness' => 'required|numeric|min:0',
                'coils.*.width' => 'required|numeric|min:0',
                'coils.*.net_weight' => 'required|numeric|min:0',
                'coils.*.gross_weight' => 'nullable|numeric|min:0',
                'coils.*.used_coil' => 'nullable|numeric|min:0',
                'coils.*.balance_coil' => 'nullable|numeric|min:0',
                'coils.*.scrap_wt' => 'nullable|numeric|min:0',
                'coils.*.material_type_id' => 'required|integer|exists:material_types,id',
                'coils.*.basic_rate_per_ton' => 'required|numeric|min:0',
                'coils.*.location' => 'nullable|string|max:255',
                'coils.*.remark' => 'nullable|string|max:255',
                'coils.*.density' => 'nullable|numeric|min:0',
            ], [
                'coils.*.grade_id.exists' => 'The selected grade is invalid.',
                'coils.*.grade_name.string' => 'The grade name must be a valid string.',
                'coils.*.used_coil.numeric' => 'The used coil weight must be a valid number.',
                'coils.*.material_type_id.exists' => 'The selected material type is invalid.',
                'coils.*.basic_rate_per_ton.numeric' => 'The basic rate per ton must be a valid number.',
                'coils.*.crr_no.unique' => 'The CRR number already exists.',
                'coils.*.coil_no.unique' => 'The coil number already exists.',
            ]);

            // Custom validation: Ensure either grade_id or grade_name is provided
            foreach ($request->coils as $index => $coil) {
                if (empty($coil['grade_id']) && empty($coil['grade_name'])) {
                    return redirect()->back()->withErrors([
                        "coils.$index.grade_id" => 'Either a grade must be selected or a grade name must be provided.',
                    ])->withInput();
                }
            }

            // Update Inward
            $inward = Inward::findOrFail($id);
            $inward->plant_id = $request->plant_id;
            $inward->inward_code = $request->inward_code;
            $inward->inward_date = $request->inward_date;
            $inward->grn_no = $request->grn_no;
            $inward->vehicle_registration_number = $request->vehicle_registration_number;
            $inward->challan_no = $request->challan_no;
            $inward->challan_date = $request->challan_date;
            $inward->client_id = $request->client_id;
            $inward->manufacturer_id = $request->manufacturer_id;
            $inward->invoice_no = $request->invoice_no;
            $inward->invoice_date = $request->invoice_date;
            $inward->hsn_code = $request->hsn_code;
            $inward->save();

            // Delete existing coils
            $inward->coils()->delete();

            // Save Coils
            foreach ($request->coils as $coil) {
                $gradeId = $coil['grade_id'];

                // If grade_id is not provided but grade_name is, create a new grade
                if (empty($gradeId) && !empty($coil['grade_name'])) {
                    $grade = Grade::firstOrCreate(
                        ['grade_name' => trim($coil['grade_name'])],
                        ['grade_name' => trim($coil['grade_name'])]
                    );
                    $gradeId = $grade->id;
                    Log::info("Created new grade: {$coil['grade_name']} with ID: {$gradeId}");
                }

                $newCoil = new Coil();
                $newCoil->inward_id = $inward->inward_id;
                $newCoil->crr_no = $coil['crr_no'];
                $newCoil->coil_no = $coil['coil_no'];
                $newCoil->grade_id = $gradeId;
                $newCoil->thickness = $coil['thickness'];
                $newCoil->width = $coil['width'];
                $newCoil->balance_width = $coil['width']; // Set balance_width equal to width
                $newCoil->net_weight = $coil['net_weight'];
                $newCoil->gross_weight = $coil['gross_weight'] ?? null;
                $newCoil->used_coil = $coil['used_coil'] ?? null;
                $newCoil->balance_coil = $coil['balance_coil'] ?? null;
                $newCoil->scrap_wt = $coil['scrap_wt'] ?? null;
                $newCoil->material_type_id = $coil['material_type_id'];
                $newCoil->basic_rate_per_ton = $coil['basic_rate_per_ton'];
                $newCoil->location = $coil['location'] ?? null;
                $newCoil->remark = $coil['remark'] ?? null;
                $newCoil->density = $coil['density'] ?? null;
                $newCoil->save();
            }

            DB::commit();

            return redirect()->route('inward.index')->with('success', 'Inward and Coil data updated successfully.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            Log::error('Validation Error: ' . json_encode($e->errors()));
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Inward Update Error: ' . $e->getMessage(), [
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to update data: ' . $e->getMessage())->withInput();
        }
    }

    public function getHighestCrrNo()
    {
        $highestCrrNo = Coil::max('crr_no') ?? 'CRRAA00000';
        return response()->json(['highest_crr_no' => $highestCrrNo]);
    }

    // public function destroy($id)
    // {

    //     $inward = Inward::find($id);
    //     if (
    //         $inward->
    //             delete()
    //     ) {
    //         return redirect()->
    //             route('inward.index')->with('success', 'deleted!');

    //     } else {
    //         return redirect()->
    //             route('inward.index')->with('error', 'failed');
    //     }
    // }

    public function destroy($inward_id)
    {
        $inward = Inward::findOrFail($inward_id);

        // Verify all plans are in 'Pending' status
        if ($inward->plans->isNotEmpty() && $inward->plans->pluck('status')->every(fn($status) => strtolower(trim($status ?? '')) === 'pending')) {
            // Delete related plans
            $inward->plans()->delete();
            // Delete the inward
            $inward->delete();

            return redirect()->route('inward.index')->with('success', 'Inward and its related plans deleted successfully.');
        }

        return redirect()->route('inward.index')->with('error', 'Cannot delete inward: Not all plans are in Pending status.');
    }


    public function download($id)
    {
        try {
            $inward = Inward::findOrFail($id);

            if (!$inward->upload_invoice) {
                return redirect()->back()->with('error', 'No invoice file found for this inward.');
            }

            $filePath = $inward->upload_invoice;
            if (!Storage::disk('public')->exists($filePath)) {
                return redirect()->back()->with('error', 'Invoice file does not exist on the server.');
            }

            $fileExtension = pathinfo($filePath, PATHINFO_EXTENSION);
            $fileName = 'invoice_' . $inward->inward_code . '.' . $fileExtension;

            return Storage::disk('public')->download($filePath, $fileName);
        } catch (\Exception $e) {
            Log::error('Inward Download Error: ' . $e->getMessage(), [
                'inward_id' => $id,
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->back()->with('error', 'Failed to download invoice: ' . $e->getMessage());
        }
    }


    public function downloadInwardExcel($inwardId)
    {
        try {
            // Fetch inward with related data
            $inward = Inward::with(['plant', 'client', 'manufacturer', 'coils.grade', 'coils.materialType'])->findOrFail($inwardId);

            // Company Information
            // $company = [
            //     'name' => config('company.name', 'CLASSIC ROOF INDIA PVT. LTD.'),
            //     'gst_no' => config('company.gst_no', '27AAECC9343H1ZI'),
            //     'state' => config('company.state', 'MAHARASHTRA'),
            //     'cin_no' => config('company.cin_no', 'U74900PN2011PTC140246'),
            //     'pan_no' => config('company.pan_no', 'AAECC9343H'),
            //     'mobile_no' => config('company.mobile_no', '9689946581'),
            //     'email' => config('company.email', 'acc.cripl@gmail.com'),
            // ];

            // Initialize Spreadsheet
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            // $spreadsheet->getProperties()->setCreator($company['name'])->setTitle('Inward Details');

            // // Heading
            // $sheet->setCellValue('A1', $company['name']);
            $sheet->mergeCells('A1:K1');
            $sheet->getStyle('A1')->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFF0000']],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER, 'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getRowDimension(1)->setRowHeight(20);

            $sheet->setCellValue('A2', 'Inward Details - Inward Code: ' . ($inward->inward_code ?? 'N/A'));
            $sheet->mergeCells('A2:K2');
            $sheet->getStyle('A2')->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            ]);
            $sheet->getRowDimension(2)->setRowHeight(20);

            // Company Info
            // $sheet->setCellValue('A4', 'GST NO:')->setCellValue('B4', $company['gst_no']);
            // $sheet->setCellValue('A5', 'STATE:')->setCellValue('B5', $company['state']);
            // $sheet->setCellValue('A6', 'CIN NO:')->setCellValue('B6', $company['cin_no']);
            // $sheet->setCellValue('A7', 'PAN NO:')->setCellValue('B7', $company['pan_no']);
            // $sheet->setCellValue('A8', 'MOBILE NO:')->setCellValue('B8', $company['mobile_no']);
            // $sheet->setCellValue('A9', 'EMAIL ID:')->setCellValue('B9', $company['email']);
            // $sheet->getStyle('A4:A9')->applyFromArray(['font' => ['bold' => true]]);
            // $sheet->getStyle('B4:B9')->applyFromArray(['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT]]);

            // Inward & Vehicle Details
            $sheet->setCellValue('A11', 'Inward & Vehicle Details');
            $sheet->mergeCells('A11:C11');
            $sheet->getStyle('A11')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->getRowDimension(11)->setRowHeight(20);

            $sheet->setCellValue('A12', 'Plant:')->setCellValue('B12', $inward->plant->name ?? 'N/A');
            $sheet->setCellValue('A13', 'Inward Code:')->setCellValue('B13', $inward->inward_code ?? 'N/A');
            $sheet->setCellValue('A14', 'Inward Date:')->setCellValue('B14', $inward->inward_date ?? 'N/A');
            $sheet->setCellValue('A15', 'GRN No.:')->setCellValue('B15', $inward->grn_no ?? 'N/A');
            $sheet->setCellValue('A16', 'Vehicle Registration Number:')->setCellValue('B16', $inward->vehicle_registration_number ?? 'N/A');
            $sheet->setCellValue('A17', '57 F4 Challan No:')->setCellValue('B17', $inward->challan_no ?? 'N/A');
            $sheet->setCellValue('A18', 'Challan Date:')->setCellValue('B18', $inward->challan_date ?? 'N/A');
            $sheet->getStyle('A12:A18')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->getStyle('B12:B18')->applyFromArray(['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT]]);

            // Client Details (Next to Inward & Vehicle Details)
            $sheet->setCellValue('E11', 'Client Details');
            $sheet->mergeCells('E11:G11');
            $sheet->getStyle('E11')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->getRowDimension(11)->setRowHeight(20);

            $sheet->setCellValue('E12', 'Client Name:')->setCellValue('F12', $inward->client->client_name ?? 'N/A');
            $sheet->setCellValue('E13', 'Manufacturer:')->setCellValue('F13', $inward->manufacturer->manufacturer_name ?? 'N/A');
            $sheet->setCellValue('E14', 'Client Invoice Number:')->setCellValue('F14', $inward->invoice_no ?? 'N/A');
            $sheet->setCellValue('E15', 'Invoice Date:')->setCellValue('F15', $inward->invoice_date ?? 'N/A');
            $sheet->setCellValue('E16', 'HSN Code:')->setCellValue('F16', $inward->hsn_code ?? 'N/A');
            $sheet->setCellValue('E17', 'Uploaded Invoice:')->setCellValue('F17', $inward->upload_invoice ? 'Available' : 'N/A');
            $sheet->getStyle('E12:E17')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->getStyle('F12:F17')->applyFromArray(['alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT]]);

            // Coil Details Table
            $sheet->setCellValue('A20', 'Coil Details');
            $sheet->mergeCells('A20:L20');
            $sheet->getStyle('A20')->applyFromArray(['font' => ['bold' => true]]);
            $sheet->getRowDimension(20)->setRowHeight(20);

            // Table Headers
            $headers = [
                'Coil No.',
                'CRR No.',
                'Customer Coil No./Batch No.',
                'Grade',
                'Thickness (mm)',
                'Width (mm)',
                'Net Weight (Ton)',
                'Gross Weight (Ton)',
                'Material Type',
                'Basic Rate Per Ton',
                'Location',
                'Remark'
            ];
            $sheet->fromArray($headers, null, 'A22');
            $sheet->getStyle('A22:L22')->applyFromArray([
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFCCCCCC']],
            ]);

            // Coil Data
            $data = [];
            foreach ($inward->coils as $index => $coil) {
                $data[] = [
                    $index + 1,
                    $coil->crr_no ?? 'N/A',
                    $coil->coil_no ?? 'N/A',
                    $coil->grade->grade_name ?? 'N/A',
                    $coil->thickness ?? 'N/A',
                    $coil->width ?? 'N/A',
                    number_format($coil->net_weight ?? 0, 3),
                    number_format($coil->gross_weight ?? 0, 3),
                    $coil->materialType->material_name ?? 'N/A',
                    number_format($coil->basic_rate_per_ton ?? 0, 2),
                    $coil->location ?? 'N/A',
                    $coil->remark ?? 'N/A',
                ];
            }

            // Populate coil data
            $sheet->fromArray($data, null, 'A23');
            $rowCount = count($data) + 22;

            // Styling for data rows
            $sheet->getStyle("A23:L$rowCount")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT],
            ]);

            // Adjust column widths
            foreach (range('A', 'L') as $column) {
                $sheet->getColumnDimension($column)->setAutoSize(true);
            }

            // Log success
            Log::info('Inward Excel Export', ['inward_id' => $inwardId]);

            // Export
            $fileName = 'Inward_Details_' . ($inward->inward_code ?? 'ID' . $inwardId) . '.xlsx';
            return new StreamedResponse(function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
            }, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
                'Cache-Control' => 'max-age=0',
                'Pragma' => 'public',
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating Inward Excel: ' . $e->getMessage(), [
                'inward_id' => $inwardId,
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json(['error' => 'Failed to generate Inward Excel: ' . $e->getMessage()], 500);
        }
    }
}