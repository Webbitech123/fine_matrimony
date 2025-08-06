@extends('admin.layout.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 justify-content-between">
			<h6 class="mb-0 text-uppercase">Unverified Members List</h6>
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
        
        @if(session('error'))
        <div id="danger" class="alert alert-danger">
            {{ session('error') }}
        </div>
        
        <script>
            setTimeout(function () {
                $("#danger").fadeOut("fast");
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
                                        <th>Member Name</th>
                                        <th>Option</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($unverified_members)
                                        @foreach($unverified_members as $key=>$value)
                                            <tr class="align-items-center">
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $value->name }} <br> ( {{ $value->user_unique_id }} )</td>
                                                <td>
                                                    <div class="d-flex">
                                                        <a href="{{ route('member.view', $value->id) }}" class="btn btn-success btn-icon btn-circle btn-sm" title="Show">
                                                              <i class="fadeIn animated bx bx-show"></i>
                                                        </a>
        											</div>
                                                </td>
                                            </tr>
                                            @endforeach  
                                    @endif
                                </tbody>
                            </table>
                            <style>
                                .button-trash {
                                    background: #eb131396;
                                    color: white;
                                    padding: 4px 9px;
                                    border-radius: 50%;
                                }
                                .button-edit {
                                    background: #1ea26e;
                                    color: white;
                                    padding: 4px 9px;
                                    border-radius: 50%;
                                }
                            </style>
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