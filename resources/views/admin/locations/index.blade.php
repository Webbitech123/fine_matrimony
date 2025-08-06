@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<h6 class="mb-0 text-uppercase">Location List</h6>
			<div class="ms-auto">
				<!--<div class="btn-group">
					<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#countryModal">Add Country</button>
				</div>-->
			</div>
		</div>
		<!--end breadcrumb-->
		<!--<h6 class="mb-0 text-uppercase">DataTable Example</h6>-->
		<hr/>
		
		@if(session('success'))
        <div id="success" class="alert alert-success">
            {{ session('success') }}
        </div>
        
        <script>
            setTimeout(function () {
                $("#success").fadeOut("fast");
            }, 5000);
        </script>
        @endif
		
		<div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%" border="1">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>State</th>
                                        <th>City</th>
                                        <th>Location</th>
                                        <th>Pincode</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($location && $location->isNotEmpty())
                                        @foreach($location as $key=>$value)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $value->state->name ?? '' }}</td>
                                                <td>{{ $value->city->name ?? '' }}</td>
                                                <td>{{ $value->name }}</td>
                                                <td>{{ $value->pincode }}</td>
                                                <td>
                                                    <a class="btn btn-outline-warning" onclick="edit_modal('{{ route('locations.edit', encrypt($value->id) )}}')" title="Edit">
                                                        <i class="fadeIn animated bx bx-pencil me-0"></i>
                                                    </a>
                                                    <a class="btn btn-outline-danger confirm-delete" data-href="{{route('locations.destroy', $value->id)}}" title="Delete">
                                                        <i class="fadeIn animated bx bx-trash me-0"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <form id="cityForm" method="POST" action="{{ route('locations.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="country" class="form-label">Country</label>
                                <select class="form-select" id="country" name="country" required>
                                    <option value="" disabled selected>Select country</option>
                                    @php $countries = App\Models\Country::latest()->get(); @endphp
                                    @foreach($countries as $value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="state" class="form-label">State</label>
                                <select class="form-select" id="state" name="state" required>
                                    <option value="" disabled selected>Select state</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="city" class="form-label">City</label>
                                <select class="form-select" id="city" name="city" required>
                                    <option value="" disabled selected>Select city</option>
                                </select>
                            </div>
                        
                            <div class="mb-3">
                                <label for="city" class="form-label">Location</label>
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter loaction name" required>
                            </div>
                        
                            <div class="mb-3">
                                <label for="city" class="form-label">Pincode</label>
                                <input type="text" class="form-control" id="pincode" name="pincode" placeholder="Enter pincode" required>
                            </div>
                            
                            <div class="mb-3">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
	</div>
</div>
<!--end page wrapper -->

@include('admin.modals.city.create_edit_modal')
@include('admin.modals.city.delete_modal')



<script>
 function edit_modal(url){
      $.get(url, function(data){
          $('.create_edit_modal').modal('show');
          $('.create_edit_modal_content').html(data);
      });
  }
</script>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<script>
  $(".confirm-delete").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      $("#delete-modal").modal("show");
      $("#delete-link").attr("href", url);
  });

  $(".confirm-cancel").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      $("#cancel-modal").modal("show");
      $("#cancel-link").attr("href", url);
  });

  $(".confirm-complete").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      $("#complete-modal").modal("show");
      $("#comfirm-link").attr("href", url);
  });

  $(".confirm-alert").click(function (e) {
      e.preventDefault();
      var url = $(this).data("href");
      var target = $(this).data("target");
      $(target).modal("show");
      $(target).find(".comfirm-link").attr("href", url);
      $("#comfirm-link").attr("href", url);
  });
</script>

<script>
    $(document).ready(function() {
        // Fetch states based on selected country
        $('#country').on('change', function() {
            var countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: "{{ url('/get-states') }}/" + countryId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#state').empty(); // Clear previous options
                        $('#state').append('<option value="" disabled selected>Select state</option>');
                        $.each(data, function(key, value) {
                            $('#state').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#state').empty();
                $('#state').append('<option value="" disabled selected>Select state</option>');
            }
        });

        // Fetch cities based on selected state
        $('#state').on('change', function() {
            var stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: "{{ url('/get-cities') }}/" + stateId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#city').empty(); // Clear previous options
                        $('#city').append('<option value="" disabled selected>Select city</option>');
                        $.each(data, function(key, value) {
                            $('#city').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#city').empty();
                $('#city').append('<option value="" disabled selected>Select city</option>');
            }
        });
    });
</script>



@endsection