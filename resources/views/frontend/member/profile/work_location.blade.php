<div class="verify-basic">
    <form action="{{ route('member.work_location_update', $member->id) }}" method="POST" id="workLocationInfoForm">
        @csrf
        <div class="verify-basic-set">
            <div>
                <h3>Work Location</h3></br>
            </div>
            <div class="btn-box">
                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
            </div>
        </div>
        @php
            $present_address = \App\Models\Address::where('type', 'present')->where('user_id', $member->id)->first();
            $present_country_id = $present_address->country_id ?? "";
            $present_state_id = $present_address->state_id ?? "";
            $present_city_id = $present_address->city_id ?? "";
        @endphp
        <div class="row">
            <!-- Country Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="present_country_id"><i class="fa fa-globe"></i> Country</label>
                    <select id="present_country_id" name="country" class="form-control" aria-required="true" required>
                        <option value="">--Select Country--</option>
                        @php
                            $countries = App\Models\Country::where('status', 1)->get();
                        @endphp
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                {{ $country->id == $present_country_id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
    
            <!-- State Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="present_state_id"><i class="fa fa-map-marker"></i> State</label>
                    <select id="present_state_id" name="state" class="form-control" aria-required="true" required>
                        <option value="">--Select State--</option>
                        <!-- Populated dynamically -->
                    </select>
                </div>
            </div>
    
            <!-- City Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="present_city_id"><i class="fa fa-city"></i> City</label>
                    <select id="present_city_id" name="city" class="form-control" aria-required="true" required>
                        <option value="">--Select City--</option>
                        <!-- Populated dynamically -->
                    </select>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateStates(countryId, selectedStateId = null) {
            if (countryId) {
                $.ajax({
                    url: `${baseUrl}/get-all-states/${countryId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#present_state_id').empty().append('<option value="">--Select State--</option>');
                        $.each(data, function (key, value) {
                            $('#present_state_id').append(`<option value="${value.id}" ${value.id == selectedStateId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateCities(stateId, selectedCityId = null) {
            if (stateId) {
                $.ajax({
                    url: `${baseUrl}/get-all-cities/${stateId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#present_city_id').empty().append('<option value="">--Select City--</option>');
                        $.each(data, function (key, value) {
                            $('#present_city_id').append(`<option value="${value.id}" ${value.id == selectedCityId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate states, cities, and locations on page load if pre-selected
        populateStates('{{ $present_country_id }}', '{{ $present_state_id }}');
        populateCities('{{ $present_state_id }}', '{{ $present_city_id }}');

        // Country change
        $('#present_country_id').change(function () {
            populateStates($(this).val());
        });

        // State change
        $('#present_state_id').change(function () {
            populateCities($(this).val());
        });
    });
</script>
