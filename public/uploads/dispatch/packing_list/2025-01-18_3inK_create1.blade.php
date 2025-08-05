@extends('layouts.structure')


@section('content')
    <div class="container">
        <div class="row">

            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Create Plan</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('plan.store') }}" enctype="multipart/for-data" novalidate>
                            @csrf
                            @method('POST')
                            <div class="row">
                                <div class="row">
                                    <div class="mb-3 col-3">
                                        <label for="choices-single-groups" class="form-label font-size-13 text-muted">CRR
                                            No.</label>

                                        <select class="form-control" id="crr_no" name="coil_id[]"
                                            onchange="updateSelectedValues()" required>
                                            <option value="">Select</option>
                                            @foreach ($coils as $in)
                                                <option value="{{ $in->id }}">{{ $in->crr_no }} </option>
                                            @endforeach
                                        </select>

                                        @include('admin.partials.form-errors', [
                                            'field' => 'crr_no',
                                        ])
                                    </div>
                                    <div class="mb-3 col-auto">

                                        <label class="form-label font-size-13"> Client Name</label>
                                        <select class="form-control" id="client_id" name="client_id[]"
                                            onchange="updateSelectedClientvalues(this)" required>
                                            <option value="">Select</option>
                                            @foreach ($clients as $clientall)
                                                <option data-clientId="{{ $clientall->client_id }}"
                                                    data-InwardID="{{ $clientall->id }}">
                                                    {{ $clientall->client->name }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <!-- <div class="mb-3 col-3"> -->
                                    <input type="hidden" class="form-control" name="inward_id" value=""
                                        id="inward_id" hidden>
                                    @include('admin.partials.form-errors', [
                                        'field' => 'inward_id',
                                    ])
                                    <!-- </div>                                     -->
                                    <div class="mb-3 col-3">
                                        <label class="form-label" for="formrow-firstname-input">Grade</label>
                                        <select class="form-control" name="grade_id" id="grade_id"> </select>
                                        @include('admin.partials.form-errors', [
                                            'field' => 'grade_id',
                                        ])
                                    </div>
                                    <div class="mb-3 col-3">
                                        <label class="form-label" for="formrow-firstname-input">Total Net Weight (
                                            Coil)</label>
                                        <input type="text" class="form-control" name="gross_weight" value=""
                                            id="gross_weight" readonly required>
                                        @include('admin.partials.form-errors', [
                                            'field' => 'gross_weight',
                                        ])
                                    </div>

                                    <div class="mb-3 col-3">
                                        <label class="form-label" for="formrow-firstname-input">Thickness</label>
                                        <input type="text" class="form-control" readonly name="thickness" value=""
                                            id="thickness" placeholder="thickness">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-3">
                                        <label class="form-label " for="formrow-firstname-input">Total Weight
                                        </label>
                                        <input type="text" class="form-control" name="gross_weight_total" value=""
                                            id="gross_weight_total" readonly>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label" for="formrow-firstname-input">Used Weight</label>
                                        <input type="text" class="form-control" name="used_coil" value=""
                                            id="used_coil" readonly>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label" for="formrow-firstname-input"> Balance
                                            Weight</label>
                                        <input type="text" class="form-control" name="balanced_coil" value=""
                                            id="balanced_coil" readonly>
                                    </div>
                                    <div class="col-3">
                                        <label class="form-label" for="formrow-firstname-input"> Scrap
                                            Weight</label>
                                        <input type="text" class="form-control" name="scrap_coil" value=""
                                            id="scrap_coil" readonly>
                                    </div>

                                    <div class="col-3">
                                        <label class="form-label" for="formrow-firstname-input"> Width</label>
                                        <input type="text" class="form-control" name="coil_width" value=""
                                            id="coil_width" readonly>
                                    </div>
                                    <div class="col-2">
                                        <label class="form-label">Is Scrap</label><br>
                                        <input type="checkbox" id="chk_IS_Scrap" name="chk_IS_Scrap" value="1"
                                            onChange="calculateScrapWeight(this)">
                                    </div>

                                </div>
                            </div>
                    </div>
                </div>

                <div class="col-xl-12">

                    <div class="card card-outline-info">

                        <div class="card-header">
                            <h4 class="card-title">{{ __('Process Details') }}</h4>
                        </div>

                        <div class="card-body p-4">
                            <div class="row">
                                <div class="col-lg-12">

                                    <div id="coilDetailsContainer">
                                        <div class="row coil-details-row" data-index="1">
                                            <div class="card-header">
                                                <h4 class="card-title"> Process 1</h4>
                                            </div>
                                            <div class="col-lg-9">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <div class="mb-3" style="display:none">
                                                            <label class="form-label">Is This Dependant</label>
                                                            <input type="hidden" id="is_dependant_1"
                                                                name="is_dependant[1][]" value="0">
                                                            <input type="checkbox" id="is_dependant_1"
                                                                name="is_dependant[1][]" value="1">

                                                        </div>

                                                        <div class="mb-3" id="processDiv_1_1" style="display:none">
                                                            <label class="form-label">Process List</label>
                                                            <select class="form-control selectProcess"
                                                                name="processSelect[1][]" id="processSelect_1_1">
                                                                <option value="">Select Process</option>
                                                                <option> Process_1</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3" id="dimensionDiv_1_1" style="display:none">
                                                            <label class="form-label">Diamension List</label>
                                                            <select class="form-control selectedDiamension"
                                                                name="dimensionSelect[1][]" id="dimensionSelect_1_1">
                                                                <option value="">Select Diamension</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label" for="formrow-firstname-input">Select
                                                                Production Line
                                                            </label>
                                                            <select class="form-control selectedline" data-trigger
                                                                name="line_id[1][]" data-index="1"
                                                                data-processcounter="1" id="line_id_1" required
                                                                onchange="dimensionempty(this,'1','1');togglePackingDetails(this,'1','1');calculateProductionWeight(this,'1','1');">
                                                                <option value="">Select CRS/CTL</option>
                                                                @foreach ($lines as $br)
                                                                    <option value="{{ $br->id }}">
                                                                        {{ $br->name }}</option>
                                                                @endforeach
                                                            </select>
                                                            @include('admin.partials.form-errors', [
                                                                'field' => 'line_id',
                                                            ])
                                                        </div>
                                                        <div class="mb-3">
                                                            <div id="formRows">
                                                                <!-- Initial form fields -->
                                                                <div class="row mb-3" data-index="1_1" id="row_1">
                                                                    <label class="form-label"
                                                                        for="formrow-firstname-input">Dimension
                                                                        1</label>
                                                                    <div class="col-2">
                                                                        <label> Width:</label>
                                                                        <input type="text" id="width1_1"
                                                                            class="form-control width-input"
                                                                            data-index="1" rowId="1"
                                                                            name="width[1][]" placeholder="Width"
                                                                            onkeyup="calculateProductionWeight(this,'1','1')"
                                                                            required>
                                                                        <span class="invalid-feedback" id="err_width1_1"
                                                                            role="alert" style="display: none;">

                                                                        </span>
                                                                        <input type="hidden" id="width_inward_1"
                                                                            class="form-control" data-index="1"
                                                                            name="width_inward[1][]" placeholder="Width"
                                                                            onkeyup="calculateProductionWeight(this,'1','1')"
                                                                            required>
                                                                    </div>
                                                                    <!-- <div class="col-2"> -->
                                                                    <input type="hidden" id="material_type_density"
                                                                        class="form-control"
                                                                        name="material_type_density[1][]"
                                                                        placeholder="density"
                                                                        onkeyup="calculateProductionWeight(this,'1','1')">
                                                                    <!-- </div> -->
                                                                    <div class="col-2" id="lengthInputDiv_1">
                                                                        <label>Lenght:</label>
                                                                        <!-- <input type="text"  class="form-control leng-input" name="length[1][]" id="length_1" placeholder="Length" data-index="1"  onkeyup="calculateProductionWeight(this,1)" required> -->
                                                                        <input type="text"
                                                                            class="form-control leng-input"
                                                                            name="length[1][]" id="length_1_1"
                                                                            placeholder="Length" data-index="1"
                                                                            onkeyup="calculateProductionWeight(this,'1','1')"
                                                                            required>

                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label>Quantity:</label>
                                                                        <input type="text"
                                                                            class="form-control qty-input" name="qty[1][]"
                                                                            id="qty_1_1" data-index="1" rowId="1"
                                                                            placeholder="Qty"
                                                                            onkeyup="calculateProductionWeight(this,'1','1')"
                                                                            required>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label>Production Weight:</label>
                                                                        <input type="text" class="form-control prod_wt"
                                                                            data-index="1" id="prod_weight_1_1"
                                                                            name="prod_weight[1][]"
                                                                            placeholder="Production Weight" readonly>
                                                                    </div>
                                                                    <div class="col-2">
                                                                        <label> Bal Prod Weight:</label>
                                                                        <input type="text"
                                                                            class="form-control bal_prod_wt"
                                                                            data-index="1" id="bal_prod_weight_1_1"
                                                                            name="bal_prod_weight[1][]" readonly="">
                                                                    </div>
                                                                    <!-- <div class="col-2">
                                                                            <label class="form-label">Is Scrap</label><br>
                                                                            <input type="checkbox" id="scrap_prod_weight_1_1"
                                                                                name="scrap_prod_weight[1][]" value="0"
                                                                                onChange="calculateProductionWeight(this,'1','1')">
                                                                        </div> -->
                                                                    <div style="display: flex;padding-top:20px">
                                                                        <label class="form-label"
                                                                            for="formrow-firstname-input">Packing
                                                                            Details:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                                        <div style="padding:0px 20px 0px 0px;">
                                                                            <input type="radio"
                                                                                id="is_packing_details_1_1"
                                                                                name="is_packing_details[1][0]"
                                                                                value="1"
                                                                                onchange="togglePackingDetails(this,'1','1')">
                                                                            <label for="yes-radio">Yes</label>
                                                                        </div>
                                                                        <div style="padding:0px 20px 0px 0px;">
                                                                            <input type="radio"
                                                                                id="is_packing_details_1_1"
                                                                                name="is_packing_details[1][0]"
                                                                                value="0"
                                                                                onchange="togglePackingDetails(this,'1','1')">
                                                                            <label for="no-radio">No</label>
                                                                            <div class="errr"></div>
                                                                        </div>
                                                                    </div>
                                                                    <div id="packingDetails_1_1" style="display:none;">
                                                                        <div class="ctl" id="clr_1_1">
                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Enter
                                                                                    Quantity per Packet </label>
                                                                                <input type="text"
                                                                                    class="form-control qtyperpk-input"
                                                                                    id="qty_per_packet_1_1"
                                                                                    name="qty_per_packet[1][]"
                                                                                    placeholder="Enter Quantity per Packet"
                                                                                    data-index="1" rowId="1">
                                                                            </div>

                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Enter
                                                                                    Packets</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="packet_count_1_1" value="1"
                                                                                    name="packet_count[1][]"
                                                                                    placeholder="Enter Packets"
                                                                                    data-index="1"
                                                                                    onkeyup="calculateProductionWeight(this,'1','1')">
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Remark</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="remark_1_1" name="remark[1][]"
                                                                                    placeholder="Enter Packets">
                                                                            </div>
                                                                        </div>
                                                                        <div class="crs" id="cll_1_1">
                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Enter
                                                                                    OD</label>
                                                                                <input type="text"
                                                                                    class="form-control od-input"
                                                                                    id="od_1_1" name="od[1][]"
                                                                                    data-index="1" rowId="1"
                                                                                    placeholder="Enter OD"
                                                                                    onkeyup="calculateProductionWeight(this,'1','1')">
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Build
                                                                                    Up</label>
                                                                                <input type="text"
                                                                                    class="form-control buildup-input"
                                                                                    id="built_up_1_1" name="built_up[1][]"
                                                                                    data-index="1" rowId="1"
                                                                                    placeholder="Enter Quantity per Packet">
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Coil
                                                                                    Quantity</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="coil_qty_1_1" data-index="1"
                                                                                    name="coil_qty[1][]"
                                                                                    placeholder="Enter Packets">
                                                                            </div>
                                                                            <div class="mb-3">
                                                                                <label class="form-label"
                                                                                    for="formrow-firstname-input">Remark</label>
                                                                                <input type="text" class="form-control"
                                                                                    id="remark_1_1" name="remark[1][]"
                                                                                    placeholder="Enter Packets">
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <!-- <div class="col-auto">
                                                                                    <button type="button" class="btn btn-danger" onclick="removeRow(this,'1','1');">Remove Diamension</button>
                                                                                </div> -->
                                                                </div>
                                                            </div>
                                                            <button type="button" class="btn btn-primary"
                                                                onclick="addRow('formRows',1);">Add Diamension</button>

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" id="addRowBtn" class="btn btn-primary"
                                        onclick="addMainrow() ">Add Process</button>
                                    <div class="col-md-12 ">
                                        <div class="d-md-flex d-grid align-items-center gap-3">
                                            <button type="submit" class="btn btn-success btn-sm px-4">Create</button>
                                            <a href="{{ route('line.index') }}"
                                                class="btn btn-danger btn-sm px-4">Cancel</a>
                                        </div>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>






                    </div>


                </div>

            </div>
        </div>

        <script src="{{ url('/') }}/assets/js/custom.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

        <script>
            $(document).ready(function() {
                $('#crr_no').select2({
                    placeholder: 'Select CRR No',
                    allowClear: true,
                    // dropdownAutoWidth: true,
                    width: '200px'
                });

                $('#client_id').select2({
                    placeholder: "select client name",
                    allowClear: true,
                    width: '200px'
                })
            });




            let selectedValues = [];

            function updateSelectedValues() {
                let selectedOptions = document.getElementById('crr_no').selectedOptions;
                selectedValues = Array.from(selectedOptions).map(option => option.value);
                // console.log("selectedValues",selectedValues);
                getInfo(selectedValues[selectedValues.length - 1]); // Pass the last selected value to getInfo
            }

            function getInfo(crr_no) {
                // console.log("getInfo function",crr_no);
                var url = '{{ route('getCrrinfoInward', [':crr_no']) }}';
                url = url.replace(':crr_no', crr_no);

                if (crr_no) {
                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            // console.log("Coil Detail",data);
                            // console.log("Material Type ",materialtype);
                            document.getElementById('inward_id').value = data['inward_id'];
                            document.getElementById('thickness').value = data['thickness'];
                            document.getElementById('gross_weight').value = data['curb_weight'];
                            document.getElementById('width1_1').value = data['width'];
                            document.getElementById('coil_width').value = data['width'];
                            document.getElementById('width_inward_1').value = data['width'];
                            document.getElementById('material_type_density').value = data['material_type_density'];
                            gross_weight_total
                            document.getElementById('gross_weight_total').value = data['curb_weight'];
                            document.getElementById('used_coil').value = data['used_coil'];
                            document.getElementById('balanced_coil').value = data['balanced_coil'];
                            document.getElementById('scrap_coil').value = 0.00;



                            var Material_density = data['material_type_density'];
                            // console.log("Material_density",Material_density);

                            var grades = <?php echo json_encode($grades); ?>;

                            $('select[name="grade_id"]').empty();
                            $.each(grades, function(index, grade) {
                                var selectedAttribute = (grade.id == data['grade_id']) ? 'selected' : '';
                                $('select[name="grade_id"]').append('<option value="' + grade.id + '" ' +
                                    selectedAttribute + '>' + grade.name + '</option>');
                            });

                            // Disable user interaction with the select element
                            $('#grade_id').on('mousedown', function(event) {
                                event.preventDefault();
                                return false;
                            });

                            $('#grade_id').on('keydown', function(event) {
                                event.preventDefault();
                                return false;
                            });

                            $('#grade_id').on('click', function(event) {
                                event.preventDefault();
                                return false;
                            });

                            $('#grade_id').on('focus', function(event) {
                                this.blur();
                                return false;
                            });
                        }
                    });
                }
            }


            function updateSelectedClientvalues(selectElement) {
                const selectedOption = selectElement.options[selectElement.selectedIndex];
                const clientId = selectedOption.getAttribute('data-clientId');
                const inwardId = selectedOption.getAttribute('data-InwardID');
                // console.log("clientId" ,clientId,"inwardId",inwardId);
                var url = '{{ route('getClientinfoInward', [':clientId', ':inwardId']) }}';
                url = url.replace(':clientId', clientId);
                url = url.replace(':inwardId', inwardId);


                if (crr_no) {
                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            // console.log("Coil Detail",data);
                            // console.log("Material Type ",materialtype);
                            document.getElementById('inward_id').value = data['inward_id'];
                            document.getElementById('thickness').value = data['thickness'];
                            document.getElementById('gross_weight').value = data['curb_weight'];
                            document.getElementById('width1_1').value = data['width'];
                            document.getElementById('coil_width').value = data['width'];
                            document.getElementById('width_inward_1').value = data['width'];
                            document.getElementById('material_type_density').value = data['material_type_density'];
                            gross_weight_total
                            document.getElementById('gross_weight_total').value = data['curb_weight'];
                            document.getElementById('used_coil').value = data['used_coil'];
                            document.getElementById('balanced_coil').value = data['balanced_coil'];
                            document.getElementById('scrap_coil').value = 0.00;



                            var Material_density = data['material_type_density'];
                            // console.log("Material_density",Material_density);

                            var grades = <?php echo json_encode($grades); ?>;

                            $('select[name="grade_id"]').empty();
                            $.each(grades, function(index, grade) {
                                var selectedAttribute = (grade.id == data['grade_id']) ? 'selected' : '';
                                $('select[name="grade_id"]').append('<option value="' + grade.id + '" ' +
                                    selectedAttribute + '>' + grade.name + '</option>');
                            });

                            // Disable user interaction with the select element
                            $('#grade_id').on('mousedown', function(event) {
                                event.preventDefault();
                                return false;
                            });

                            $('#grade_id').on('keydown', function(event) {
                                event.preventDefault();
                                return false;
                            });

                            $('#grade_id').on('click', function(event) {
                                event.preventDefault();
                                return false;
                            });

                            $('#grade_id').on('focus', function(event) {
                                this.blur();
                                return false;
                            });
                        }
                    });
                }


            }


            function addMainrow() {
                var rowCounter = document.getElementsByClassName('coil-details-row').length + 1;
                // var dimensionCounter = document.getElementsByClassName('row mb-3').length + 1;
                var dimensionCounter = 1;
                console.log("dimensionCounter", dimensionCounter);
                var newRow = `
<div class="row coil-details-row" data-index=${rowCounter}>
<div class="card-header">
<h4 class="card-title"> Process ${rowCounter}</h4>
</div>
<div class="col-lg-12">
<div class="card">
    <div class="card-body">
            <div class="mb-3"  id="depDiv_${rowCounter}_${dimensionCounter}">
                <label class="form-label">Is This Dependant</label>
                <input type="hidden" name="is_dependant[${rowCounter}][]" value="0" id="hidden_is_dependant_${rowCounter}">
                <input type="checkbox" id="is_dependant_${rowCounter}" name="is_dependant[${rowCounter}][]" value="1" onclick="Isdependent(${rowCounter},${dimensionCounter});">
            </div>

            <div class="mb-3" id="processDiv_${rowCounter}_${dimensionCounter}" style="display:none">
                <label class="form-label">Process List</label>
                <select class="form-control selectProcess"   name="processSelect[${rowCounter}][]"   id="processSelect_${rowCounter}_${dimensionCounter}"  onchange="Isprocessid(this,${rowCounter},${dimensionCounter})">
                    <option value="">Select Process</option>
                    <option > Process_1</option>
                </select>
            </div>

            <div class="mb-3" id="dimensionDiv_${rowCounter}_${dimensionCounter}" style="display:none">
                <label class="form-label">Diamension List</label>
                <select class="form-control selectedDiamension"  name="dimensionSelect[${rowCounter}][]"   id="dimensionSelect_${rowCounter}_${dimensionCounter}"   onchange="IsDiamesionid(this,${rowCounter},${dimensionCounter})" >
                    <option value="">Select Diamension</option>
                </select>
            </div>


        <div class="mb-3">
            <label class="form-label" for="formrow-firstname-input">Select Production Line </label>
            <select class="form-control selectedline" data-trigger name="line_id[${rowCounter}][]" data-index="${rowCounter}" data-processcounter="${rowCounter}" id="line_id_${rowCounter}" onchange="dimensionempty(this,${rowCounter},${dimensionCounter}); togglePackingDetails(this, ${rowCounter},${dimensionCounter});" required>
                <option value="">Select Process Line</option>
                @foreach ($lines as $br)
                    <option value="{{ $br->id }}">{{ $br->name }}</option>
                @endforeach
            </select>
            @include('admin.partials.form-errors', ['field' => 'line_id_${rowCounter}'])
        </div>

        <div class="mb-3">
            <div id="formRows${rowCounter}">
                <!-- Initial form fields -->
                <div class="row mb-3" data-index="${rowCounter}" id="row_${rowCounter}">
                    <label class="form-label" for="formrow-firstname-input">Dimension 1</label>
                        <div class="col-2">
                                     <label> Width:</label>
                            <input type="text" class="form-control width-input" name="width[${rowCounter}][]" id="width${rowCounter}_${dimensionCounter}" placeholder="Width" data-index="${rowCounter}" required onkeyup="calculateProductionWeight(this,${rowCounter},${dimensionCounter});" rowId="${rowCounter}">
                            <span class="invalid-feedback" id="err_width${rowCounter}_${dimensionCounter}" role="alert" style="display: block;"></span>
                        </div>
                        <div class="col-2" id="lengthInputDiv_${rowCounter}">
                            <label> Lenght:</label>

                                <input type="text" class="form-control leng-input" name="length[${rowCounter}][]" id="length_${rowCounter}_${dimensionCounter}" placeholder="Length" data-index="${rowCounter}" rowId="${rowCounter}" onkeyup="calculateProductionWeight(this,${rowCounter},${dimensionCounter})"  required>
                        </div>

                        <div class="col-2">
                                     <label> Quantity:</label>

                            <input type="text" class="form-control qty-input" name="qty[${rowCounter}][]" id="qty_${rowCounter}_${dimensionCounter}" placeholder="Qty" data-index="${rowCounter}" rowId="${rowCounter}" required onkeyup="calculateProductionWeight(this,${rowCounter},${dimensionCounter}); ">
                        </div>
                        <div class="col-2">
                              <label> Production Weight:</label>

                            <input type="text" class="form-control prod_wt" name="prod_weight[${rowCounter}][]" id="prod_weight_${rowCounter}_${dimensionCounter}" data-index="${rowCounter}" placeholder="Production Weight" readonly >
                        </div>
                        <div class="col-2">
                            <label> Bal Weight:</label>

                            <input type="text" class="form-control bal_prod_wt" name="bal_prod_weight[${rowCounter}][]" id="bal_prod_weight_${rowCounter}_${dimensionCounter}" data-index="${rowCounter}" placeholder="Production Weight" readonly >
                        </div>


                        <div style="display: flex">
                                            <label class="form-label" for="formrow-firstname-input">Packing Details:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                            <div style="padding:0px 20px 0px 0px;">
                                                <input type="radio" id="is_packing_details_${rowCounter}_${dimensionCounter}" name="is_packing_details[${rowCounter}][0]" value="1" onchange="togglePackingDetails(this, ${rowCounter},${dimensionCounter})">
                                                <label for="yes-radio">Yes</label>
                                            </div>
                                            <div style="padding:0px 20px 0px 0px;">
                                                <input type="radio" id="is_packing_details_${rowCounter}_${dimensionCounter}" name="is_packing_details[${rowCounter}][0]" value="0" onchange="togglePackingDetails(this, ${rowCounter},${dimensionCounter})">
                                                <label for="no-radio">No</label>
                                                <div class="errr"></div>

                                            </div>
                        </div>
                        <div id="packingDetails_${rowCounter}_${dimensionCounter}" style="display:none;">
                            <div class="ctl" id="clr_${rowCounter}_${dimensionCounter}">
                                <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">Enter Quantity per Packet </label>
                                    <input type="text" class="form-control qtyperpk-input" name="qty_per_packet[${rowCounter}][]" id="qty_per_packet_${rowCounter}_${dimensionCounter}" placeholder="Enter Quantity per Packet" data-index="${rowCounter}" rowId="${rowCounter}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">Enter Packets</label>
                                    <input type="text" class="form-control" name="packet_count[${rowCounter}][]" id="packet_count_${rowCounter}_${dimensionCounter}" placeholder="Enter Packets" data-index="${rowCounter}" onkeyup="calculateProductionWeight(this,${rowCounter},${dimensionCounter})" value="1">
                                </div>
                                        <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">Remark</label>
                                    <input type="text" class="form-control" name="remark[${rowCounter}][]" id="remark_${rowCounter}_${dimensionCounter}" placeholder="Enter Packets" data-index="${rowCounter}">
                                </div>
                            </div>
                            <div class="crs" id="cll_${rowCounter}_${dimensionCounter}">
                                <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">OD</label>
                                    <input type="text" class="form-control od-input" name="od[${rowCounter}][]" id="od_${rowCounter}_${dimensionCounter}" data-index="${rowCounter}" rowId="${rowCounter}" placeholder="Enter OD" onkeyup="calculateProductionWeight(this,${rowCounter},${dimensionCounter})">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">Build Up</label>
                                    <input type="text" class="form-control buildup-input" name="built_up[${rowCounter}][]" id="built_up_${rowCounter}_${dimensionCounter}" data-index="${rowCounter}" rowId="${rowCounter}" placeholder="Enter Quantity per Packet" >
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">Coil Quantity</label>
                                    <input type="text" class="form-control" name="coil_qty[${rowCounter}][]" id="coil_qty_${rowCounter}_${dimensionCounter}" placeholder="Enter Packets" data-index="${rowCounter}">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="formrow-firstname-input">Remark</label>
                                    <input type="text" class="form-control" name="remark[${rowCounter}][]" id="remark_${rowCounter}_${dimensionCounter}" placeholder="Enter Packets" data-index="${rowCounter}">
                                </div>
                            </div>
                        </div>
                        <div class="col-auto">
                            <button type="button" class="btn btn-danger" onclick="removeRow(this,${rowCounter},${dimensionCounter});">Remove Diamension</button>
                        </div>
         </div>
                </div>
            <button type="button" class="btn btn-primary" onclick="addRow('formRows${rowCounter}',${rowCounter});">Add Diamension</button>
        </div>

</div>
</div>
</div>
        <div class="col-lg-12 text-right mb-3 mt-3">
    <button type="button" class="btn btn-danger" onclick="removemainRow(this,${rowCounter},${dimensionCounter});">Remove Process</button>
</div>
    </div>
</div>
</div>
</div>
`;
                document.getElementById('coilDetailsContainer').appendChild(document.createRange().createContextualFragment(
                    newRow));
            }

            var processDimensions = [];
            var packagingCounters = {};
            var prod_wt_id_arr = [];


            function addRow(containerId, process_id) {
                // Find the container element
                var processgetid = process_id;
                // console.log("process_id,containerId",processgetid,containerId);
                var container = document.getElementById(containerId);
                // console.log("container",container);
                // Create a new row element
                console.log("process_id", process_id);
                var newRow = document.createElement('div');
                newRow.className = 'row mb-3';
                // Increment the dimension counter for this process
                // var rowCounter = document.getElementsByClassName('row mb-3').length + 1;
                // console.log("rowCounter",rowCounter);
                var dimensionCounter = container.getElementsByClassName('row mb-3').length + 1;
                console.log("dimensionCounter", dimensionCounter);

                // Check if the process_id already exists in the processDimensions object
                // Find the process object in the processDimensions array
                var processObj = processDimensions.find(obj => obj.process_id === process_id);
                // If the process object does not exist, create a new one
                if (!processObj) {
                    processObj = {
                        process_id: process_id,
                        dimensions: [1] // Initialize an array for the dimensions
                    };
                    processDimensions.push(processObj);
                }

                // Add the new dimension counter to the dimensions array of the process
                processObj.dimensions.push(dimensionCounter);
                console.log('Process Dimensions:', processDimensions);
                //packaging detail value
                if (!packagingCounters[process_id]) {
                    packagingCounters[process_id] = 1;
                }
                // Increment the packaging counter for this process
                var packagingCounter = packagingCounters[process_id]++;
                console.log("packagingCounter", packagingCounter);
                // Get the dropdown element and its value
                var dropdown = document.getElementById(`line_id_${process_id}`);
                // console.log("dropdown",dropdown);
                var dropdownValue = dropdown ? dropdown.value : '';
                // console.log("dropdownValue",dropdownValue);
                // Build the HTML string with conditional inclusion
                var lengthInputHTML = '';
                if (dropdownValue == 4 || dropdownValue == 5) {
                    lengthInputHTML = `
<div class="col-2" id="lengthInputDiv_${process_id}">
    <label> length:</label>
<input type="text" class="form-control leng-input" id="length_${process_id}_${dimensionCounter}" name="length[${process_id}][]" placeholder="Length" data-index="${process_id}"  onkeyup="calculateProductionWeight(this,${process_id},${dimensionCounter})">
</div>
`;
                } else if (dropdownValue == 3) {
                    lengthInputHTML = `
<div class="col-2" id="lengthInputDiv_${process_id}_${dimensionCounter}" style="display:none;">
<label>Length:</label>
<input type="text" class="form-control leng-input" name="length[${process_id}][]" id="length_${process_id}_${dimensionCounter}" placeholder="Length" data-index="${process_id}" rowId=" " onkeyup="calculateProductionWeight(this, ${process_id})">
</div>
`;
                }
                newRow.innerHTML = `
<label class="form-label" for="formrow-firstname-input">Dimension ${dimensionCounter}</label>
<div class="col-2">
<label> Width:</label>
<input type="text" class="form-control width-input" name="width[${process_id}][]" id="width${process_id}_${dimensionCounter}" data-index="${process_id}" placeholder="Width" required   value="" onkeyup="calculateProductionWeight(this,${process_id},${dimensionCounter})">
</div>
${lengthInputHTML}
<div class="col-2">
<label> Quantity:</label>
<input type="text" class="form-control qty-input"  name="qty[${process_id}][]" id="qty_${process_id}_${dimensionCounter}" data-index="${process_id}" placeholder="Qty" required onkeyup="calculateProductionWeight(this,${process_id},${dimensionCounter})"   value="">
</div>
<div class="col-2">
<label> Production Weight:</label>
<input type="text" class="form-control prod_wt"  id="prod_weight_${process_id}_${dimensionCounter}" name="prod_weight[${process_id}][]" placeholder="Production Weight" required   value="" data-index="${process_id}">
</div>
<div class="col-2">
<label> bal Prod Weight:</label>
<input type="text" class="form-control bal_prod_wt"  id="bal_prod_weight_${process_id}_${dimensionCounter}" name="bal_prod_weight[${process_id}][]" placeholder="Production Weight" required   value="" data-index="${process_id}">
</div>
<!-- Packing Details (CTL and CRS) -->
<div style="display: flex;padding-top:15px">
<label class="form-label">Packing Details:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
<div style="padding:0px 20px 0px 0px;">
<input type="radio" id="is_packing_details_${process_id}_${dimensionCounter}" name="is_packing_details[${process_id}][${packagingCounter}]" value="1" onchange="togglePackingDetails(this,${process_id},${dimensionCounter})">
<label for="yes_radio_${dimensionCounter}">Yes</label>
</div>
<div style="padding:0px 20px 0px 0px;">
<input type="radio" id="is_packing_details_${process_id}_${dimensionCounter}" name="is_packing_details[${process_id}][${packagingCounter}]" value="0" onchange="togglePackingDetails(this,${process_id},${dimensionCounter})">
<label for="no_radio_${dimensionCounter}">No</label>
<div class="errr"></div>
</div>
</div>
<div id="packingDetails_${process_id}_${dimensionCounter}"  style="display:none;" margin-top: 10px;">

<div class="ctl" id="clr_${process_id}_${dimensionCounter}">
<div class="mb-3">
    <label>Enter Quantity per Packet</label>
    <input type="text" class="form-control" id="qty_per_packet_${process_id}_${dimensionCounter}" name="qty_per_packet[${process_id}][]" placeholder="Enter Quantity per Packet" data-index="${dimensionCounter}">
</div>
<div class="mb-3">
    <label>Enter Packets</label>
    <input type="text" class="form-control" id="packet_count_${process_id}_${dimensionCounter}" name="packet_count[${process_id}][]" placeholder="Enter Packets" data-index="${dimensionCounter}" onkeyup="calculateProductionWeight(this, ${process_id},${dimensionCounter})" value="1">
</div>
<div class="mb-3">
    <label>Remark</label>
    <input type="text" class="form-control" id="remark_${process_id}_${dimensionCounter}" name="remark[${process_id}][]" placeholder="Enter Remark">
</div>
</div>

<div class="crs" id="cll_${process_id}_${dimensionCounter}">
<div class="mb-3">
    <label>Enter OD</label>
    <input type="text" class="form-control" id="od_${process_id}_${dimensionCounter}" name="od[${process_id}][]" placeholder="Enter OD" data-index="${dimensionCounter}" onkeyup="calculateProductionWeight(this, ${process_id},${dimensionCounter})">
</div>
<div class="mb-3">
    <label>Build Up</label>
    <input type="text" class="form-control" id="built_up_${process_id}_${dimensionCounter}" name="built_up[${process_id}][]" placeholder="Enter Build Up" data-index="${dimensionCounter}">
</div>
<div class="mb-3">
    <label>Coil Quantity</label>
    <input type="text" class="form-control" id="coil_qty_${process_id}_${dimensionCounter}" name="coil_qty[${process_id}][]" placeholder="Enter Coil Quantity" data-index="${dimensionCounter}">
</div>
<div class="mb-3">
    <label>Remark</label>
    <input type="text" class="form-control" id="remark_${process_id}_${dimensionCounter}" name="remark[${process_id}][]" placeholder="Enter Remark">
</div>
</div>
</div>
<div class="col-auto">
<button type="button" class="btn btn-danger" onclick="removeRow(this,${process_id},${dimensionCounter});">Remove Diamension</button>
</div>`;
                // Append the new row to the container
                container.appendChild(newRow);
            }

            function removeRow(btn, processId, dimensionId) {
                // console.log("Process Array",process_array);
                var gross_weight_total = parseFloat($('#gross_weight_total').val()) || 0;
                prod_wt_id_arr = prod_wt_id_arr.filter(fruit => fruit !== `prod_weight_${processId}_${dimensionId}`);
                // console.log("prod_wt_id_arr",prod_wt_id_arr);
                var totalProdWeight = 0;
                for (let i = 0; i < prod_wt_id_arr.length; i++) {
                    console.log(prod_wt_id_arr[i]);
                    totalProdWeight = totalProdWeight + parseFloat($('#' + prod_wt_id_arr[i]).val());
                }
                var BalancedProWeight = gross_weight_total - totalProdWeight;
                document.getElementById('used_coil').value = totalProdWeight.toFixed(3);
                document.getElementById('balanced_coil').value = BalancedProWeight;

                delete process_array[`prod_weight_${processId}_${dimensionId}`];
                // console.log("Process Array after removal", process_array);
                let sumScrapProdWeight = 0;
                // Iterate through process_array
                for (const key in process_array) {
                    if (process_array.hasOwnProperty(key)) {
                        const process = process_array[key];
                        const productionWeight = parseFloat(process.productionWeight) || 0;
                        const selectid = process.process_id;
                        const dimensionid = process.dimensionid;
                        // Get the bal_prod_weight value from the DOM
                        const balProdWeight = parseFloat(process.bal_prod_weight) || 0;

                        if (process.isSrap) {
                            sumScrapProdWeight += balProdWeight;
                        }

                    }
                }
                console.log("scrap Weight", sumScrapProdWeight);
                document.getElementById('scrap_coil').value = sumScrapProdWeight.toFixed(3);
                const row = btn.closest('.row');
                if (row) {
                    row.parentNode.removeChild(row);
                    console.log(`Removed row for processId: ${processId}, dimensionId: ${dimensionId}`);
                }

            }

            function togglePackingDetails(select, counter, dimensionCounter) {
                // console.log("togglePackingDetails processid",counter,"togglePackingDetails dimensionCounter",dimensionCounter);
                var selectedOption = document.querySelector(`#line_id_${counter}`).value;
                // var selectedOption= select.value;
                var dimensionRow = document.querySelector(`#row_${counter}`);
                // console.log("dimensionRow",dimensionRow);
                var packingDetails = document.getElementById(`packingDetails_${counter}_${dimensionCounter}`);
                var clrDiv = document.querySelector(`#clr_${counter}_${dimensionCounter}`);
                var cllDiv = document.querySelector(`#cll_${counter}_${dimensionCounter}`);
                // console.log("clrDiv",clrDiv,"cllDiv",cllDiv,"packingDetails",packingDetails);
                var lenghtDiv = document.querySelector(`#lengthInputDiv_${counter}`);
                // var isPackingDetailsChecked = document.querySelector(`input[name="is_packing_details[${counter}][]"]:checked`);
                var isPackingDetailsCheckedValue = document.querySelector(`#is_packing_details_${counter}_${dimensionCounter}`)
                    .checked;
                var isPackingDetailsChecked = isPackingDetailsCheckedValue ? 1 : 0;
                // console.log("isPackingDetailsChecked", isPackingDetailsCheckedValue);
                // console.log("isPackingDetailsChecked" ,isPackingDetailsChecked);
                if (selectedOption === '4' || selectedOption === '5') {
                    lenghtDiv.style.display = 'block'; // Show Length input field
                } else {
                    // console.log("lenghtdiv not display");
                    lenghtDiv.style.display = 'none'; // Hide Length input field
                }

                if (selectedOption === '4' && isPackingDetailsChecked !== null && isPackingDetailsChecked === 1) {
                    packingDetails.style.display = 'block'; // Show the Packing Details section
                    clrDiv.style.display = 'block'; // Show the clr div
                    cllDiv.style.display = 'none'; // Hide the cll div
                    // lenghtDiv.style.display ='block';

                } else if (selectedOption === '5' && isPackingDetailsChecked !== null && isPackingDetailsChecked === 1) {
                    packingDetails.style.display = 'block'; // Show the Packing Details section
                    clrDiv.style.display = 'block'; // Show the clr div
                    cllDiv.style.display = 'none'; // Hide the cll div
                    // lenghtDiv.style.display ='block';

                } else if (selectedOption === '3' && isPackingDetailsChecked !== null && isPackingDetailsChecked === 1) {
                    console.log("elseif");
                    packingDetails.style.display = 'block'; // Show the Packing Details section
                    clrDiv.style.display = 'none'; // Hide the clr div
                    cllDiv.style.display = 'block'; // Show the cll div
                    // lenghtDiv.style.display ='none';
                } else {
                    packingDetails.style.display = 'none'; // Hide the Packing Details section
                    clrDiv.style.display = 'none'; // Hide the clr div
                    cllDiv.style.display = 'none'; // Hide the cll div
                }
            }


            var dependant_process_ids_arr = [];

            function Isdependent(processid, dimensionid) {
                const isDependantChecked = document.getElementById(`is_dependant_${processid}`).checked;
                if (isDependantChecked) {
                    $('#line_id_' + processid + ' option[value="3"]').hide();
                    $(`#width${processid}_${dimensionid}`).prop('readonly', true); // Makes the input readonly
                    $(`#width${processid}_${dimensionid}`).prop('disabled', true); // Disables the input
                    dependant_process_ids_arr.push(processid);
                    console.log("dependant_process_ids_arr", dependant_process_ids_arr);
                } else {
                    $(`#width${processid}_${dimensionid}`).prop('readonly', true); // Makes the input readonly
                    $(`#width${processid}_${dimensionid}`).prop('disabled', true); // Disables the input
                    $('#line_id_' + processid + ' option[value="3"]').show();
                    const index = $.inArray(processid, dependant_process_ids_arr);
                    if (index !== -1) {
                        dependant_process_ids_arr.splice(index, 1);
                    }
                }

                $(`#processDiv_${processid}_${dimensionid}`).css('display', 'block');
                var html =
                    "<table class='table'><tr><th>Process</th><th>Dimension</th><th>Production Wt</th><th>Select</th></tr>";
                for (let item in process_array) {

                    var value = process_array[item];
                    if (value['isDependent']) {
                        continue;
                    }
                    // console.log(value.LineId);
                    var html = html + "<tr><td> Process " + value.process_id + "</td><td> Dimension " + value.dimensionid +
                        "</td><td>" + value.productionWeight + "</td><td><input type='radio' name='dependant_rd' value='" +
                        item + "' onchange='handleSelection(this.value," + processid + "," + dimensionid + ")'></td></tr>";
                }
                var html = html + "</table>";
                if (isDependantChecked) {
                    console.log("isDependantChecked");
                    $(`#processDiv_${processid}_${dimensionid}`).html(html);
                } else {
                    console.log("Not isDependantChecked");

                    $(`#processDiv_${processid}_${dimensionid}`).html("");
                }

            }

            function handleSelection(selectid, processid, dimensionid) {
                // console.log("When Radio button is select  selectid",selectid,"processid",processid,"dimensionid",dimensionid);
                var process1 = process_array[selectid].WidthinputGet;
                // console.log("process1",process1);

                document.getElementById(`width${processid}_${dimensionid}`).value = process1;
                document.getElementById(`prod_weight_${processid}_${dimensionid}`).value = 0;
                document.getElementById(`bal_prod_weight_${processid}_${dimensionid}`).value = 0;
                dependant_array['prod_weight_' + processid] = selectid;
                // console.log("dependant_array",dependant_array);
            }

            function removemainRow(element, processId, dimensionId) {
                // console.log("element",element ,"processId" ,processId ,"dimensionId",dimensionId);

                var gross_weight_total = parseFloat($('#gross_weight_total').val()) || 0;
                prod_wt_id_arr = prod_wt_id_arr.filter(fruit => fruit !== `prod_weight_${processId}_${dimensionId}`);
                var totalProdWeight = 0;
                for (let i = 0; i < prod_wt_id_arr.length; i++) {
                    //   console.log(prod_wt_id_arr[i]);
                    totalProdWeight = totalProdWeight + parseFloat($('#' + prod_wt_id_arr[i]).val());
                }
                var BalancedProWeight = gross_weight_total - totalProdWeight;
                document.getElementById('used_coil').value = totalProdWeight.toFixed(3);
                document.getElementById('balanced_coil').value = BalancedProWeight;

                delete process_array[`prod_weight_${processId}_${dimensionId}`];
                // console.log("Process Array after removal", process_array);
                let sumScrapProdWeight = 0;
                // Iterate through process_array
                for (const key in process_array) {
                    if (process_array.hasOwnProperty(key)) {
                        const process = process_array[key];
                        const productionWeight = parseFloat(process.productionWeight) || 0;
                        const selectid = process.process_id;
                        const dimensionid = process.dimensionid;
                        // Get the bal_prod_weight value from the DOM
                        const balProdWeight = parseFloat(process.bal_prod_weight) || 0;

                        // if (process.isSrap) {
                        sumScrapProdWeight += balProdWeight;
                        // }

                    }
                }
                console.log("scrap Weight", sumScrapProdWeight);
                document.getElementById('scrap_coil').value = sumScrapProdWeight.toFixed(3);
                var row = element.closest('.coil-details-row');
                row.remove();
            }

            function dimensionempty(select, counter, diamensionid) {
                var selectedOption = document.querySelector(`#line_id_${counter}`).value;
                var dimensionRow = document.querySelector(`#row_${counter}`);
                // Check if the checkbox is checked
                var isDependantChecked = $(`#is_dependant_${counter}`).is(
                    ':checked'); // Adjust the selector based on your actual structure
                var $row = $(`#row_${counter}`);
                if (selectedOption === '3' || selectedOption === '4' || selectedOption === '5') {
                    // console.log("hello",selectedOption);
                    if (!isDependantChecked) {
                        // console.log("isDependantChecked ")
                        document.getElementById(`width${counter}_${diamensionid}`).value = '';
                        document.getElementById(`qty_${counter}_${diamensionid}`).value = '';
                        document.getElementById(`length_${counter}_${diamensionid}`).value = '';
                        document.getElementById(`prod_weight_${counter}_${diamensionid}`).value = '';
                    } else {
                        console.log("Checkbox is checked. Fields are not cleared.");
                    }
                } else {
                    console.log("Selected option does not match 3, 4, or 5. No fields cleared.");
                }
            }

            //-*******************Calculation Part Started here *******
            var previous_bal_wt = 0;
            var totalProdWeight = 0;
            var prod_wt_id_arr = [];
            var process_array = {};
            var dependant_array = {};

            function calculateProductionWeight(input, selectid, dimensionid) {
                // console.log("selectid",selectid,"dimensionid",dimensionid);
                const isDependantChecked = document.getElementById(`is_dependant_${selectid}`).checked;
                // console.log("isDependantChecked Result" ,isDependantChecked);

                //let isDependantCheckedvalue = document.getElementById(`is_dependant_${Cur_processid}`).value;
                const lineId = document.getElementById(`line_id_${selectid}`).value;
                const width_inward = parseFloat($('#width_inward_1').val()) || 0;
                const weight = parseFloat($('#gross_weight').val()) || 0;
                const WidthinputGet = parseFloat(document.getElementById(`width${selectid}_${dimensionid}`).value) || 0;
                const qtyinputGet = parseFloat(document.getElementById(`qty_${selectid}_${dimensionid}`).value) || 0;
                const gross_weight_total = parseFloat($('#gross_weight_total').val()) || 0;
                const thickness = parseFloat($('#thickness').val()) || 0;
                const material_density = parseFloat($('#material_type_density').val()) || 0;


                const coil_width = parseFloat(document.getElementById('coil_width').value);

                console.log("Process Array", process_array);
                const index = $.inArray(`prod_weight_${selectid}_${dimensionid}`, prod_wt_id_arr);
                // console.log("index ",index );
                if (index !== -1) {
                    prod_wt_id_arr.splice(index, 1);
                }
                prod_wt_id_arr.push(`prod_weight_${selectid}_${dimensionid}`);
                console.log("prod_wt_id_arr", prod_wt_id_arr);

                if (previous_bal_wt == 0) {
                    previous_bal_wt = gross_weight_total;
                }
                if (isDependantChecked) {
                    var process1 = process_array[dependant_array['prod_weight_' + selectid]].WidthinputGet;
                    document.getElementById(`width${selectid}_${dimensionid}`).value = process1;
                    document.getElementById(`prod_weight_${selectid}_${dimensionid}`).value = 0;
                    document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = 0;
                }
                if (isDependantChecked && dimensionid == 1) {
                    console.log("isDependantChecked dimensionid", isDependantChecked, dimensionid);
                    previous_bal_wt = document.getElementById(dependant_array[`prod_weight_${selectid}`]).value;
                    console.log("previous_bal_wt", previous_bal_wt);
                }


                var productionWeight = 0;
                totalProdWeight = 0;

                if (lineId === '4' || lineId === '5') {
                    //CTL

                    const lenghtinputGet = parseFloat(document.getElementById(`length_${selectid}_${dimensionid}`).value) || 0;
                    const intermediateProduct = thickness * WidthinputGet * lenghtinputGet * material_density;
                    let productionWeightperUnit = intermediateProduct / 1000000000;
                    productionWeightperUnit = productionWeightperUnit.toFixed(3);
                    if (productionWeightperUnit > 0) {
                        const calQTY = Math.floor(weight / productionWeightperUnit);
                        // const productionWeight = (productionWeightperUnit * calQTY).toFixed(3);
                        productionWeight = (productionWeightperUnit * qtyinputGet).toFixed(3);
                        document.getElementById(`prod_weight_${selectid}_${dimensionid}`).value = productionWeight;

                        for (let i = 0; i < prod_wt_id_arr.length; i++) {
                            console.log("CTL OR Norrow CTL  prod_wt_id_arr", prod_wt_id_arr[i]);
                            const resultArray = prod_wt_id_arr[i].split("_");
                            //   console.log("resultArray",resultArray);
                            //   console.log("dependant_process_ids_arr",dependant_process_ids_arr);
                            //   console.log("dependant_array",dependant_array);


                            const index = $.inArray(parseInt(resultArray[2]), dependant_process_ids_arr);
                            console.log("index", index);
                            if (index == -1) {
                                totalProdWeight = totalProdWeight + parseFloat($('#' + prod_wt_id_arr[i]).val());
                            }
                        }

                        if (isDependantChecked) {
                            document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = (previous_bal_wt -
                                productionWeight).toFixed(3);
                        } else {
                            console.log("CTL Function balances weight value");
                            document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = (gross_weight_total -
                                totalProdWeight).toFixed(3);
                        }



                    } else {

                    }
                } else {
                    //CSR

                    productionWeight = (weight / width_inward) * (WidthinputGet * qtyinputGet).toFixed(3);
                    document.getElementById(`prod_weight_${selectid}_${dimensionid}`).value = productionWeight.toFixed(3);
                    for (let i = 0; i < prod_wt_id_arr.length; i++) {
                        console.log(prod_wt_id_arr[i]);
                        const resultArray = prod_wt_id_arr[i].split("_");
                        console.log("resultArray", resultArray);
                        console.log("dependant_process_ids_arr", dependant_process_ids_arr);
                        const index = $.inArray(parseInt(resultArray[2]), dependant_process_ids_arr);

                        console.log("index", index);
                        if (index == -1) {
                            totalProdWeight = totalProdWeight + parseFloat($('#' + prod_wt_id_arr[i]).val());
                        }
                    }
                    document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = (gross_weight_total -
                        totalProdWeight).toFixed(3);
                    previous_bal_wt = previous_bal_wt - productionWeight;
                    productionWeight = productionWeight.toFixed(3);
                }
                // const scrapElement = document.getElementById(`scrap_prod_weight_${selectid}_${dimensionid}`);
                // const isScrapChecked = scrapElement ? scrapElement.checked : false;

                // console.log("isscrapChecked", isScrapChecked);

                process_array[`prod_weight_${selectid}_${dimensionid}`] = {
                    WidthinputGet: WidthinputGet,
                    productionWeight: productionWeight,
                    process_id: selectid,
                    dimensionid: dimensionid,
                    "LineId": lineId,
                    dimensionid: dimensionid,
                    width_inward: width_inward,
                    weight: weight,
                    isDependent: isDependantChecked,
                    // isSrap: isScrapChecked,
                    bal_prod_weight: isDependantChecked ?
                        (previous_bal_wt - productionWeight).toFixed(3) : (gross_weight_total - totalProdWeight).toFixed(3)
                };
                let sumDependentProductionWeight = 0;
                let sumIndependentProductionWeight = 0;
                let sumDependentBalProdWeight = 0;
                let sumIndependentBalProdWeight = 0;
                let sumScrapProdWeight = 0;


                // Iterate through process_array
                for (const key in process_array) {
                    if (process_array.hasOwnProperty(key)) {
                        const process = process_array[key];
                        const productionWeight = parseFloat(process.productionWeight) || 0;
                        const selectid = process.process_id;
                        const dimensionid = process.dimensionid;
                        // Get the bal_prod_weight value from the DOM
                        const balProdWeight = parseFloat(process.bal_prod_weight) || 0;


                        if (process.isDependent) {
                            // Add to dependent sum
                            sumDependentProductionWeight += productionWeight;
                            sumDependentBalProdWeight += balProdWeight;

                        } else {
                            // Add to independent sum
                            sumIndependentProductionWeight += productionWeight;
                            sumIndependentBalProdWeight += balProdWeight;

                        }
                        // if (process.isSrap) {
                        //     sumScrapProdWeight += balProdWeight;
                        // }

                    }
                }
                var TotelUsedWeight = sumIndependentProductionWeight - sumDependentBalProdWeight;
                document.getElementById('used_coil').value = TotelUsedWeight.toFixed(3);
                var scapweight = sumDependentBalProdWeight + sumIndependentBalProdWeight;
                const Balancedweght = gross_weight_total - TotelUsedWeight;
                document.getElementById('balanced_coil').value = Balancedweght.toFixed(3);
                // document.getElementById('scrap_coil').value = sumScrapProdWeight.toFixed(3);





                // Calculate the difference
                const differenceDEPINDEProductionweight = sumIndependentProductionWeight - sumDependentProductionWeight;
                const totalBalProdWeight = sumDependentBalProdWeight + sumIndependentBalProdWeight;
                // console.log("Total Production Weight (Dependent):", sumDependentProductionWeight.toFixed(3));
                // console.log("Total Production Weight (Independent):", sumIndependentProductionWeight.toFixed(3));
                // console.log("Difference (Independent - Dependent):", differenceDEPINDEProductionweight.toFixed(3));


                // if(isDependantChecked)
                // {
                //     console.log("isDependantChecked checked");
                //     console.log("sumIndependentProductionWeight",sumIndependentProductionWeight,"sumDependentBalProdWeight",sumDependentBalProdWeight);
                //     const Depbalweight = sumIndependentBalProdWeight - sumDependentBalProdWeight - differenceDEPINDEProductionweight
                //     const  UsedCoil =sumIndependentProductionWeight - sumDependentBalProdWeight;
                //     // // console.log("gross_weight_total",gross_weight_total ,"UsedProWeight",totalProdWeight);
                //     document.getElementById('used_coil').value = UsedCoil.toFixed(3);
                //     const remaningbalweight = gross_weight_total - UsedCoil
                //     document.getElementById('balanced_coil').value = remaningbalweight.toFixed(3);
                // }
                // else
                // {
                //     console.log(" a checked");
                //     const  Balancedweght =gross_weight_total - differenceDEPINDEProductionweight;
                //     document.getElementById('used_coil').value = differenceDEPINDEProductionweight.toFixed(3);
                //     document.getElementById('balanced_coil').value = Balancedweght.toFixed(3);

                // }

            }

            function calculateScrapWeight(scrapcheck) {
                // Get the checked status of the checkbox
                let isScrap = scrapcheck.checked;
                console.log("Is Scrap? ", isScrap);

                // Initialize the sum of scrap product weight
                let sumScrapProdWeight = 0;

                // Only calculate if the checkbox is checked
                if (isScrap) {
                    // Iterate through the process_array
                    for (const key in process_array) {
                        if (process_array.hasOwnProperty(key)) {
                            const process = process_array[key];
                            console.log("Process:", process);

                            // Get the dimension ID and balance product weight
                            const dimensionId = process.dimensionid;
                            const balProdWeight = parseFloat(process.bal_prod_weight) || 0;
                            sumScrapProdWeight += balProdWeight;
                        }
                    }

                    // Log the total scrap product weight
                    console.log("Total Scrap Product Weight:", sumScrapProdWeight.toFixed(3));
                    $('#scrap_coil').val(sumScrapProdWeight.toFixed(3));
                    $('#balanced_coil').val(0.00);


                } else {
                    // Optionally, handle the case when the checkbox is unchecked
                    console.log("Scrap checkbox is unchecked. No weight calculation performed.");
                    $('#scrap_coil').val(0); // Optionally reset to 0
                }
            }
        </script>
    @endsection
