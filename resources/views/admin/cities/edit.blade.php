<div class="modal-header">
    <h5 class="modal-title" id="countryModalLabel">Edit City</h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="countryForm" action="{{ route('cities.update', $city->id) }}" method="POST">
    <div class="modal-body">
        <input name="_method" type="hidden" value="PATCH">
        @csrf
        <div class="mb-3">
            <label for="country" class="form-label">Country</label>
            <select class="form-select" id="country_id" name="country" required>
                <option value="" disabled>Select country</option>
                @php 
                    $countries = App\Models\Country::where('status', 1)->latest()->get();
                @endphp
                @foreach($countries as $value)
                    <option value="{{ $value->id }}" 
                        @if(isset($city) && $city->country_id == $value->id) selected @endif>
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
                @if(isset($states))
                    @foreach($states as $state)
                        <option value="{{ $state->id }}" 
                            @if($city->state_id == $state->id) selected @endif>
                            {{ $state->name }}
                        </option>
                    @endforeach
                @endif
            </select>
        </div>
        
        <div class="mb-3">
            <label for="city" class="form-label">city</label>
            <input type="text" class="form-control" id="city" name="city" value="{{ $city->name }}" placeholder="Enter city name">
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select class="form-select" id="status" name="status">
                <option value="" disabled selected>Select status</option>
                <option value="1" {{ $city->status == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ $city->status == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>



<script>
    $(document).ready(function() {
        $('#country_id').on('change', function() {
            var countryId = $(this).val();
            if (countryId) {
                // Manually construct the URL for the AJAX request
                $.ajax({
                    url: "{{ url('/get-states') }}/" + countryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#state_id').empty(); // Clear previous options
                        $('#state_id').append('<option value="" disabled selected>Select state</option>');
                        $.each(data, function(key, value) {
                            $('#state_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#state_id').empty();
                $('#state_id').append('<option value="" disabled selected>Select state</option>');
            }
        });
    });
</script>