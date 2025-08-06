@extends('layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<h6 class="mb-0 text-uppercase">Banner List</h6>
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
                                        <th>Banner</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($banners)
                                        @foreach($banners as $key=>$value)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>
                                                @if(!empty($value->image))
                                                    <img src="{{ url('banner_image/' . $value->image) }}" style="max-width: 100px; max-height: 100px;">
                                                @else
                                                    No Image Available
                                                @endif
                                            </td>
                                            <td>
                                                @if($value->status == 1)
                                                    Active
                                                @else
                                                    Inactive
                                                @endif
                                            </td>
                                            <td>
                                                <a class="btn btn-outline-warning" href="javascript:void(0);" onclick="edit_modal('{{ route('banners.edit', encrypt($value->id) )}}')" title="Edit">
                                                    <i class="fadeIn animated bx bx-pencil me-0"></i>
                                                </a>
                                                <a class="btn btn-outline-danger confirm-delete" data-href="{{route('banners.destroy', $value->id)}}" title="Delete">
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
                        <form id="countryForm" method="POST" action="{{ route('banners.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="banner_link" class="form-label">Banner Link</label>
                                <input type="text" class="form-control" id="banner_link" name="banner_link" placeholder="https://example.com">
                                @error('banner_link')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                
                            <div class="mb-3">
                                <label for="banner_link" class="form-label">Banner Image</label>
                                <input type="file" name="image" class="form-control" id="image" accept="image/*" required />
                                @error('image')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <br>
                                <img id="selected-image" src="" alt="Selected Image" style="display: none; max-width: 100%;height: 115px;margin-bottom: 17px;" />
                                
                                <script>
                                    document.getElementById('image').addEventListener('change', function(event) {
                                        var imagePreview = document.getElementById('selected-image');
                                        var file = event.target.files[0];
                                
                                        if (file) {
                                            var reader = new FileReader();
                                            reader.onload = function(e) {
                                                imagePreview.src = e.target.result;
                                                imagePreview.style.display = 'block';
                                            }
                                            reader.readAsDataURL(file);
                                        } else {
                                            imagePreview.style.display = 'none';
                                        }
                                    });
                                </script>
                            </div>
                                
                                
                            <div class="mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="" disabled selected>Select status</option>
                                    <option value="1">Active</option>
                                    <option value="0">Inactive</option>
                                </select>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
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

@include('modals.banner.create_edit_modal')
@include('modals.banner.delete_modal')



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