@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<div class="row">
			<div class="col-xl-8 mx-auto">
				<div class="card">
                    <div class="card-header py-3">
                        <h5 class="mb-0 h6">Member Report - PDF</h5>
                    </div>
                    <div class="card-body">
                
                        <div class="">
                            <a href="{{ route('pdf.free_member') }}">
                                <button class="btn btn-primary">Download Free Member</button>
                            </a>
                            <a href="{{ route('pdf.premium_member') }}">
                                <button class="btn btn-primary">Download Premium Member</button>
                            </a>
                        </div>
                
                        <br>
                    </div>
                </div>
                
                
                
                
                <div class="card">
                    <div class="card-header py-3">
                        <h5 class="mb-0 h6">Download Free Member - Excel</h5>
                    </div>
                    <div class="card-body">
                
                
                        <form action="{{ route('free_member_export.index') }}" method="post">
                            @csrf
                            <div class="row d-flex">
                                <div class="col-6 form-group">
                                    <label for="fromDate">From Date:</label>
                                    <input type="date" id="fromDate" name="fromDate" class="form-control">
                                </div>
                                <div class="col-6 form-group">
                                    <label for="toDate">To Date:</label>
                                    <input type="date" id="toDate" name="toDate" class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Download Free Member</button>
                        </form>
                
                        <br>
                    </div>
                </div>
                
                
                <div class="card">
                    <div class="card-header py-3">
                        <h5 class="mb-0 h6">Download Premium Member - Excel</h5>
                    </div>
                    <div class="card-body">
                
                
                        <form action="{{ route('premium_member_export.index') }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-6 form-group">
                                    <label for="fromDate">From Date:</label>
                                    <input type="date" id="fromDate" name="fromDate" class="form-control">
                                </div>
                                <div class="col-6 form-group">
                                    <label for="toDate">To Date:</label>
                                    <input type="date" id="toDate" name="toDate" class="form-control">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary mt-3">Download Premium Member</button>
                        </form>
                
                        <br>
                    </div>
                </div>
			</div>
		</div>
		<!--end row-->
	</div>
</div>
<!--end page wrapper -->



@endsection