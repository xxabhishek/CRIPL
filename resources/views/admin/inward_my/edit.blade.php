@extends('layouts.structure')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header text-dark">
            <h5 class="mb-0">Edit Inward: {{ $inward->inward_code }}</h5>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('inward.update', $inward) }}" method="POST" class="row g-3" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="col-md-4">
                    <label class="form-label" for="inward_code">Inward Code</label>
                    <span class="text-danger">*</span>
                    <input type="text" class="form-control" id="inward_code" value="{{ $inward->inward_code }}" readonly>
                    <input type="hidden" name="inward_code" value="{{ $inward->inward_code }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="inward_date">Inward Date</label>
                    <span class="text-danger">*</span>
                    <input type="date" class="form-control @error('inward_date') is-invalid @enderror"
                           id="inward_date" name="inward_date" value="{{ old('inward_date', $inward->inward_date) }}" required>
                    @error('inward_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="client_id">Client</label>
                    <span class="text-danger">*</span>
                    <select class="form-control @error('client_id') is-invalid @enderror"
                            id="client_id" name="client_id" required>
                        <option value="">Select Client</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->client_id }}"
                                    {{ old('client_id', $inward->client_id) == $client->client_id ? 'selected' : '' }}>
                                {{ $client->client_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="manufacturer_id">Manufacturer</label>
                    <span class="text-danger">*</span>
                    <select class="form-control @error('manufacturer_id') is-invalid @enderror"
                            id="manufacturer_id" name="manufacturer_id" required>
                        <option value="">Select Manufacturer</option>
                        @foreach ($manufacturers as $manufacturer)
                            <option value="{{ $manufacturer->manufacturer_id }}"
                                    {{ old('manufacturer_id', $inward->manufacturer_id) == $manufacturer->manufacturer_id ? 'selected' : '' }}>
                                {{ $manufacturer->manufacturer_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('manufacturer_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="coil_id">Coil</label>
                    <span class="text-danger">*</span>
                    <select class="form-control @error('coil_id') is-invalid @enderror"
                            id="coil_id" name="coil_id" required>
                        <option value="">Select Coil</option>
                        @foreach ($coils as $coil)
                            <option value="{{ $coil->coil_id }}"
                                    {{ old('coil_id', $inward->coil_id) == $coil->coil_id ? 'selected' : '' }}
                                    data-net-weight="{{ $coil->net_weight }}"
                                    data-width="{{ $coil->width }}"
                                    data-thickness="{{ $coil->thickness }}"
                                    data-gross-weight="{{ $coil->gross_weight }}"
                                    data-balance-coil="{{ $coil->balance_coil }}">
                                {{ $coil->coil_no }} (Wt: {{ $coil->net_weight }}, W: {{ $coil->width }}, T: {{ $coil->thickness }}, GW: {{ $coil->gross_weight }}, Bal: {{ $coil->balance_coil }})
                            </option>
                        @endforeach
                    </select>
                    @error('coil_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="invoice_no">Invoice No</label>
                    <input type="text" class="form-control @error('invoice_no') is-invalid @enderror"
                           id="invoice_no" name="invoice_no" value="{{ old('invoice_no', $inward->invoice_no) }}">
                    @error('invoice_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="invoice_date">Invoice Date</label>
                    <input type="date" class="form-control @error('invoice_date') is-invalid @enderror"
                           id="invoice_date" name="invoice_date" value="{{ old('invoice_date', $inward->invoice_date) }}">
                    @error('invoice_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="grn_no">GRN No</label>
                    <input type="text" class="form-control @error('grn_no') is-invalid @enderror"
                           id="grn_no" name="grn_no" value="{{ old('grn_no', $inward->grn_no) }}">
                    @error('grn_no')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="upload_invoice">Upload Invoice</label>
                    <input type="file" class="form-control @error('upload_invoice') is-invalid @enderror"
                           id="upload_invoice" name="upload_invoice" accept=".pdf,.jpg,.png">
                    @if ($inward->upload_invoice)
                        <small class="form-text text-muted">Current: <a href="{{ Storage::url($inward->upload_invoice) }}" target="_blank">View Invoice</a></small>
                    @endif
                    @error('upload_invoice')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="basic_rate_per_ton">Basic Rate/Ton</label>
                    <input type="number" step="0.01" class="form-control @error('basic_rate_per_ton') is-invalid @enderror"
                           id="basic_rate_per_ton" name="basic_rate_per_ton" value="{{ old('basic_rate_per_ton', $inward->basic_rate_per_ton) }}">
                    @error('basic_rate_per_ton')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label" for="vehicle_registration_number">Vehicle Registration Number</label>
                    <input type="text" class="form-control @error('vehicle_registration_number') is-invalid @enderror"
                           id="vehicle_registration_number" name="vehicle_registration_number" value="{{ old('vehicle_registration_number', $inward->vehicle_registration_number) }}">
                    @error('vehicle_registration_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="{{ route('inward.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection