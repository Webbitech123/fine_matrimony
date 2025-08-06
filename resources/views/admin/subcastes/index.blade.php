@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<h6 class="mb-0 text-uppercase">SubCaste List</h6>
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
                                        <th>Caste</th>
                                        <th>SubCaste</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($subcaste && $subcaste->isNotEmpty())
                                        @foreach($subcaste as $key=>$value)
                                            <tr>
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $value->caste->name ?? '' }}</td>
                                                <td>{{ $value->name }}</td>
                                                <td>
                                                    @if($value->status == 1)
                                                        Active
                                                    @else
                                                        Inactive
                                                    @endif
                                                </td>
                                                <td>
                                                    <a class="btn btn-outline-warning" onclick="edit_modal('{{ route('subcastes.edit', encrypt($value->id) )}}')" title="Edit">
                                                        <i class="fadeIn animated bx bx-pencil me-0"></i>
                                                    </a>
                                                    <a class="btn btn-outline-danger confirm-delete" data-href="{{route('subcastes.destroy', $value->id)}}" title="Delete">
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
                        <form id="cityForm" method="POST" action="{{ route('subcastes.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="religion" class="form-label">Religion</label>
                                <select class="form-select" id="religion" name="religion" required>
                                    <option value="" disabled selected>Select religion</option>
                                    @php $religions = App\Models\Religion::where('status',1)->latest()->get(); @endphp
                                    @foreach($religions as $value)
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="caste" class="form-label">Caste</label>
                                <select class="form-select" id="caste" name="caste" required>
                                    <option value="" disabled selected>Select caste</option>
                                </select>
                            </div>
                        
                            <div class="mb-3">
                                <label for="subcaste" class="form-label">SubCaste</label>
                                <input type="text" class="form-control" id="subcaste" name="subcaste" placeholder="Enter subcaste name" required>
                            </div>
                        
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="" disabled selected>Select status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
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
        $('#religion').on('change', function() {
            var religionId = $(this).val();
            // alert(religionId);
            if (religionId) {
                // Manually construct the URL for the AJAX request
                $.ajax({
                    url: "{{ url('/get-castes') }}/" + religionId,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        $('#caste').empty(); // Clear previous options
                        $('#caste').append('<option value="" disabled selected>Select caste</option>');
                        $.each(data, function(key, value) {
                            $('#caste').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#caste').empty();
                $('#caste').append('<option value="" disabled selected>Select state</option>');
            }
        });
    });
</script>



@endsection