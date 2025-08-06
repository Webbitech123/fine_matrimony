@extends('admin.layout.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3 justify-content-between">
			<h6 class="mb-0 text-uppercase">Contact Us Queries</h6>
			<!--<a href="{{ route('happy-stories.create') }}" class="btn btn-primary">Add Happy Story</a>-->
		</div>
		<!--end breadcrumb-->
		<!--<h6 class="mb-0 text-uppercase">DataTable Example</h6>-->
		<hr/>
		
		<div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered" style="width:100%" border="1">
                                <thead>
                                    <tr>
                                        <th>S.No</th>
                                        <th>Name</th>
                                        <th>Email/Phone</th>
                                        <th>Subject</th>
                                        <th>Message</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $contact_us_queries = App\Models\ContactUs::latest()->get(); @endphp
                                    @if($contact_us_queries)
                                        @foreach($contact_us_queries as $key=>$value)
                                            <tr class="align-items-center">
                                                <td>{{ $key+1 }}</td>
                                                <td>{{ $value->name ?? '' }} </td>
                                                <td>{{ $value->email ?? '' }} <br> <br> {{ $value->phone ?? '' }}</td>
                                                <td>{{ $value->subject ?? '' }} </td>
                                                <td>{{ $value->message ?? '' }} </td>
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
