<div class="verify-basic">
    <form action="{{ route('member.family_location_update', $member->id) }}" method="POST" id="familyLocationInfoForm">
    @csrf
    <div class="verify-basic-set">
        <div>
            <h3>Family Location</h3>
            <!--<p>Brief outline of location information</p>--></br>
        </div>
        <div class="btn-box">
            <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
        </div>
    </div>
    @php
        $permanent_address = \App\Models\Address::where('type', 'permanent')->where('user_id', $member->id)->first();
        $permanent_country_id = $permanent_address->country_id ?? "";
        $permanent_state_id = $permanent_address->state_id ?? "";
        $permanent_city_id = $permanent_address->city_id ?? "";
        $permanent_location_id = $permanent_address->location_id ?? "";
        $permanent_pincode = $permanent_address->pincode ?? "";
    @endphp
    
        <div class="row">
            <!-- Country Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="permanent_country_id"><i class="fa fa-globe"></i> Country</label>
                    <select id="permanent_country_id" name="country" class="form-control" aria-required="true" required>
                        <option value="">--Select Country--</option>
                        @php
                            $countries = App\Models\Country::where('status', 1)->get();
                        @endphp
                        @foreach ($countries as $country)
                            <option value="{{ $country->id }}"
                                {{ $country->id == $permanent_country_id ? 'selected' : '' }}>
                                {{ $country->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
    
            <!-- State Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="permanent_state_id"><i class="fa fa-map-marker"></i> State</label>
                    <select id="permanent_state_id" name="state" class="form-control" aria-required="true" required>
                        <option value="">--Select State--</option>
                        <!-- Populated dynamically -->
                    </select>
                </div>
            </div>
    
            <!-- City Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="permanent_city_id"><i class="fa fa-city"></i> City</label>
                    <select id="permanent_city_id" name="city" class="form-control" aria-required="true" required>
                        <option value="">--Select City--</option>
                        <!-- Populated dynamically -->
                    </select>
                </div>
            </div>
    
            <!-- Location Select Option -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="permanent_location_id"><i class="fa fa-map"></i> Location</label>
                    <select id="permanent_location_id" name="location" class="form-control" aria-required="true" required>
                        <option value="">--Select Location--</option>
                        <!-- Populated dynamically -->
                    </select>
                </div>
            </div>
    
            <!-- Pincode Input -->
            <div class="col-lg-6">
                <div class="form-group">
                    <label for="permanent_pincode"><i class="fa fa-mail-bulk"></i> Pincode</label>
                    <input type="text" id="permanent_pincode" name="pincode" class="form-control"
                        value="{{ $permanent_pincode }}" placeholder="Enter Pincode">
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
                        $('#permanent_state_id').empty().append('<option value="">--Select State--</option>');
                        $.each(data, function (key, value) {
                            $('#permanent_state_id').append(`<option value="${value.id}" ${value.id == selectedStateId ? 'selected' : ''}>${value.name}</option>`);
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
                        $('#permanent_city_id').empty().append('<option value="">--Select City--</option>');
                        $.each(data, function (key, value) {
                            $('#permanent_city_id').append(`<option value="${value.id}" ${value.id == selectedCityId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateLocations(cityId, selectedLocationId = null) {
            if (cityId) {
                $.ajax({
                    url: `${baseUrl}/get-all-locations/${cityId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#permanent_location_id').empty().append('<option value="">--Select Location--</option>');
                        $.each(data, function (key, value) {
                            $('#permanent_location_id').append(`<option value="${value.id}" ${value.id == selectedLocationId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate states, cities, and locations on page load if pre-selected
        populateStates('{{ $permanent_country_id }}', '{{ $permanent_state_id }}');
        populateCities('{{ $permanent_state_id }}', '{{ $permanent_city_id }}');
        populateLocations('{{ $permanent_city_id }}', '{{ $permanent_location_id }}');

        // Country change
        $('#permanent_country_id').change(function () {
            populateStates($(this).val());
        });

        // State change
        $('#permanent_state_id').change(function () {
            populateCities($(this).val());
        });

        // City change
        $('#permanent_city_id').change(function () {
            populateLocations($(this).val());
        });
    });
</script>


