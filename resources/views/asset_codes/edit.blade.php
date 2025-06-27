@extends('layouts.admin')

@section('content')
<div class="container mt-4">
    <h2>Edit Asset Code</h2>

    <form action="{{ route('asset_codes.update', $asset->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>S.No</label>
            <input type="text" name="serial_no" class="form-control" value="{{ $asset->serial_no }}" required>
        </div>
         <div class="mb-3">
    <label for="state">State</label>
    <select id="state" name="state" class="form-control select2" required>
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
            <input type="text" name="item_type" class="form-control" value="{{ $asset->item_type }}">
        </div>

        <div class="mb-3">
            <label>Item Name</label>
            <input type="text" name="item_name" class="form-control" value="{{ $asset->item_name }}">
        </div>

        <div class="mb-3">
            <label>Item Code</label>
            <input type="text" name="item_code" class="form-control" value="{{ $asset->item_code }}">
        </div>

        <div class="mb-3">
            <label>Project</label>
            <input type="text" name="project" class="form-control" value="{{ $asset->project }}">
        </div>

        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="qty" class="form-control" value="{{ $asset->qty }}">
        </div>

        <div class="mb-3">
            <label>Grand Total</label>
            <input type="text" name="grand_total" class="form-control" value="{{ $asset->grand_total }}">
        </div>

        <div class="mb-3">
            <label>Vendor</label>
            <select name="vendor_id" class="form-control">
                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->id }}" {{ $asset->vendor_id == $vendor->id ? 'selected' : '' }}>
                        {{ $vendor->vendor_firm_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Bill No</label>
            <input type="text" name="bill_no" class="form-control" value="{{ $asset->bill_no }}">
        </div>

        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="{{ $asset->date }}">
        </div>

        <div class="mb-3">
            <label>Remark</label>
            <textarea name="remark" class="form-control">{{ $asset->remark }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Asset</button>
    </form>
</div>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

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

document.addEventListener('DOMContentLoaded', function () {
    const savedState = '{{ $asset->state }}';
    const savedType = '{{ $asset->office_type }}';
    const savedName = '{{ $asset->office_name }}';

    const stateSelect = document.getElementById('state');
    const typeSelect = document.getElementById('office_type');
    const nameSelect = document.getElementById('office_name');

    if (savedState) stateSelect.value = savedState;
    if (savedType) typeSelect.value = savedType;

    nameSelect.innerHTML = '<option value="">Select Name</option>';

    if (locationData[savedState] && locationData[savedState][savedType]) {
        locationData[savedState][savedType].forEach(function(name) {
            const selected = name === savedName ? 'selected' : '';
            nameSelect.innerHTML += `<option value="${name}" ${selected}>${name}</option>`;
        });
    }

    // Add custom office name if not in list
    let nameExists = locationData[savedState] && locationData[savedState][savedType] && locationData[savedState][savedType].includes(savedName);
    if (!nameExists && savedName) {
        nameSelect.innerHTML += `<option value="${savedName}" selected>${savedName}</option>`;
    }

    // Re-trigger Select2 to show selected value
    $('#office_name').val(savedName).trigger('change');

    $('.select2').select2({
        tags: true,
        placeholder: "Select or enter value",
        allowClear: true
    });
});

</script>



@endsection
