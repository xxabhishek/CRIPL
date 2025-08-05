@extends('layouts.structure')

@section('title', 'Add/Edit Delivery Addresses')

@section('content')
    <div class="container mt-4">
        <div class="card shadow">
            <div class="card-header text-dark">
                <h5 class="mb-0" id="form-title">
                    {{ $editMode ? 'Edit Delivery Addresses' : 'Add Delivery Addresses' }}
                </h5>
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

                <form
                    action="{{ $editMode ? route('client.addresses.update', ['client' => $client_id]) : route('client.addresses.store') }}"
                    method="POST" class="row g-3" id="delivery-address-form">
                    @csrf
                    @if ($editMode)
                        @method('PUT')
                    @endif
                    <!-- Select Client -->
                    <div class="col-12">
                        <label class="form-label" for="client_id">Select Client</label>
                        <span class="text-danger">*</span>
                        <select class="form-control @error('client_id') is-invalid @enderror" id="client_id"
                            name="client_id" required>
                            <option value="">Select a client</option>
                            @foreach ($clients as $client)
                                <option value="{{ $client->client_id }}"
                                    {{ old('client_id', $client_id ?? '') == $client->client_id ? 'selected' : '' }}>
                                    {{ $client->client_name }} ({{ $client->client_code }})
                                </option>
                            @endforeach
                        </select>
                        @error('client_id')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Delivery Addresses -->
                    <h6 class="mt-3">Delivery Addresses</h6>
                    <div class="col-12">
                        <label class="form-label">Delivery Addresses</label>
                        <span class="text-danger">*</span>
                        <div id="delivery-addresses-container">
                            @if ($editMode && !empty($delivery_addresses))
                                @foreach ($delivery_addresses as $index => $address)
                                    <div class="delivery-address-row mb-2" data-index="{{ $index }}">
                                        <div class="input-group">
                                            <input type="text"
                                                class="form-control delivery-address @error('delivery_addresses.' . $index) is-invalid @enderror"
                                                name="delivery_addresses[]" value="{{ $address }}"
                                                placeholder="Enter delivery address" required>
                                            <button type="button"
                                                class="btn btn-outline-danger remove-address-btn">Remove</button>
                                        </div>
                                        @error('delivery_addresses.' . $index)
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                @endforeach
                            @else
                                <div class="delivery-address-row mb-2" data-index="0">
                                    <div class="input-group">
                                        <input type="text"
                                            class="form-control delivery-address @error('delivery_addresses.0') is-invalid @enderror"
                                            name="delivery_addresses[]" placeholder="Enter delivery address" required>
                                        <button type="button"
                                            class="btn btn-outline-danger remove-address-btn">Remove</button>
                                    </div>
                                    @error('delivery_addresses.0')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            @endif
                        </div>
                        <button type="button" class="btn btn-outline-primary mt-2" id="add-address-btn">Add Another
                            Address</button>
                    </div>

                    <!-- Buttons -->
                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-success px-4">
                            {{ $editMode ? 'Update Addresses' : 'Save Addresses' }}
                        </button>
                        <a href="{{ route('client.addresses.index') }}" class="btn btn-danger px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('styles')
    <style>
        .ui-autocomplete {
            z-index: 1050;
            max-height: 200px;
            overflow-y: auto;
            overflow-x: hidden;
            border: 1px solid #ccc;
            background: #fff;
        }
    </style>
@endsection

@section('scripts')
    <script>
        // Ensure jQuery is loaded
        if (typeof jQuery === 'undefined') {
            console.error('jQuery is not loaded');
        } else {
            console.log('jQuery loaded successfully, version:', jQuery.fn.jquery);
        }

        jQuery(document).ready(function($) {
            let addressIndex = $('.delivery-address-row').length;

            // Add new address field
            $('#add-address-btn').on('click', function() {
                console.log('Add address button clicked');
                const newRow = `
                <div class="delivery-address-row mb-2" data-index="${addressIndex}">
                    <div class="input-group">
                        <input type="text" class="form-control delivery-address"
                            name="delivery_addresses[]" placeholder="Enter delivery address" required>
                        <button type="button" class="btn btn-outline-danger remove-address-btn">Remove</button>
                    </div>
                </div>`;
                $('#delivery-addresses-container').append(newRow);
                addressIndex++;
                console.log('New address field added, total fields:', $('.delivery-address-row').length);
            });

            // Remove address field
            $(document).on('click', '.remove-address-btn', function() {
                console.log('Remove address button clicked');
                if ($('.delivery-address-row').length > 1) {
                    $(this).closest('.delivery-address-row').remove();
                    console.log('Address field removed, remaining fields:', $('.delivery-address-row')
                        .length);
                } else {
                    console.log('Cannot remove the last address field');
                    alert('At least one address field is required.');
                }
            });

            // Prevent form submission if client_id is empty
            $('#delivery-address-form').on('submit', function(e) {
                const clientId = $('#client_id').val();
                if (!clientId) {
                    e.preventDefault();
                    $('#client_id').addClass('is-invalid');
                    $('#client_id').next('.invalid-feedback').text('Please select a client.');
                    console.log('Form submission prevented: client_id is empty');
                }
            });
        });
    </script>
@endsection
