@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
					<div class="card-header px-4 py-3">
						<h5 class="mb-0">Add New User</h5>
					</div>
					<div class="card-body p-4">
					    
					    @if (session('success'))
                        <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
                        @endif @if (session('danger'))
                        <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
                        @endif
    
                        <script>
                            setTimeout(function() {
                                $('#successMessage').fadeOut('slow');
                            }, 5000);
    
                            setTimeout(function() {
                                $('#dangerMessage').fadeOut('slow');
                            }, 5000);
                        </script>
                        
						<form class="row g-3 needs-validation" action="{{ route('admin.create.user') }}" method="POST" enctype='multipart/form-data' novalidate>
						    @csrf
							<div class="col-md-6">
								<label class="form-label">Profile For</label>
                                <select name="profile_for" id="profile_for" class="form-control" required>
                                    <option value="">Select Profile For</option>
                                    @php $profile_for = App\Models\ProfileFor::get(); @endphp
                                    @if($profile_for)
                                        @foreach($profile_for as $key=>$value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
								<div class="invalid-feedback">
									Please select.
								  </div>
							</div>
							<div class="col-md-6">
								<label class="form-label">Name </label>
                                <input type="text" name="name" id="name" placeholder="Enter Your Name" class="form-control" required>
								<div class="invalid-feedback">
									Please provide name.
								  </div>
							</div>
							<div class="col-md-6">
                                <label class="form-label">Gender </label>
                                <select name="gender" id="gender" class="form-control" required>
                                    <option value="">--Select Gender--</option>
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                                <div class="invalid-feedback">
                                    Please provide a gender.
                                </div>
                            </div>
                            
							<div class="col-md-6">
								<label class="form-label">DOB </label>
                                <input name="dob" id="dob" placeholder="Date of Birth" type="date" class="form-control" required>
								<div class="invalid-feedback">
									Please provide Date of birth.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Mobile Number </label>
                                    <input type="text" name="phone" id="phone" placeholder="Enter Mobile Number" min="1000000000" max="9999999999"  oninput="this.value = this.value.slice(0, 10)" class="form-control" required>
								<div class="invalid-feedback">
									Please provide mobile number.
								 </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Email Address</label>
                                <input type="email" name="email" id="email" placeholder="Email Address" class="form-control" required>
								<div class="invalid-feedback">
									Please provide Email.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Religion </label>
                                <select name="religion" id="religion" aria-required="true" class="form-control" required>
                                    <option value="">--Select Religion--</option>
                                    @php $religion = App\Models\Religion::get(); @endphp
                                    @if($religion)
                                        @foreach($religion as $key=>$value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
								<div class="invalid-feedback">
									Please provide religion.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Caste <span> * </span></label>
                                <select name="caste" id="caste" class="form-control" required>
                                    <option value="">--Select Caste--</option>
                                    
                                    
                                </select>
								<div class="invalid-feedback">
									Please provide caste.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">SubCaste</label>
                                <select name="sub_caste" id="sub_caste" class="form-control" required>
                                    <option value="">--Select SubCaste--</option>
                                    
                                    
                                </select>
								<div class="invalid-feedback">
									Please provide subcaste.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Country</label>
                                <select id="country" name="country" class="form-control" required>
                                    <option value="">--Select Country--</option>
                                    @php $countries = App\Models\Country::where('status', 1)->get(); @endphp
                                    @foreach($countries as $country)
                                        <option value="{{ $country->id }}" {{ old('country') == $country->id ? 'selected' : '' }}>{{ $country->name }}</option>
                                    @endforeach
                                </select>
								<div class="invalid-feedback">
									Please provide country.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">State </label>
                                <select id="state" name="state" class="form-control" required>
                                    <option value="">--Select State--</option>
                                    
                                </select>
								<div class="invalid-feedback">
									Please provide state.
								 </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">City</label>
                                <select id="city" name="city" class="form-control" required>
                                    <option value="">--Select City--</option>
                                    
                                </select>
								<div class="invalid-feedback">
									Please provide city.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Location</label>
                                <select id="location" name="location" class="form-control" required>
                                    <option value="">--Select Location--</option>
                                    
                                </select>
								<div class="invalid-feedback">
									Please provide location.
								  </div>
							</div>
							
							<div class="col-md-6">
								<label class="form-label">Pincode </label>
                                <input type="text" id="pincode" name="pincode" class="form-control" readonly class="form-control" required>
								<div class="invalid-feedback">
									Please provide name.
								  </div>
							</div>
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

<script>
$(document).ready(function () {
    // Fetch Castes based on Religion
    $('select[name="religion"]').on('change', function () {
        var religionId = $(this).val();
        if (religionId) {
            $.ajax({
                url: "{{ route('get.castes') }}",
                type: "POST",
                data: {
                    religion_id: religionId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    $('select[name="caste"]').empty().append('<option value="">--Select Caste--</option>');
                    $.each(data, function (key, value) {
                        $('select[name="caste"]').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        } else {
            $('select[name="caste"]').empty().append('<option value="">--Select Caste--</option>');
            $('select[name="sub_caste"]').empty().append('<option value="">--Select SubCaste--</option>');
        }
    });

    // Fetch SubCastes based on Caste
    $('select[name="caste"]').on('change', function () {
        var casteId = $(this).val();
        if (casteId) {
            $.ajax({
                url: "{{ route('get.subcastes') }}",
                type: "POST",
                data: {
                    caste_id: casteId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    $('select[name="sub_caste"]').empty().append('<option value="">--Select SubCaste--</option>');
                    $.each(data, function (key, value) {
                        $('select[name="sub_caste"]').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        } else {
            $('select[name="sub_caste"]').empty().append('<option value="">--Select SubCaste--</option>');
        }
    });
});
</script>

@endsection