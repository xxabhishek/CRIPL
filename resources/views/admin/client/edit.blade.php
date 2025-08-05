@extends('layouts.structure')

@section('content')
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header text-dark">
                <h5 class="mb-0">Edit Client</h5>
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

                <form action="{{ route('client.update', $client->client_id) }}" method="POST" enctype="multipart/form-data"
                    class="row g-3">
                    @csrf
                    @method('PUT')

                    <!-- Select Plant -->
                    <div class="col-12">
                        <label class="form-label">Select Plant</label>
                        <span class="text-danger">*</span>
                        <div>
                            @foreach ($plants as $plant)
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input @error('plant_id') is-invalid @enderror" type="checkbox"
                                        name="plant_id[]" value="{{ $plant->id }}" id="plant_{{ $plant->id }}"
                                        {{ $client->plants->contains($plant->id) || in_array($plant->id, old('plant_id', [])) ? 'checked' : '' }}>
                                    <label class="form-check-label"
                                        for="plant_{{ $plant->id }}">{{ $plant->name }}</label>
                                </div>
                            @endforeach
                        </div>
                        @include('admin.partials.form-errors', ['field' => 'plant_id'])
                    </div>

                    <!-- Client Details Section -->
                    <h6 class="mt-3">Client Details</h6>

                    <div class="col-md-4">
                        <label class="form-label" for="client_code">Client Code</label>
                        <span class="text-danger">*</span>
                        <input type="text" class="form-control @error('client_code') is-invalid @enderror"
                            id="client_code" name="client_code" value="{{ old('client_code', $client->client_code) }}"
                            readonly>
                        @include('admin.partials.form-errors', ['field' => 'client_code'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="client_name">Company Name</label>
                        <span class="text-danger">*</span>
                        <input type="text" class="form-control @error('client_name') is-invalid @enderror"
                            id="client_name" name="client_name" value="{{ old('client_name', $client->client_name) }}"
                            required>
                        @include('admin.partials.form-errors', ['field' => 'client_name'])
                    </div>



                    <div class="col-md-4">
                        <label class="form-label" for="address">Company Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" id="address" name="address">{{ old('address', $client->address) }}</textarea>
                        @include('admin.partials.form-errors', ['field' => 'address'])
                    </div>

                    <div class="col-md-7">
                        <label class="form-label" for="state">State</label>
                        <select class="form-control @error('state') is-invalid @enderror" id="state" name="state">
                            <option value="">Select State</option>
                            @foreach ($states as $state)
                                <option value="{{ $state->state }}"
                                    {{ old('state', $client->state) == $state->state ? 'selected' : '' }}>
                                    {{ $state->state }}</option>
                            @endforeach
                        </select>
                        @include('admin.partials.form-errors', ['field' => 'state'])
                    </div>

                    <div class="col-md-7">
                        <label class="form-label" for="state_code">State Code</label>
                        <input type="text" class="form-control @error('state_code') is-invalid @enderror" id="state_code"
                            name="state_code" value="{{ old('state_code', $client->state_code) }}" readonly>
                        @include('admin.partials.form-errors', ['field' => 'state_code'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="contact_person">Contact Person Name</label>
                        <input type="text" class="form-control @error('contact_person') is-invalid @enderror"
                            id="contact_person" name="contact_person"
                            value="{{ old('contact_person', $client->contact_person) }}">
                        @include('admin.partials.form-errors', ['field' => 'contact_person'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                            name="email" value="{{ old('email', $client->email) }}">
                        @include('admin.partials.form-errors', ['field' => 'email'])
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="mobile">Mobile</label>
                        <input type="text" class="form-control @error('mobile') is-invalid @enderror" id="mobile"
                            name="mobile" value="{{ old('mobile', $client->mobile) }}">
                        @include('admin.partials.form-errors', ['field' => 'mobile'])
                    </div>


                    {{-- Bank Details Section --}}
                    <h5>Bank Details</h5>
                    <div class="col-md-3">
                        <label class="form-label" for="acc_no">Account Number</label>
                        <input type="text" class="form-control @error('acc_no') is-invalid @enderror" id="acc_no"
                            name="acc_no" value="{{ old('acc_no', $client->acc_no) }}">
                        @include('admin.partials.form-errors', ['field' => 'acc_no'])
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="bank_name">Bank Name</label>
                        <input type="text" class="form-control @error('bank_name') is-invalid @enderror"
                            id="bank_name" name="bank_name" value="{{ old('bank_name', $client->bank_name) }}">
                        @include('admin.partials.form-errors', ['field' => 'bank_name'])
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="ifsc_code">IFSC Code</label>
                        <input type="text" class="form-control @error('ifsc_code') is-invalid @enderror"
                            id="ifsc_code" name="ifsc_code" value="{{ old('ifsc_code', $client->ifsc_code) }}">
                        @include('admin.partials.form-errors', ['field' => 'ifsc_code'])
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="acc_holder_name">Account Holder Name</label>
                        <input type="text" class="form-control @error('acc_holder_name') is-invalid @enderror"
                            id="acc_holder_name" name="acc_holder_name"
                            value="{{ old('acc_holder_name', $client->acc_holder_name) }}">
                        @include('admin.partials.form-errors', ['field' => 'acc_holder_name'])
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="upload_invoice">Upload Invoice</label>
                        <input type="file" class="form-control @error('upload_invoice') is-invalid @enderror"
                            id="upload_invoice" name="upload_invoice" accept=".pdf,.jpg,.jpeg,.png">
                        @include('admin.partials.form-errors', ['field' => 'upload_invoice'])
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="gst_no">GST Number</label>
                        <input type="text" class="form-control @error('gst_no') is-invalid @enderror" id="gst_no"
                            name="gst_no" value="{{ old('gst_no', $client->gst_no) }}">
                        @include('admin.partials.form-errors', ['field' => 'gst_no'])
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="pan_no">Pan Number</label>
                        <input type="text" class="form-control @error('pan_no') is-invalid @enderror" id="pan_no"
                            name="pan_no" value="{{ old('pan_no', $client->pan_no) }}">
                        @include('admin.partials.form-errors', ['field' => 'pan_no'])
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-success px-4">Update</button>
                        <a href="{{ route('client.index') }}" class="btn btn-danger px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('state').addEventListener('change', function() {
        const state = this.value;
        const stateCodeInput = document.getElementById('state_code');
        console.log('Selected state:', state); // Debug: Check the selected state

        if (state) {
            fetch('{{ route("get.state.code", "") }}/' + encodeURIComponent(state))
                .then(response => {
                    console.log('Response status:', response.status); // Debug: Check response status
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data); // Debug: Check response data
                    stateCodeInput.value = data.state_code || '';
                })
                .catch(error => {
                    console.error('Error fetching state code:', error);
                    stateCodeInput.value = '';
                });
        } else {
            stateCodeInput.value = '';
        }
    });
</script>
@endsection
