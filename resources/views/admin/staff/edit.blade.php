@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
					<div class="card-header px-4 py-3">
						<h5 class="mb-0">Edit Package</h5>
					</div>
					<div class="card-body p-4">
						<form class="row g-3 needs-validation" action="{{ route('staffs.update', $staff->id) }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT') 
                            <input type="hidden" name="staff_id" value="{{ $staff->id }}">
                            <div class="col-md-6">
                                <label for="bsValidation1" class="form-label">Staff Role</label>
                                <select class="form-control" id="bsValidation1" name="role" required>
                                    @php 
                                        $roles = App\Models\Role::latest()->get(); 
                                        $defaultRoleId = $roles->first()->id ?? null; 
                                    @endphp
                                    <option value="" disabled {{ $staff->role_id ? '' : 'selected' }}>Select a Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" 
                                            {{ $staff->role_id == $role->id ? 'selected' : ($staff->role_id ? '' : ($role->id == $defaultRoleId ? 'selected' : '')) }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">
                                    Please select a role.
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="bsValidation1" class="form-label">Name</label>
                                <input type="text" class="form-control" id="bsValidation1" name="name" value="{{ $staff->name }}" placeholder="John" required>
                                <div class="invalid-feedback">
                                    Please provide a staff name.
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="bsValidation1" class="form-label">Email</label>
                                <input type="text" class="form-control" id="bsValidation1" name="email" value="{{ $staff->email }}" placeholder="john@gmail.com" required>
                                <div class="invalid-feedback">
                                    Please provide staff email
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="bsValidation1" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="bsValidation1" name="phone" value="{{ $staff->phone }}" placeholder="987654321" required>
                                <div class="invalid-feedback">
                                    Please provide staff phone number
                                </div>
                            </div>
                        
                            <div class="col-md-6">
                                <label for="bsValidation3" class="form-label">Photo</label>
                                <input type="file" class="form-control" id="bsValidation3" name="image">
                                @if($staff->photo)
                                    <img src="{{ url('profile_images/' . $staff->photo) }}" alt="Current profile Image" style="max-width: 100px; margin-top: 10px;">
                                @endif
                                <div class="invalid-feedback">
                                    Please choose an image.
                                </div>
                            </div>
                            @php $staff_address = App\Models\Address::where('user_type','staff')->where('user_id',$staff->id)->first(); @endphp
                            <div class="col-md-6">
								<label for="bsValidation4" class="form-label">Country</label>
								<select id="country" name="country" id="bsValidation4" aria-required="true" class="form-control" required>
                                    <option value="">--Select Country--</option>
                                    @php $countries = App\Models\Country::where('status', 1)->get(); @endphp
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}" {{ $staff_address->country_id == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                    @endforeach
                                </select>
								<div class="invalid-feedback">
									Please select country.
								 </div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">State</label>
								<select id="state" name="state" aria-required="true" class="form-control" required>
                                    <option value="">--Select State--</option>
                                    @if($staff_address->country_id)
                                        @php
                                            $states = App\Models\State::where('country_id', $staff_address->country_id)->get();
                                        @endphp
                                        @foreach($states as $state)
                                            <option value="{{ $state->id }}" {{ $staff_address->state_id == $state->id ? 'selected' : '' }}>{{ $state->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
								<div class="invalid-feedback">
									Please select state.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">City</label>
								<select id="city" name="city" aria-required="true" class="form-control" required>
                                    <option value="">--Select City--</option>
                                    @if($staff_address->state_id)
                                        @php
                                            $cities = App\Models\City::where('state_id', $staff_address->state_id)->get();
                                        @endphp
                                        @foreach($cities as $city)
                                            <option value="{{ $city->id }}" {{ $staff_address->city_id == $city->id ? 'selected' : '' }}>{{ $city->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
								<div class="invalid-feedback">
									Please select city.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Location</label>
								<select id="location" name="location" aria-required="true" class="form-control" required>
                                    <option value="">--Select Location--</option>
                                    @if($staff_address->city_id)
                                        @php
                                            $locations = App\Models\Location::where('city_id', $staff_address->city_id)->get();
                                        @endphp
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}" {{ $staff_address->location_id == $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
								<div class="invalid-feedback">
									Please select location.
								</div>
							</div>
							<div class="col-md-6">
								<label for="bsValidation5" class="form-label">Pincode</label>
								<input type="text" id="pincode" name="pincode" class="form-control" value="{{ $staff_address->pincode }}" readonly  required>
								<div class="invalid-feedback">
									Please provide pincode.
								</div>
							</div>
                        
                            <!-- Submit Button -->
                            <div class="col-md-12">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <button type="submit" class="btn btn-primary px-4">Submit</button>
                                </div>
                            </div>
                        </form>
					</div>
				</div>
			</div>
		</div>
		<!--end row-->
	</div>
</div>
<!--end page wrapper -->

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="<?php echo url(''); ?>/dashboard/assets/plugins/validation/jquery.validate.min.js"></script>
<script src="<?php echo url(''); ?>/dashboard/assets/plugins/validation/validation-script.js"></script>
<script>
	// Example starter JavaScript for disabling form submissions if there are invalid fields
		(function () {
		  'use strict'

		  // Fetch all the forms we want to apply custom Bootstrap validation styles to
		  var forms = document.querySelectorAll('.needs-validation')

		  // Loop over them and prevent submission
		  Array.prototype.slice.call(forms)
			.forEach(function (form) {
			  form.addEventListener('submit', function (event) {
				if (!form.checkValidity()) {
				  event.preventDefault()
				  event.stopPropagation()
				}

				form.classList.add('was-validated')
			  }, false)
			})
		})()
</script>


<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}"; // Get the base URL dynamically
    
        // Fetch States Based on Country
        $('#country').change(function () {
            let countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: `${baseUrl}/get-all-states/${countryId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#state').empty().append('<option value="">--Select State--</option>');
                        $('#city').empty().append('<option value="">--Select City--</option>');
                        $('#location').empty().append('<option value="">--Select Location--</option>');
                        $('#pincode').val('');
                        $.each(data, function (key, value) {
                            $('#state').append(`<option value="${value.id}">${value.name}</option>`);
                        });
                    },
                });
            } else {
                $('#state').empty().append('<option value="">--Select State--</option>');
                $('#city').empty().append('<option value="">--Select City--</option>');
                $('#location').empty().append('<option value="">--Select Location--</option>');
                $('#pincode').val('');
            }
        });
    
        // Fetch Cities Based on State
        $('#state').change(function () {
            let stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: `${baseUrl}/get-all-cities/${stateId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#city').empty().append('<option value="">--Select City--</option>');
                        $('#location').empty().append('<option value="">--Select Location--</option>');
                        $('#pincode').val('');
                        $.each(data, function (key, value) {
                            $('#city').append(`<option value="${value.id}">${value.name}</option>`);
                        });
                    },
                });
            } else {
                $('#city').empty().append('<option value="">--Select City--</option>');
                $('#location').empty().append('<option value="">--Select Location--</option>');
                $('#pincode').val('');
            }
        });
    
        // Fetch Locations Based on City
        $('#city').change(function () {
            let cityId = $(this).val();
            if (cityId) {
                $.ajax({
                    url: `${baseUrl}/get-all-locations/${cityId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#location').empty().append('<option value="">--Select Location--</option>');
                        $('#pincode').val('');
                        $.each(data, function (key, value) {
                            $('#location').append(`<option value="${value.id}">${value.name}</option>`);
                        });
                    },
                });
            } else {
                $('#location').empty().append('<option value="">--Select Location--</option>');
                $('#pincode').val('');
            }
        });
    
        // Fetch Pincode Based on Location
        $('#location').change(function () {
            let locationId = $(this).val();
            if (locationId) {
                $.ajax({
                    url: `${baseUrl}/get-location-pincode/${locationId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#pincode').val(data.pincode);
                    },
                });
            } else {
                $('#pincode').val('');
            }
        });
    });
</script>

@endsection