@extends('layouts.structure')


@section('content')
    <div class="container">


        <div class="card">
            @if (session('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger" role="alert">
                    {{ session('error') }}
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <h5 class="mt-2">Create Inward</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('inward.store') }}" method="POST" class="row g-3">
                        @csrf

                        <!-- Card 1: Select Plant to Challan Number -->
                        <div class="mb-4">
                            <div class="card-header">
                                <h5>Plant & Vehicle Details</h5>
                            </div>
                            <div class="card-body row">
                                <div class="col-md-4">
                                    <label class="form-label required" for="plant_id">Select Plant</label><span
                                        class="text-danger">*</span>
                                    <select class="form-control @error('plant_id') is-invalid @enderror"
                                        onchange="handleChange(this)" name="plant_id_select" required>
                                        <option value="">Select Plant</option>
                                        @foreach ($plants as $plant)
                                            <option value="{{ url()->current() . '?plant_id=' . $plant->id }}"
                                                {{ request('plant_id') == $plant->id ? 'selected' : '' }}>
                                                {{ $plant->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" id="plant_id" name="plant_id" value="{{ old('plant_id') }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required" for="grn_no">GRN No.</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control @error('grn_no') is-invalid @enderror"
                                        id="grn_no" name="grn_no" value="{{ $grn_no }}" readonly required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label required" for="vehicle_no">Vehicle Registration
                                        Number</label><span class="text-danger">*</span>
                                    <input type="text" class="form-control @error('vehicle_no') is-invalid @enderror"
                                        id="vehicle_no" name="vehicle_no" value="{{ old('vehicle_no') }}" required>
                                </div>

                                <div class="col-md-4 mt-3">
                                    <label class="form-label required" for="basic_rate_per_ton">Basic Rate Per
                                        TON</label><span class="text-danger">*</span>
                                    <input type="text"
                                        class="form-control @error('basic_rate_per_ton') is-invalid @enderror"
                                        id="basic_rate_per_ton" name="basic_rate_per_ton"
                                        value="{{ old('basic_rate_per_ton') }}" required>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <label class="form-label required" for="challan_no">57 F4 Challan No</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control @error('challan_no') is-invalid @enderror"
                                        id="challan_no" name="challan_no" value="{{ old('challan_no') }}" required
                                        maxlength="14" pattern="[A-Za-z0-9\s\-\/]{1,14}"
                                        title="Please enter up to 14 alphanumeric characters, spaces, hyphens, or slashes">

                                </div>
                                <div class="col-md-4 mt-3">
                                    <label class="form-label required" for="challan_date">Challan Date</label><span
                                        class="text-danger">*</span>
                                    <input type="date" class="form-control @error('challan_date') is-invalid @enderror"
                                        id="challan_date" name="challan_date" value="{{ old('challan_date') }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Client Details -->
                        <div class="mb-4">
                            <div class="card-header">
                                <h5>Client Details</h5>
                            </div>
                            <div class="card-body row">
                                <div class="col-md-4">
                                    <label class="form-label required" for="client_id">Select Client Name</label><span
                                        class="text-danger">*</span>
                                    <select class="form-control @error('client_id') is-invalid @enderror" id="client_id"
                                        name="client_id" required>
                                        <option value="">--Select client--</option>
                                        @foreach ($clients as $br)
                                            <option value="{{ $br->id }}"
                                                {{ old('client_id') == $br->id ? 'selected' : '' }}>{{ $br->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label required" for="manufacturer_id">Select
                                        Manufacturer</label><span class="text-danger">*</span>
                                    <select class="form-control @error('manufacturer_id') is-invalid @enderror"
                                        id="manufacturer_id" name="manufacturer_id" required>
                                        <option value="">--Select Manufacturer--</option>
                                        @foreach ($manufacturers as $br)
                                            <option value="{{ $br->id }}"
                                                {{ old('manufacturer_id') == $br->id ? 'selected' : '' }}>
                                                {{ $br->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label for="invoice_no" class="form-label">Client Invoice Number</label>
                                    <input type="text" class="form-control @error('invoice_no') is-invalid @enderror"
                                        id="invoice_no" name="invoice_no" value="{{ old('invoice_no') }}">
                                </div>
                                <div class="col-md-4 mt-3">
                                    <label class="form-label required" for="invoice_date">Invoice Date</label><span
                                        class="text-danger">*</span>
                                    <input type="date" class="form-control @error('invoice_date') is-invalid @enderror"
                                        id="invoice_date" name="invoice_date" value="{{ old('invoice_date') }}"
                                        required>
                                </div>

                                <div class="col-md-4 mt-3">
                                    <label class="form-label required" for="upload_invoice">Upload Invoice</label><span
                                        class="text-danger">*</span>
                                    <input type="file"
                                        class="form-control @error('upload_invoice') is-invalid @enderror"
                                        id="upload_invoice" name="upload_invoice" required>
                                </div>
                                <div class="col-md-4 mt-3">
                                    <label class="form-label required" for="hsn_code">HSN Code</label><span
                                        class="text-danger">*</span>
                                    <input type="text" class="form-control @error('hsn_code') is-invalid @enderror"
                                        id="hsn_code" name="hsn_code" value="{{ old('hsn_code') }}" required>
                                </div>
                            </div>
                        </div>

                        {{-- Coil Details Information --}}
                        <div id="coilDetailsContainer">
                            <!-- Coil Details Section -->
                            <div class="row coil-details-row">




                                <!-- Left Column -->
                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-body">
                                            <div class="card-header mb-2">
                                                <h5 class="card-title">Coil Details 1</h5>
                                            </div>
                                            <!-- CRR No. Field -->
                                            <div class="row">
                                                <div class="col-lg-4 mb-3">
                                                    <label class="form-label required" for="crr_no_1">CRR No.</label>
                                                    <span class="text-danger">*</span>
                                                    <input type="text" class="form-control" id="crr_no_1"
                                                        name="crr_no[1][]" required value="{{ $crrno }}"
                                                        data-index="1" readonly>
                                                    @include('admin.partials.form-errors', [
                                                        'field' => 'crr_no[1][]',
                                                    ])
                                                    <div id="CRR_no_error_1" class="text-danger"></div>
                                                </div>


                                                <div class="col-lg-4 mb-3">
                                                    <!-- Grade Field -->
                                                    <div class="mb-3">
                                                        <label class="form-label required"
                                                            for="grade_id_1">Grade</label><span
                                                            class="text-danger">*</span>
                                                        <input type="text" class="form-control" id="grade_id_1"
                                                            name="grade_id[1][]" data-index="1" required
                                                            value="{{ old('grade_id[1][]') }}">
                                                        <div id="grade_error_1" class="text-danger"></div>
                                                        <div id="grade_suggestions_1" class="dropdown-menu"></div>
                                                        @include('admin.partials.form-errors', [
                                                            'field' => 'grade_id',
                                                        ])
                                                    </div>
                                                </div>

                                                <div class="col-lg-4">
                                                    <!-- Coil No. Field -->
                                                    <div class="mb-3">
                                                        <label class="form-label required" for="coil_no_1">Enter Customer
                                                            Coil
                                                            No.</label><span class="text-danger">*</span>
                                                        <input type="text" class="form-control" id="coil_no_1"
                                                            name="coil_no[1][]" data-index="1" required
                                                            value="{{ old('coil_no[1][]') }}" maxlength="20">
                                                        <div id="coil_no_error_1" class="text-danger"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <!-- Material Type Dropdown -->
                                                <div class="mb-3">
                                                    <label class="form-label required" for="Mat_id_1">Select Material
                                                        Type</label><span class="text-danger">*</span>
                                                    <select class="form-control" id="Mat_id_1" name="Mat_id[1][]">
                                                        <option value="">--Select Material--</option>
                                                        @foreach ($materialtypes as $mattype)
                                                            <option value="{{ $mattype->id }}"
                                                                {{ old('material_type_id') == $mattype->id ? 'selected' : '' }}>
                                                                {{ $mattype->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    @include('admin.partials.form-errors', [
                                                        'field' => 'material_type_id',
                                                    ])
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>



                                <div class="col-lg-12">
                                    <div class="">
                                        <div class="card-body">
                                            <!-- Thickness Field -->
                                            <div class="row">
                                                <div class="col-lg-4 mb-3">
                                                    <label class="form-label required" for="thickness_1">Enter
                                                        Thickness(in mm)</label>
                                                    <span class="text-danger">*</span>
                                                    <input type="text" class="form-control" id="thickness_1"
                                                        name="thickness[1][]" data-index="1" required
                                                        value="{{ old('thickness[1][]') }}">
                                                    <div id="thickness_error_1" class="text-danger"></div>
                                                </div>

                                                <!-- Width Field -->
                                                <div class="col-lg-4 mb-3">
                                                    <label class="form-label required" for="width_1">Enter Width (in
                                                        mm)</label><span class="text-danger">*</span>
                                                    <input type="text" class="form-control" id="width_1"
                                                        name="width[1][]" data-index="1" required
                                                        value="{{ old('width[1][]') }}">
                                                    <div id="width_error_1" class="text-danger"></div>
                                                </div>

                                                <!-- Net Weight Field -->
                                                <div class="col-lg-4 mb-3">
                                                    <label class="form-label required" for="curb_weight_1">Enter Net
                                                        Weight</label><span class="text-danger">*</span>
                                                    <input type="text" class="form-control" id="curb_weight_1"
                                                        name="curb_weight[1][]" data-index="1" required
                                                        placeholder="Enter In Ton" value="{{ old('curb_weight[1][]') }}">
                                                    <div id="curb_weight_error_1" class="text-danger"></div>
                                                </div>

                                            </div>


                                            <div class="row">
                                                <!-- Gross Weight Field -->
                                                <div class="col-lg-4 mb-0">
                                                    <label class="form-label required" for="gross_weight_1">Enter Gross
                                                        Weight</label><span class="text-danger">*</span>
                                                    <input type="text" class="form-control" id="gross_weight_1"
                                                        name="gross_weight[1][]" data-index="1" required
                                                        placeholder="Enter In Ton"
                                                        value="{{ old('gross_weight[1][]') }}">
                                                    <div id="gross_weight_error_1" class="text-danger"></div>
                                                </div>

                                                <!-- Location & Remarks Field -->
                                                <div class="col-lg-4 mb-3">
                                                    <label for="remark_1 form-label">Enter Location & Remarks</label>
                                                    {{-- <spanclass="text-danger">*</span> --}}
                                                    <input type="text" class="form-control" id="remark_1"
                                                        name="remark[1][]" value="{{ old('remark[1][]') }}">
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" id="addRowBtn" class="btn btn-primary" onclick="addRow()">Add
                                Coil</button>
                        </div>

                        <div class="col-md-12 justify-content-end">
                            <div class="d-md-flex d-grid align-items-center gap-3 justify-content-end">
                                <button type="submit" class="btn btn-success btn-sm px-4">Save</button>
                                <a href="{{ route('inward.index') }}" class="btn btn-danger btn-sm px-4">Cancel</a>
                            </div>
                        </div>
                </div>

                </form>
            </div>
        </div>
    </div>



    <script>
        let crrCounter = parseInt("{{ (int) substr($crrno, 5) }}"); // Extract the numeric part from the initial CRR No.
        let letterPair = "{{ substr($crrno, 3, 2) }}"; // Extract the letter pair (e.g., "AA")
        let rowCounter = 1;

        function addRow() {
            crrCounter++;

            // Check if the numeric part exceeds 99999
            if (crrCounter > 99999) {
                crrCounter = 1; // Reset to 1
                // Increment letter pair
                const firstLetter = letterPair[0];
                const secondLetter = letterPair[1];

                if (secondLetter === 'Z') {
                    if (firstLetter === 'Z') {
                        alert("CRR sequence limit reached.");
                        return;
                    }
                    letterPair = String.fromCharCode(firstLetter.charCodeAt(0) + 1) + 'A';
                } else {
                    letterPair = firstLetter + String.fromCharCode(secondLetter.charCodeAt(0) + 1);
                }
            }

            // Format the new CRR No.
            const newCRR = `CRR${letterPair}${String(crrCounter).padStart(5, '0')}`;


            var newrowadd = document.getElementsByClassName('coil-details-row').length + 1;

            rowCounter++;
            const newRow = `
    <div class="coil-details-row">
        <div class="col-lg-12">
            <div class="">
                <div class="card-body">
                    <div class="card-header mb-2">
                        <h5 class="card-title">Coil Details ${newrowadd}</h5>
                    </div>
                    <!-- CRR No. Field -->
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="crr_no_${rowCounter}">CRR No.</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="crr_no_${rowCounter}"
                                name="crr_no[${rowCounter}][]" required
                                 data-index="${rowCounter}" readonly value="${newCRR}">
                            <div id="CRR_no_error_${rowCounter}" class="text-danger"></div>
                        </div>
                        <!-- Grade Field -->
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="grade_id_${rowCounter}">Grade</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="grade_id_${rowCounter}"
                                name="grade_id[${rowCounter}][]" data-index="${rowCounter}" required
                                value="{{ old('grade_id[${rowCounter}][]') }}">
                            <div id="grade_error_${rowCounter}" class="text-danger"></div>
                            <div id="grade_suggestions_${rowCounter}" class="dropdown-menu w-100"></div>
                        </div>
                        <!-- Coil No. Field -->
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="coil_no_${rowCounter}">Enter Customer Coil No.</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="coil_no_${rowCounter}"
                                name="coil_no[${rowCounter}][]" data-index="${rowCounter}" required
                                value="{{ old('coil_no[${rowCounter}][]') }}" maxlength="20">
                            <div id="coil_no_error_${rowCounter}" class="text-danger"></div>
                        </div>
                    </div>
                    <!-- Material Type -->
                    <div class="row">
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="Mat_id_${rowCounter}">Select Material Type</label>
                            <span class="text-danger">*</span>
                            <select class="form-control" id="Mat_id_${rowCounter}" name="Mat_id[${rowCounter}][]" required>
                                <option value="">--Select Material--</option>
                                @foreach ($materialtypes as $mattype)
                                    <option value="{{ $mattype->id }}"
                                        {{ old('material_type_id') == $mattype->id ? 'selected' : '' }}>
                                        {{ $mattype->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="">
                <div class="card-body">
                    <div class="row">
                        <!-- Thickness -->
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="thickness_${rowCounter}">Enter Thickness (in mm)</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="thickness_${rowCounter}"
                                name="thickness[${rowCounter}][]" data-index="${rowCounter}" required
                                value="{{ old('thickness[${rowCounter}][]') }}">
                            <div id="thickness_error_${rowCounter}" class="text-danger"></div>
                        </div>
                        <!-- Width -->
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="width_${rowCounter}">Enter Width (in mm)</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="width_${rowCounter}"
                                name="width[${rowCounter}][]" data-index="${rowCounter}" required
                                value="{{ old('width[${rowCounter}][]') }}">
                            <div id="width_error_${rowCounter}" class="text-danger"></div>
                        </div>
                        <!-- Net Weight -->
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="curb_weight_${rowCounter}">Enter Net Weight</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="curb_weight_${rowCounter}"
                                name="curb_weight[${rowCounter}][]" data-index="${rowCounter}" required
                                value="{{ old('curb_weight[${rowCounter}][]') }}">
                            <div id="curb_weight_error_${rowCounter}" class="text-danger"></div>
                        </div>
                    </div>
                    <div class="row">
                        <!-- Gross Weight -->
                        <div class="col-lg-4 mb-3">
                            <label class="form-label required" for="gross_weight_${rowCounter}">Enter Gross Weight</label>
                            <span class="text-danger">*</span>
                            <input type="text" class="form-control" id="gross_weight_${rowCounter}"
                                name="gross_weight[${rowCounter}][]" data-index="${rowCounter}" required
                                value="{{ old('gross_weight[${rowCounter}][]') }}">
                            <div id="gross_weight_error_${rowCounter}" class="text-danger"></div>
                        </div>
                        <!-- Remarks -->
                        <div class="col-lg-4 mb-3">
                            <label for="remark_${rowCounter}">Enter Location & Remarks</label>
                            <input type="text" class="form-control" id="remark_${rowCounter}"
                                name="remark[${rowCounter}][]" value="{{ old('remark[${rowCounter}][]') }}">
                        </div>
                    </div>
                    <div class="text-right">
                        <button type="button" class="btn btn-danger" onclick="removeRow(this)">Remove</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    `;

            $('#coilDetailsContainer').append(newRow);
        }


        function removeRow(button) {
            $(button).closest('.coil-details-row').remove();
        }

        document.getElementById('plant_id').value = localStorage.getItem('selectedPlantId') || '';

        function handleChange(select) {
            var selectedValue = select.value;

            if (selectedValue !== '#') {

                localStorage.setItem('selectedPlantId', selectedValue.split('=')[1]);
                document.getElementById('plant_id').value = selectedValue;

            }

            $.ajax({
                url: '/getplantclients?plant_id=' + selectedValue.split('=')[1],
                type: 'GET',
                success: function(response) {
                    console.log(response);

                    if (response.status === 'success') {
                        const clients = response.data;
                        const $dropdown = $('#client_id');
                        $dropdown.empty();
                        $dropdown.append('<option value="">--Select client--</option>');

                        // Append new options
                        clients.forEach(client => {
                            $dropdown.append('<option value="' + client.id + '">' + client.name +
                                '</option>');
                        });
                    } else {
                        alert('No clients found for the selected plant.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });


        }
    </script>
    <script>
        $(document).ready(function() {
            // $('#grade_id_1').select2();
            //when Grade is input That time related grade
            var url = '{{ route('getgradessearch') }}'; // Store the URL in a variable
            $(document).on('input', 'input[name^="grade_id"]', function() {

                let query = $(this).val();
                // console.log("query",query);
                let index = $(this).data('index');
                if (query.length > 0) {
                    $.ajax({
                        url: url, // Use the stored URL variable
                        type: 'GET',
                        data: {
                            query: query
                        },
                        dataType: 'json',
                        success: function(data) {
                            let suggestions = '';
                            if (data.length > 0) {
                                suggestions = '<ul class="list-unstyled">';
                                data.forEach(function(grade) {
                                    suggestions +=
                                        `<li data-index="${index}">${grade.name}</li>`;
                                });
                                suggestions += '</ul>';
                            }
                            $('#grade_suggestions_' + index).html(suggestions).show();
                        }
                    });
                } else {
                    $('#grade_suggestions_' + index).html('').hide();
                }
            });

            // Handle click on suggestion
            $(document).on('click', 'ul li', function() {
                let gradeName = $(this).text();
                let index = $(this).data('index');
                $('#grade_id_' + index).val(gradeName);
                $('#grade_suggestions_' + index).html('').hide();
            });

            // Close suggestions if clicked outside
            $(document).click(function(e) {
                if (!$(e.target).closest('input[name^="grade_id"]').length) {
                    $('.dropdown-menu').hide();
                }
            });

            //when CRR NO is Dublicate that time check table and send message
            $(document).on('input', 'input[name^="crr_no"]', function() {
                let currentValue = $(this).val();
                console.log("crr_no", currentValue)
                let currentIndex = $(this).attr('data-index');
                let isDuplicate = false;

                // Loop through all other coil_no inputs
                $('input[name^="crr_no"]').not(this).each(function() {
                    let index = $(this).attr('data-index');
                    let value = $(this).val();

                    // Check if the current value is the same as any other coil_no value
                    if (currentValue === value) {
                        isDuplicate = true;
                        return false; // Exit the loop early
                    }
                });

                // Update the validation status and message
                if (isDuplicate) {
                    $(this).addClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text('Customer CRR No. must be unique.');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text('');

                    // Send an AJAX request to check if the coil_no already exists in the database
                    $.ajax({
                        url: '{{ route('checkCrrNo') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            crr_no: currentValue
                        },
                        success: function(response) {
                            if (response.exists) {
                                // Show error message
                                $('#crr_no_' + currentIndex).addClass('is-invalid');
                                $('#crr_no_' + currentIndex).siblings('.invalid-feedback').text(
                                    'Coil No. is already exists.');
                            } else {
                                // Remove error message
                                $('#crr_no_' + currentIndex).removeClass('is-invalid');
                                $('#crr_no_' + currentIndex).siblings('.invalid-feedback').text(
                                    '');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });

            //when Coil NO is Dublicate that time check table and send message
            $(document).on('input', 'input[name^="coil_no"]', function() {
                let currentValue = $(this).val();
                console.log("coil_no", currentValue)
                let currentIndex = $(this).attr('data-index');
                let isDuplicate = false;

                // Loop through all other coil_no inputs
                $('input[name^="coil_no"]').not(this).each(function() {
                    let index = $(this).attr('data-index');
                    let value = $(this).val();

                    // Check if the current value is the same as any other coil_no value
                    if (currentValue === value) {
                        isDuplicate = true;
                        return false; // Exit the loop early
                    }
                });

                // Update the validation status and message
                if (isDuplicate) {
                    $(this).addClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text('Coil No. must be unique.');
                } else {
                    $(this).removeClass('is-invalid');
                    $(this).siblings('.invalid-feedback').text('');

                    // Send an AJAX request to check if the coil_no already exists in the database
                    $.ajax({
                        url: '{{ route('checkCoilNo') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            coil_no: currentValue
                        },
                        success: function(response) {
                            if (response.exists) {
                                // Show error message
                                $('#coil_no_' + currentIndex).addClass('is-invalid');
                                $('#coil_no_' + currentIndex).siblings('.invalid-feedback')
                                    .text('Coil No. is already exists.');
                            } else {
                                // Remove error message
                                $('#coil_no_' + currentIndex).removeClass('is-invalid');
                                $('#coil_no_' + currentIndex).siblings('.invalid-feedback')
                                    .text('');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });

            //vehicle no put in uppercase latter
            $('#vehicle_no').on('input', function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            //coil No put in uppercase latter
            $('input[name^="coil_no"]').on('input', function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            //CRR no put in uppercase latter
            $('input[name^="crr_no"]').on('input', function() {
                $(this).val(function(_, val) {
                    return val.toUpperCase();
                });
            });

            // page is loaded that time caleder display till today
            let today = new Date().toISOString().split('T')[0];
            $('#challan_date').attr('max', today);
            $('#invoice_date').attr('max', today);
        });
    </script>
@endsection
