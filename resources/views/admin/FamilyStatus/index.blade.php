@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<h6 class="mb-0 text-uppercase">Family Status List</h6>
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
                                        <th>Family Status</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($family_status)
                                        @foreach($family_status as $key=>$value)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $value->name }}</td>
                                            <td>
                                                @if($value->status == 1)
                                                    Active
                                                @else
                                                    Inactive
                                                @endif
                                            </td>
                                            <td>
                                                <a class="btn btn-outline-warning" href="javascript:void(0);" onclick="edit_modal('{{ route('familyStatuses.edit', encrypt($value->id) )}}')" title="Edit">
                                                    <i class="fadeIn animated bx bx-pencil me-0"></i>
                                                </a>
                                                <a class="btn btn-outline-danger confirm-delete" data-href="{{route('familyStatuses.destroy', $value->id)}}" title="Delete">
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
                        <form id="countryForm" method="POST" action="{{ route('familyStatuses.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="family_status" class="form-label">Family Status</label>
                                <input type="text" class="form-control" id="family_status" name="family_status" placeholder="Enter family status" required>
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

@include('admin.modals.country.create_edit_modal')
@include('admin.modals.country.delete_modal')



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

@endsection