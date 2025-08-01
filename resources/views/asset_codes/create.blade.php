@extends('layouts.admin')

@section('content')
<h2>Asset Code Registration</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<div class="alert alert-success">
        {{ session('success') }}
    </div>

<form action="{{ route('asset_codes.store') }}" method="POST">
    @csrf
      
    <div class="mb-3">
        <label>S. No</label>
        <input type="text" class="form-control" value="Auto" disabled>
    </div>
    <div class="mb-3">
    <label for="state">State</label>
    <select id="state" name="state" class="form-control select2 " required>
        <option value="">Select State</option>
        <option value="MP">Madhya Pradesh</option>
        <option value="MH">Maharashtra</option>
        <option value="OD">Odisha</option>
        <option value="UP">Uttar Pradesh</option>
        <option value="CG">Chhattisgarh</option>
        <option value="JH">Jharkhand</option>
        <option value="BR">Bihar</option>
    </select>
</div>

<div class="mb-3">
    <label for="office_type">Office Type</label>
    <select id="office_type" name="office_type" class="form-control select2" required>
        <option value="">Select Office Type</option>
        <option value="fco">FCO</option>
        <option value="to">TO</option>
        <option value="fpo">FPO</option>
        <option value="pmu">PMU</option>
        <option value="ho">HO</option>
        
        <option value="other">Other</option>
    </select>
</div>

<div class="mb-3">
    <label for="office_name">Name</label>
    <select id="office_name" name="office_name" class="form-control select2" required>
        <option value="">Select Name</option>
    </select>
</div>



   


    <div class="mb-3">
        <label>Item Type</label>
        <input type="text" name="item_type" class="form-control">
    </div>
    <div class="mb-3">
        <label>Item Name</label>
        <input type="text" name="item_name" class="form-control">
    </div>
    <div class="mb-3">
        <label>Item Code</label>
        <input type="text" name="item_code" class="form-control">
    </div>
    <div class="mb-3">
        <label>Project</label>
        <input type="text" name="project_id" class="form-control">
    </div>
    <div class="mb-3">
        <label>Qty</label>
        <input type="number" name="qty" id ="qty"  class="form-control">
    </div>

    <div class="mb-3">
    <label for="unit_cost" class="form-label">Unit Cost</label>
    <input type="number" step="0.01" name="unit_cost" id="unit_cost" class="form-control" required>
</div>
    <div class="mb-3">
    <label for="g_total" class="form-label">Grand Total</label>
    <input type="number" step="0.01" name="g_total" id="g_total" class="form-control" readonly required>
</div>
    <div class="mb-3">
        <label>Vendor</label>
        <select name="vendor_id" class="form-select">
            @foreach($vendors as $vendor)
                <option value="{{ $vendor->id }}">{{ $vendor->vendor_firm_name ??'N/A' }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Bill No</label>
        <input type="text" name="bill_no" class="form-control">
    </div>
    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control">
    </div>
    <div class="mb-3">
        <label>Remark</label>
        <textarea name="remark" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>

<script>
const locationData = {
    MP: {
        fco: ['FCO-Mandla', 'FCO-Shahdol', 'FCO Kotma', 'FCO-Sidhi', 'Direct Reporting to PO', 'FCO Betul', 'FCO Kukshi','FCO-Jobat', 'FCO-Ranapur', 'FCO-Rajpur', 'FCO-Ratlam'],
        to: ['TO-Podi','TO-Bichiya','TO-Mehedwani','TO-Shahpura','TO Raipura','TO-Sohagpur','TO-Jaisinghnagar','TO-Karkeli','TO-Nowrozabad', 'TO-Kotma','TO-Amadand','TO-Amdari 1 (Pushprajgarh)','TO-Jaithari','TO-Sidhi','TO-Papodh', 'TO-Atarikhejda (Gyaraspur)','TO-Nowgaon','TO-Bijawar','TO-Betul','TO- Shahpur','TO-Kukshi','TO-Dahi','TO-Nanpur','TO-Jobat','TO-Bhabhra','TO-Bori' ,'TO-Sondwa','TO-Pavi Jetpur','TO-Ranapur','TO-Pitol','TO-Rama (Para)','TO-Petlawad','TO-Rawti','TO-Kakanwani','TO-Rajpur','TO-Ojhar','TO-Sendhwa','TO-Pati','TO-Thikri (Baruafatak)','TO-Bajna','TO_Chintaman','TO-Khachrod'],       
         
        pmu: ['PMU Indore'],
        
    },
    MH: {
        fco: ['Direct Reporting to PO'],
        to: ['TO-Chalisgaon','TO-Shirur (Beed)','TO-Raimoha'],
        fpo: ['Raver FPO Location']
        
    },
    OD: {
        fco: ['FCO-Bhawanipatna (Kalahandi)'],
        to: ['TO-Narla','TO-Bhawanipatna','TO-Kesinga','TO-Lanjigarh','TO-Muniguda'],
        fpo: ['Sambalpur FPO'],
        pmu: ['PMU - Bhubaneshwar']
    },
    UP: {
        fco: ['Direct reporting to CISSPO at HO'],
        to: ['TO-Naraini FPO Location','TO-Karera (FPO location)','TO-Joura (Morena)-FPO location'],
        fpo: ['Jagner FPO Location','Khairgarh FPO Location','Saiyan FPO Location','Fatepurseekri FPO Location','Banda (Jaspura)','Manikpur FPO Location']
    },
    CG: {
        fco: ['FCO-Ambikapur'],
        to: ['TO-Batauli','TO-Sitapur','TO-Baikunthpur','TO-Bastar']
    },
    JH: {
        fco: ['FCO-Jamtara','Direct reporting to HO','FCO-Pakur','FCO-Barhait'],
        to: ['TO-Jamtara','TO-Fatehpur','TO-Kundohit', 'TO-Ghaghra','TO-Ghaghra','TO-Pakur','TO-Hiranpur','TO-Littipada','TO-Chainpur (Shahpur)'],
        pmu: ['PMU Ranchi'],
        fpo:['Sarhait FPO ','Jharmundi FPO Location','Gopikandar FPO Location','Sonua FPO Location','Tonto FPO Location','Jhinkpani FPO Location','Meral (Gorwa)FPO Location','Manjian FPO Location','Panki FPO Location','Ramgarh FPO Location','Pathna FPO Location']
    },
    BR: {
        fco: ['Direct reporting to CISSPO unit- JH & BH'],
        to: ['TO- Chakai (HQ FPO Off.)','TO- Jhajha','TO- Samastipur (Kalyanpur FPO Location)'],
        fpo: ['Warsinagar FPO Location','Khanpur FPO Location','RoseraKalyanpur FPO Location','Maithani FPO Location','Mansurchak FPO Location','Bachwara FPO Location'],
        
   }
};



 

function updateOfficeNames() {
    const state = document.getElementById('state').value;
    const type = document.getElementById('office_type').value;
    const nameSelect = document.getElementById('office_name');

    nameSelect.innerHTML = '<option value="">Select Name</option>';

    if (locationData[state] && locationData[state][type]) {
        locationData[state][type].forEach(name => {
            nameSelect.innerHTML += `<option value="${name}">${name}</option>`;
        });
    }
}
document.addEventListener('DOMContentLoaded', function () {
    document.getElementById('state').addEventListener('change', updateOfficeNames);
    document.getElementById('office_type').addEventListener('change', updateOfficeNames);
    updateOfficeNames(); // Ensures dropdown is populated if editing
});





        const qtyInput = document.getElementById('qty');
        const unitCostInput = document.getElementById('unit_cost');
        const gTotalInput = document.getElementById('g_total');

        function calculateTotal() {
            const qty = parseFloat(qtyInput.value) || 0;
            const unitCost = parseFloat(unitCostInput.value) || 0;
            const total = qty * unitCost;
            gTotalInput.value = total.toFixed(2);
        }

        qtyInput.addEventListener('input', calculateTotal);
        unitCostInput.addEventListener('input', calculateTotal);
    


    $(document).ready(function() {
        $('.select2').select2({
            tags: true,        // Allow custom entry
            placeholder: "Select or enter value",
            allowClear: true   // Optional: add a clear (×) button
        });
    });

</script>

@endsection
