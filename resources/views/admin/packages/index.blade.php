@extends('admin.layout.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 justify-content-between">
			<h6 class="mb-0 text-uppercase">Package List</h6>
			<a href="{{ route('packages.create') }}" class="btn btn-primary">Add Package</a>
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
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($packages)
                                        @foreach($packages as $key=>$value)
                                            <tr class="align-items-center">
                                                <td>{{ $key+1 }}</td>
                                                <td>
                                                    <img src="{{ $value->image ? url('package_image/' . $value->image) : url('user.png') }}" alt="Package Image" style="width: 50px; height: 50px;">
                                                </td>
                                                <td>{{ $value->name ?? '' }} </td>
                                                <td>{{ $value->price ?? '' }} </td>
                                                <td>
                                                    <div class="form-check form-switch">
                                                        <input class="form-check-input toggle-status" 
                                                               type="checkbox" 
                                                               id="switch{{ $value->id }}" 
                                                               data-id="{{ $value->id }}" 
                                                               data-route="{{ route('packages.updateStatus', $value->id) }}" 
                                                               {{ $value->active == 1 ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="switch{{ $value->id }}">
                                                            {{ $value->active == 1 ? 'Active' : 'Inactive' }}
                                                        </label>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex order-actions">
        												<a href="{{ route('packages.edit',$value->id) }}" class=""><i class="bx bxs-edit button-edit"></i></a>
        												<a data-href="{{route('packages.destroy', $value->id)}}" class="ms-3 confirm-delete"><i class="bx bxs-trash button-trash "></i></a>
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


<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-status').forEach(switchElem => {
            switchElem.addEventListener('change', function () {
                const packageId = this.dataset.id;
                const routeUrl = this.dataset.route; 
                const status = this.checked ? 1 : 0;

                fetch(routeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: JSON.stringify({ status: status }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const label = this.nextElementSibling;
                        label.textContent = status ? 'Active' : 'Inactive';
                        label.classList.toggle('text-success', status);
                        label.classList.toggle('text-danger', !status);
                    } else {
                        alert('Failed to update status.');
                    }
                })
                .catch(error => console.error('Error:', error));
            });
        });
    });
</script>



@endsection