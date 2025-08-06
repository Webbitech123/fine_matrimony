@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 justify-content-between">
			<h6 class="mb-0 text-uppercase">User List</h6>
			<a href="{{ route('user.create') }}" class="btn btn-primary">Add User</a>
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
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%" border="1">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Email/Phone</th>
                                        <th>Gender</th>
                                        <!--<th>Approval Status</th>
                                        <th>User Status</th>-->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($users)
                                        @foreach($users as $key=>$value)
                                            <tr class="align-items-center">
                                                <td>{{ $key+1 }}</td>
                                                <td>
                                                    <img src="{{ $value->photo ? url('profile_images/' . $value->photo) : url('user.png') }}" alt="Profile Image" style="width: 50px; height: 50px;border-radius: 50%;">
                                                </td>
                                                <td>{{ $value->name ?? '' }} </td>
                                                <td>{{ $value->email ?? '' }} </br> ({{ $value->phone ?? '' }})</td>
                                                <td>{{ $value->member->gender == 2 ? 'Female' : 'Male' }}</td>
                                                <!--<td>
                                                    @if($value->approval_status == 1)
                                                        <div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>Approved</div>
                                                    @elseif($value->approval_status == 2)
                                                        <div class="badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>Decline</div>
                                                    @else
                                                        <div class="badge rounded-pill text-primary bg-light-primary p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>Pending</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($value->user_status == 1)
                                                        <div class="badge rounded-pill text-success bg-light-success p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>Active</div>
                                                    @else
                                                        <div class="badge rounded-pill text-danger bg-light-danger p-2 text-uppercase px-3"><i class="bx bxs-circle me-1"></i>Inactive</div>
                                                    @endif
                                                </td>-->
                                                <td>
                                                    <div class="dropdown">
                                                        <button class="btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                            <svg width="12" height="14" fill="currentColor" class="bi bi-three-dots-vertical" viewBox="0 0 16 16">
                                                            <path d="M9.5 13a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0zm0-5a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0z"/>
                                                            </svg>
                                                        </button>
                                                        <ul class="dropdown-menu dropdown-menu">
                                                            <li><a class="dropdown-item" href="{{ route('member.view', $value->id) }}">View</a></li>
                                                            <li><a class="dropdown-item" href="{{ route('member.edit', $value->id) }}">Edit</a></li>
                                                            <li><hr class="dropdown-divider border-top border-secondary"></li>
                                                            <li><a class="dropdown-item text-danger confirm-delete" data-href="{{route('member.destroy', $value->id)}}">delete</a></li>
                                                        </ul>
                                                    </div>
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
        
        </div>
        
	</div>
</div>
<!--end page wrapper -->


@include('admin.modals.delete_modal')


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