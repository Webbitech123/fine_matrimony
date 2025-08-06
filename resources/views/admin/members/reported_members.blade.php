@extends('admin.layout.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 justify-content-between">
			<h6 class="mb-0 text-uppercase">Profile Reports</h6>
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
                                        <th>Reported By</th>
                                        <th>Report Reason</th>
                                        <th>Option</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($reports)
                                        @foreach($reports as $key=>$report)
                                            <tr class="align-items-center">
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $report->user->name }} <br> ( {{ $report->user->user_unique_id }} )</td>
                                                <td>{{ $report->reportedBy->name }} <br> ( {{ $report->reportedBy->user_unique_id }} )</td>
                                                <td>{{ $report->reason }}</td>
                                                <td>
                                                    <div class="d-flex">
                                                        @if($report->user->blocked == 0)
                                                          <a href="javascript:void(0);" onclick="block_member({{$report->user_id}})" class="btn btn-primary btn-icon btn-circle btn-sm" title="Block">
                                                              <i class="lni lni-ban"></i>
                                                          </a>
                                                        @else
                                                          <a href="javascript:void(0);" class="btn btn-soft-danger btn-icon btn-circle btn-sm" title="Blocked">
                                                              <i class="lni lni-ban"></i>
                                                          </a>
                                                        @endif
        												<a href="javascript:void(0);" data-href="{{route('report_destrot.destroy', $report->id)}}" class="ms-2 btn btn-danger btn-icon btn-circle btn-sm confirm-delete" title="Delete">
                                                            <i class="fadeIn animated bx bx-trash"></i>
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


<div class="modal fade member-block-modal" id="modal-basic">
	<div class="modal-dialog">
		<div class="modal-content">
            <form class="form-horizontal member-block" action="{{ route('members.block') }}" method="POST">
                @csrf
                <input type="hidden" name="member_id" id="member_id" value="">
                <input type="hidden" name="block_status" id="block_status" value="">
                <div class="modal-header">
                    <h5 class="modal-title h6">Member Block !</h5>
                    <button type="button" class="close" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Blocking Reason</label>
                        <div class="col-md-9">
                            <textarea type="text" name="blocking_reason" class="form-control" placeholder="Blocking Reason" required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-sm btn-success">Submit</button>
                </div>
            </form>
    	</div>
	</div>
</div>


@include('admin.modals.delete_modal')


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>


<script type="text/javascript">
     function block_member(id){
         $('.member-block-modal').modal('show');
         $('#member_id').val(id);
         $('#block_status').val(1);
     }
</script>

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