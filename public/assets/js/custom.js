var totalProdWeight=0;
$(document).ready(function(){
    $('#crr_no').select2({
    placeholder: 'Select CRR No',
    allowClear: true,
    //dropdownAutoWidth: true,
    width: '400px'
  });

});
var processDimensions = [];
var packagingCounters = {};

function addRow(containerId,process_id) {
    // Find the container element
    var processgetid =  process_id;
    // console.log("process_id,containerId",processgetid,containerId);
    var container = document.getElementById(containerId);
    // console.log("container",container);
    // Create a new row element
    console.log("process_id",process_id);
    var newRow = document.createElement('div');
    newRow.className = 'row mb-3';
    // Increment the dimension counter for this process
    // var rowCounter = document.getElementsByClassName('row mb-3').length + 1;
    // console.log("rowCounter",rowCounter);
    var dimensionCounter = container.getElementsByClassName('row mb-3').length + 1;
    console.log("dimensionCounter",dimensionCounter);

    // Check if the process_id already exists in the processDimensions object
    // Find the process object in the processDimensions array
    var processObj = processDimensions.find(obj => obj.process_id === process_id);
    // If the process object does not exist, create a new one
    if (!processObj) {
        processObj = {
            process_id: process_id,
            dimensions: [1]  // Initialize an array for the dimensions
        };
        processDimensions.push(processObj);
    }

    // Add the new dimension counter to the dimensions array of the process
    processObj.dimensions.push(dimensionCounter);
    console.log('Process Dimensions:', processDimensions);
    //packaging detail value
    if (!packagingCounters[process_id])
    {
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
    if (dropdownValue == 4 || dropdownValue == 5)
    {
        lengthInputHTML = `
            <div class="col-2" id="lengthInputDiv_${process_id}">
                    <label> length:</label>
                <input type="text" class="form-control leng-input" id="length_${process_id}_${dimensionCounter}" name="length[${process_id}][]" placeholder="Length" data-index="${process_id}"  onkeyup="calculateProductionWeight(this,${process_id},${dimensionCounter})">
            </div>
        `;
    }
    else if (dropdownValue == 3)
    {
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
        <div class="col-3">
             <label> Production Weight:</label>
            <input type="text" class="form-control prod_wt"  id="prod_weight_${process_id}_${dimensionCounter}" name="prod_weight[${process_id}][]" placeholder="Production Weight" required   value="" data-index="${process_id}">
        </div>
        <div class="col-3">
             <label> bal Prod Weight:</label>
            <input type="text" class="form-control bal_prod_wt"  id="bal_prod_weight_${process_id}_${dimensionCounter}" name="bal_prod_weight[${process_id}][]" placeholder="Production Weight" required   value="" data-index="${process_id}">
        </div>
        <div class="col-3">
             <label style="display:none"> Dep Prod Weight:</label>
            <input type="hidden" class="form-control dep_prod_wt"  id="dep_prod_weight_${process_id}_${dimensionCounter}" name="dep_prod_weight[${process_id}][]" placeholder="Production Weight" required   value="" data-index="${process_id}">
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
        <div class="col-2">
            <button type="button" class="btn btn-danger" onclick="removeRow(this,${process_id},${dimensionCounter});">Remove Diamension</button>
        </div>`;
    // Append the new row to the container
    container.appendChild(newRow);
}
function removeRow(btn, processId, dimensionId) {
    var gross_weight_total =parseFloat($('#gross_weight_total').val()) || 0;
    prod_wt_id_arr = prod_wt_id_arr.filter(fruit => fruit !== `prod_weight_${processId}_${dimensionId}`);
    var totalProdWeight=0;
    for (let i = 0; i < prod_wt_id_arr.length; i++) {
      console.log(prod_wt_id_arr[i]);
      totalProdWeight=totalProdWeight+parseFloat($('#'+prod_wt_id_arr[i]).val());
    }
    var  BalancedProWeight =gross_weight_total - totalProdWeight;
    document.getElementById('used_coil').value = totalProdWeight.toFixed(3);
    document.getElementById('balanced_coil').value = BalancedProWeight;
    const row = btn.closest('.row');
    if (row) {
        row.parentNode.removeChild(row);
        console.log(`Removed row for processId: ${processId}, dimensionId: ${dimensionId}`);
    }

}

function togglePackingDetails(select, counter,dimensionCounter) {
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
    var isPackingDetailsCheckedValue = document.querySelector(`#is_packing_details_${counter}_${dimensionCounter}`).checked;
    var isPackingDetailsChecked = isPackingDetailsCheckedValue ? 1 : 0;
    // console.log("isPackingDetailsChecked", isPackingDetailsCheckedValue);
    // console.log("isPackingDetailsChecked" ,isPackingDetailsChecked);
    if (selectedOption === '4' || selectedOption === '5')
    {
        lenghtDiv.style.display = 'block'; // Show Length input field
    }
    else
    {
        // console.log("lenghtdiv not display");
        lenghtDiv.style.display = 'none'; // Hide Length input field
    }

    if (selectedOption === '4'  && isPackingDetailsChecked !== null && isPackingDetailsChecked === 1) {
        packingDetails.style.display = 'block'; // Show the Packing Details section
        clrDiv.style.display = 'block'; // Show the clr div
        cllDiv.style.display = 'none'; // Hide the cll div
        // lenghtDiv.style.display ='block';

    }else if ( selectedOption === '5' && isPackingDetailsChecked !== null && isPackingDetailsChecked === 1) {
        packingDetails.style.display = 'block'; // Show the Packing Details section
        clrDiv.style.display = 'block'; // Show the clr div
        cllDiv.style.display = 'none'; // Hide the cll div
        // lenghtDiv.style.display ='block';

    }else if (selectedOption === '3'  && isPackingDetailsChecked !== null && isPackingDetailsChecked === 1) {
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
function dimensionempty(select,counter,diamensionid)
{
    var selectedOption = document.querySelector(`#line_id_${counter}`).value;
    var dimensionRow = document.querySelector(`#row_${counter}`);
    // Check if the checkbox is checked
    var isDependantChecked = $(`#is_dependant_${counter}`).is(':checked'); // Adjust the selector based on your actual structure
    var $row = $(`#row_${counter}`);
    if (selectedOption === '3' || selectedOption === '4' || selectedOption === '5')
    {
        // console.log("hello",selectedOption);
        if (!isDependantChecked)
        {
            // console.log("isDependantChecked ")
            document.getElementById(`width${counter}_${diamensionid}`).value = '';
            document.getElementById(`qty_${counter}_${diamensionid}`).value = '';
            document.getElementById(`length_${counter}_${diamensionid}`).value = '';
            document.getElementById(`prod_weight_${counter}_${diamensionid}`).value = '';
        }
        else
        {
            console.log("Checkbox is checked. Fields are not cleared.");
        }
    } else  {
        console.log("Selected option does not match 3, 4, or 5. No fields cleared.");
    }
}

//-*******************Calculation Part Started here *******
var previous_bal_wt=0;
var totalProdWeight=0;
var prod_wt_id_arr=[];
var process_array={};
var dependant_array={};
function calculateProductionWeight(input,selectid,dimensionid)
{
    const isDependantChecked = document.getElementById(`is_dependant_${selectid}`).checked;
    // console.log("isDependantChecked Result" ,isDependantChecked);

    //let isDependantCheckedvalue = document.getElementById(`is_dependant_${Cur_processid}`).value;
    const lineId = document.getElementById(`line_id_${selectid}`).value;
    const width_inward = parseFloat($('#width_inward_1').val()) || 0;
    const weight = parseFloat($('#gross_weight').val()) || 0;
    const WidthinputGet = parseFloat(document.getElementById(`width${selectid}_${dimensionid}`).value) || 0;
    const qtyinputGet = parseFloat(document.getElementById(`qty_${selectid}_${dimensionid}`).value) || 0;
    const gross_weight_total =parseFloat($('#gross_weight_total').val()) || 0;
    const thickness = parseFloat($('#thickness').val()) || 0;
    const material_density = parseFloat($('#material_type_density').val()) || 0;


    const coil_width=parseFloat(document.getElementById('coil_width').value);
        if (WidthinputGet>coil_width)
        {
            $(`#width${selectid}_${dimensionid}`).addClass('is-invalid');
            $(`#err_width${selectid}_${dimensionid}`).css('display','block');
            $(`#err_width${selectid}_${dimensionid}`).html(`<div class="invalid-feedback" style='display:block'>Width should be less than equal to `+coil_width+`</div>`); // Insert error message after the label

        }
        else
        {
            $(`#width${selectid}_${dimensionid}`).removeClass('is-invalid');
            $(`#err_width${selectid}_${dimensionid}`).css('display','none');
            $(`#err_width${selectid}_${dimensionid}`).html( ''); // Insert error message after the label

        }


    console.log("Process Array",process_array);
    const index = $.inArray(`prod_weight_${selectid}_${dimensionid}`, prod_wt_id_arr);
    // console.log("index ",index );
      if (index !== -1)
        {
            prod_wt_id_arr.splice(index, 1);
        }
    prod_wt_id_arr.push(`prod_weight_${selectid}_${dimensionid}`);
    console.log("prod_wt_id_arr",prod_wt_id_arr);

    if(previous_bal_wt==0){
        previous_bal_wt=gross_weight_total;
    }
    if(isDependantChecked){
        var process1=process_array[dependant_array['prod_weight_'+selectid]].WidthinputGet;
        document.getElementById(`width${selectid}_${dimensionid}`).value=process1;
        document.getElementById(`prod_weight_${selectid}_${dimensionid}`).value=0;
        document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value=0;
    }


    if(isDependantChecked && dimensionid==1){
        console.log("isDependantChecked dimensionid",isDependantChecked,dimensionid);
        previous_bal_wt=document.getElementById(dependant_array[`prod_weight_${selectid}`]).value;
        console.log("previous_bal_wt",previous_bal_wt);
    }
    var productionWeight=0;
    totalProdWeight=0;

    if (lineId === '4' || lineId === '5'){
                //CTL

        const lenghtinputGet = parseFloat(document.getElementById(`length_${selectid}_${dimensionid}`).value) || 0;
        const intermediateProduct = thickness * WidthinputGet * lenghtinputGet * material_density;
        let productionWeightperUnit = intermediateProduct / 1000000000;
        productionWeightperUnit = productionWeightperUnit.toFixed(3);
        if (productionWeightperUnit > 0)
        {
            const calQTY = Math.floor(weight / productionWeightperUnit);
            // const productionWeight = (productionWeightperUnit * calQTY).toFixed(3);
             productionWeight = (productionWeightperUnit * qtyinputGet).toFixed(3);
            document.getElementById(`prod_weight_${selectid}_${dimensionid}`).value = productionWeight;

            for (let i = 0; i < prod_wt_id_arr.length; i++) {
              console.log("CTL OR Norrow CTL  prod_wt_id_arr",prod_wt_id_arr[i]);
              const resultArray = prod_wt_id_arr[i].split("_");
              const index = $.inArray(parseInt(resultArray[2]), dependant_process_ids_arr);
                  if (index == -1 ) {
                      totalProdWeight=totalProdWeight+parseFloat($('#'+prod_wt_id_arr[i]).val());
                  }
            }

            if(isDependantChecked){
                document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = (previous_bal_wt-productionWeight).toFixed(3);
            }else{
                document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = (previous_bal_wt-totalProdWeight).toFixed(3);
            }

            previous_bal_wt=previous_bal_wt-productionWeight;
            prev_bal_diff=productionWeight;
            // console.log("calQTYcalQTY",calQTY );
            const packetinput = document.getElementById(`packet_count_${selectid}_${dimensionid}`).value;
            if (packetinput > 0)
            {
                // console.log("Calculated Quantity:", calQTY);
                document.getElementById(`qty_per_packet_${selectid}_${dimensionid}`).value = qtyinputGet;
                const qtyperpacketresult = Math.floor(qtyinputGet / packetinput );
                document.getElementById(`qty_per_packet_${selectid}_${dimensionid}`).value = qtyperpacketresult;
            }
            else
            {
                document.getElementById(`qty_per_packet_${selectid}_${dimensionid}`).value = '';
            }

        }else{

        }
    }else{
        //CSR

        productionWeight = (weight / width_inward) * (WidthinputGet * qtyinputGet).toFixed(3);
        document.getElementById(`prod_weight_${selectid}_${dimensionid}`).value = productionWeight.toFixed(3);
        for (let i = 0; i < prod_wt_id_arr.length; i++) {
              console.log(prod_wt_id_arr[i]);
              const resultArray = prod_wt_id_arr[i].split("_");
              const index = $.inArray(parseInt(resultArray[2]), dependant_process_ids_arr);
                  if (index == -1 ) {
                      totalProdWeight=totalProdWeight+parseFloat($('#'+prod_wt_id_arr[i]).val());
                  }
            }
        document.getElementById(`bal_prod_weight_${selectid}_${dimensionid}`).value = (gross_weight_total-totalProdWeight).toFixed(3);
        previous_bal_wt=previous_bal_wt-productionWeight;
        productionWeight = productionWeight.toFixed(3);
    }
    process_array[`prod_weight_${selectid}_${dimensionid}`]={WidthinputGet:WidthinputGet,productionWeight:productionWeight,process_id:selectid,dimensionid:dimensionid,"LineId":lineId,dimensionid:dimensionid,width_inward:width_inward,weight:weight};

    const  BalancedProWeight =gross_weight_total - totalProdWeight;
    // console.log("gross_weight_total",gross_weight_total ,"UsedProWeight",totalProdWeight);
    document.getElementById('used_coil').value = totalProdWeight.toFixed(3);
    document.getElementById('balanced_coil').value = BalancedProWeight.toFixed(3);

}
var dependant_process_ids_arr=[];
function Isdependent(processid,dimensionid) {
    const isDependantChecked = document.getElementById(`is_dependant_${processid}`).checked;
    if(isDependantChecked){
         $('#line_id_'+processid+' option[value="3"]').hide();
         $(`#width${processid}_${dimensionid}`).prop('readonly', true); // Makes the input readonly
         $(`#width${processid}_${dimensionid}`).prop('disabled', true); // Disables the input
        dependant_process_ids_arr.push(processid);
        console.log("dependant_process_ids_arr",dependant_process_ids_arr);
    }else{
        $(`#width${processid}_${dimensionid}`).prop('readonly', true); // Makes the input readonly
        $(`#width${processid}_${dimensionid}`).prop('disabled', true); // Disables the input
        $('#line_id_'+processid+' option[value="3"]').show();
        const index = $.inArray(processid, dependant_process_ids_arr);
          if (index !== -1) {
            dependant_process_ids_arr.splice(index, 1);
          }
    }

    $(`#processDiv_${processid}_${dimensionid}`).css('display','block');
    var html="<table class='table'><tr><th>Process</th><th>Dimension</th><th>Production Wt</th><th>Select</th></tr>";
    for (let item in process_array) {
        var value=process_array[item];
        console.log(value.LineId);
        var html=html+"<tr><td> Process "+value.process_id+"</td><td> Dimension "+value.dimensionid+"</td><td>"+value.productionWeight+"</td><td><input type='radio' name='dependant_rd' value='"+item+"' onchange='handleSelection(this.value,"+processid+","+dimensionid+")'></td></tr>";
    }
    var html=html+"</table>";
    if(isDependantChecked){
        console.log("isDependantChecked");
        $(`#processDiv_${processid}_${dimensionid}`).html(html);
    }else{
        console.log("Not isDependantChecked");

        $(`#processDiv_${processid}_${dimensionid}`).html("");
    }

}
function handleSelection(selectid,processid,dimensionid)
{
    var process1=process_array[selectid].WidthinputGet;
    console.log("process1",process1);

    document.getElementById(`width${processid}_${dimensionid}`).value=process1;
    document.getElementById(`prod_weight_${processid}_${dimensionid}`).value=0;
    document.getElementById(`bal_prod_weight_${processid}_${dimensionid}`).value=0;
    dependant_array['prod_weight_'+processid]=selectid;
    console.log(dependant_array);
}
function removemainRow(element) {
        var row = element.closest('.coil-details-row');
        row.remove();
}
//-*******************Calculation Part Ended here *******
