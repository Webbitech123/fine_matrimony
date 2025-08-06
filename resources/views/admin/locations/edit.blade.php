<div class="modal-header">
    <h5 class="modal-title" id="countryModalLabel">Edit Location</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="cityForm" action="{{ route('locations.update', $location->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf

        <!-- Country Dropdown -->
        <div class="mb-3">
            <label for="country" class="form-label">Country</label>
            <select class="form-select" id="country_id" name="country" required>
                <option value="" disabled>Select country</option>
                @php 
                    $countries = App\Models\Country::where('status', 1)->latest()->get();
                @endphp
                @foreach($countries as $value)
                    <option value="{{ $value->id }}" 
                        @if(isset($location) && $location->country_id == $value->id) selected @endif>
                        {{ $value->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- State Dropdown -->
        <div class="mb-3">
            <label for="state" class="form-label">State</label>
            <select class="form-select" id="state_id" name="state" required>
                <option value="" disabled selected>Select state</option>
                @php 
                    $states = App\Models\State::where('status', 1)->latest()->get();
                @endphp
                @foreach($states as $state)
                    <option value="{{ $state->id }}" 
                        @if($location->state_id == $state->id) selected @endif>
                        {{ $state->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <!-- City Dropdown (Dynamically loaded) -->
        <div class="mb-3">
            <label for="city" class="form-label">City</label>
            <select class="form-select" id="city_id" name="city" required>
                <option value="" disabled selected>Select city</option>
                @php 
                    $cities = App\Models\City::where('status', 1)->latest()->get();
                @endphp
                @foreach($cities as $city)
                    <option value="{{ $city->id }}" 
                        @if($location->city_id == $city->id) selected @endif>
                        {{ $city->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-3">
            <label for="location" class="form-label">Location</label>
            <input type="text" class="form-control" id="location" name="name" 
                placeholder="Enter location name" 
                value="{{ old('location', $location->name ?? '') }}" 
                required>
        </div>
        
        <div class="mb-3">
            <label for="pincode" class="form-label">Pincode</label>
            <input type="text" class="form-control" id="pincode" name="pincode" 
                placeholder="Enter pincode" 
                value="{{ old('pincode', $location->pincode ?? '') }}" 
                required>
        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>




<script>
$(document).ready(function() {
    // Load states when a country is selected
    $('#country_id').on('change', function() {
        var countryId = $(this).val();
        if (countryId) {
            $.ajax({
                url: "{{ url('/get-states') }}/" + countryId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#state_id').empty().append('<option value="" disabled selected>Select state</option>');
                    $.each(data, function(key, value) {
                        $('#state_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                    $('#city_id').empty().append('<option value="" disabled selected>Select city</option>');
                }
            });
        } else {
            $('#state_id, #city_id').empty().append('<option value="" disabled selected>Select state</option>');
        }
    });

    // Load cities when a state is selected
    $('#state_id').on('change', function() {
        var stateId = $(this).val();
        if (stateId) {
            $.ajax({
                url: "{{ url('/get-cities') }}/" + stateId,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#city_id').empty().append('<option value="" disabled selected>Select city</option>');
                    $.each(data, function(key, value) {
                        $('#city_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        } else {
            $('#city_id').empty().append('<option value="" disabled selected>Select city</option>');
        }
    });
});
</script>