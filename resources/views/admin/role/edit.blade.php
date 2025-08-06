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
						<form class="row g-3 needs-validation" action="{{ route('roles.update', $role->id) }}" method="POST" enctype='multipart/form-data' novalidate>
                            @csrf
                            @method('PUT')
                            
                            <div class="col-md-12">
                                <label for="roleName" class="form-label">Role Name</label>
                                <input type="text" class="form-control" id="roleName" name="name" value="{{ $role->name }}" required>
                                <div class="invalid-feedback">
                                    Please provide a role name.
                                </div>
                            </div>
            
                            <style>
                                .head_style {
                                    background: #1b906e;
                                    padding: 10px;
                                    color: white;
                                    font-size: large;
                                    font-weight: 500;
                                    text-align: center;
                                }
                            </style>
            
                            @php
                                $permission_groups = \App\Models\Permission::all()->groupBy('parent');
                                $rolePermissions = $role->permissions->pluck('id')->toArray();
                            @endphp
            
                            @foreach ($permission_groups as $key => $permission_group)
                                <div class="bd-example">
                                    <ul class="list-group">
                                        <li class="head_style list-group-item d-flex justify-content-between">
                                            {{ Str::headline($permission_group[0]['parent']) }}
                                            <div class="form-check form-switch form-check-success">
                                                <input class="form-check-input group-toggle" type="checkbox" data-group-id="group-{{ $key }}">
                                            </div>
                                        </li>
                                        <li class="list-group-item">
                                            <div class="row" id="group-{{ $key }}">
                                                @foreach ($permission_group as $permission)
                                                    <div class="col-lg-3 col-md-3 col-sm-4 col-xs-6">
                                                        <div class="p-2 border d-flex justify-content-between mt-1 mb-2">
                                                            <label class="control-label d-flex">{{ Str::headline($permission->name) }}</label>
                                                            <div class="form-check form-switch form-check-success">
                                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                                                {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                                <br>
                            @endforeach
            
                            <script>
                                document.addEventListener("DOMContentLoaded", function () {
                                    document.querySelectorAll(".group-toggle").forEach(function (headerSwitch) {
                                        headerSwitch.addEventListener("change", function () {
                                            let groupId = this.getAttribute("data-group-id");
                                            let checkboxes = document.querySelectorAll("#" + groupId + " .permission-checkbox");
            
                                            checkboxes.forEach(function (checkbox) {
                                                checkbox.checked = headerSwitch.checked;
                                            });
                                        });
                                    });
                                });
                            </script>
            
                            <div class="col-md-12">
                                <div class="d-md-flex d-grid align-items-center gap-3">
                                    <button type="submit" class="btn btn-primary px-4">Update</button>
                                    <a href="{{ route('role.index') }}" class="btn btn-secondary px-4">Cancel</a>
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