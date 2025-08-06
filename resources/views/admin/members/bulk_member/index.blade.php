@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">

		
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
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0 h6">Member Bulk Upload</h5>
                            </div>
                            <div class="card-body">
                                <div class="alert" style="color: #004085;background-color: #cce5ff;border-color: #b8daff;margin-bottom:0;margin-top:10px;">
                                    <strong>Step 1:</strong>
                                    <p>1. Download the skeleton file and fill it with proper data.</p>
                                    <p>2. You can download the example file to understand how the data must be filled.</p>
                                    <p>3. Once you have downloaded and filled the skeleton file, upload it in the form below and submit.</p>
                                </div>
                                <br>
                                <div class="">
                                    <a href="{{ url('download/member_bulk_demo.xlsx') }}" download=""><button class="btn btn-primary">Download CSV</button></a>
                                </div>
                                <div class="alert" style="color: #004085;background-color: #cce5ff;border-color: #b8daff;margin-bottom:0;margin-top:10px;">
                                    <strong>Step 2:</strong>
                                    <p>1. Gender, Profile For Id and Package Id should be in numerical id..</p>
                                    <p>2. Gender numerical ids are, Male Id = 1, Female Id = 2.</p>
                                    <p>3. You can download the pdf to get Profile For Id and Package Id..</p>
                                </div>
                                <br>
                                <div class="">
                                    <a href="{{ route('pdf.profile_for') }}"><button class="btn btn-primary">Download Profile for</button></a>
                                    <a href="{{ route('pdf.package') }}"><button class="btn btn-primary">Download Package</button></a>
                                </div>
                                <br>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0 h6"><strong>Upload Member File</strong></h5>
                            </div>
                            <div class="card-body">
                                <form class="form-horizontal" action="{{ route('bulk_member_upload') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group row">
                                        <div class="col-sm-9">
                                            <div class="custom-file">
                        						<label class="custom-file-label">
                        							<input type="file" name="bulk_file" class="form-control" required="">
                        						</label>
                        					</div>
                                        </div>
                                    </div><br>
                                    <div class="form-group mb-0">
                                        <button type="submit" class="btn btn-primary">Upload CSV</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
        </div>
        
	</div>
</div>
<!--end page wrapper -->




@endsection