@extends('admin.layout.app')
@section('content')


<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3">User Profile</div>
			<div class="ps-3">
				<nav aria-label="breadcrumb">
					<ol class="breadcrumb mb-0 p-0">
						<li class="breadcrumb-item"><a href="{{ route('member.index',0) }}"><i class="bx bx-home-alt"></i></a>
						</li>
					</ol>
				</nav>
			</div>
		</div>
		<style>
		    .form-control
		    {
		        background:#f9f9f9 !important;
		    }
		</style>
		<!--end breadcrumb-->
		<div class="container">
			<div class="main-body">
				<div class="row">
					<div class="col-lg-4">
						<div class="card">
							<div class="card-body">
								<div class="d-flex flex-column align-items-center text-center">
									<img src="{{ $user->photo ? url('profile_images/' . $user->photo) : url('user.png') }}" alt="Admin" class="rounded-circle p-1 bg-primary" width="110">
									<div class="mt-3">
										<h4>{{ $user->name }}</h4>
										<p class="text-secondary mb-1">{{ $user->email }}</p>
										<p class="text-secondary mb-1">{{ $user->phone }}</p>
										<p class="text-muted font-size-sm">Age : {{ \Carbon\Carbon::parse($user->member->birthday)->age }}</p>
										<!--<button class="btn btn-primary">Follow</button>
										<button class="btn btn-outline-primary">Message</button>-->
									</div>
								</div>
							</div>
						</div>
					</div>
					<style>
					    .head_style {
                            background: #1b906e;
                            padding: 10px;
                            color: white;
                            margin-bottom: 20px;
                            font-size: large;
                            font-weight: 500;
                            text-align: center;
                        }
					</style>
					<div class="col-lg-8">
						<div class="card">
							<div class="card-body">
							    <div class="head_style">
							        Basic Information
							    </div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Profile For</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->member->profile_for->name ?? ''}}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Full Name</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->name }}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Email</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->email }}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Phone</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->phone }}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Alternative phone</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->alt_phone }}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Date Of Birth</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->member->birthday }}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Gender</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->member->gender == 1 ? 'Male' : ($user->member->gender == 2 ? 'Female' : '') }}" readonly style="pointer-events: none;" />
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Marital Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" value="{{ $user->member->marital_status->name ?? "" }}" readonly style="pointer-events: none;" />
									</div>
								</div>
							</div>
						</div>
						
						@php $images = App\Models\Upload::where('type', 'gallery')->where('user_id', $user->id)->get(); @endphp
						@if($images)
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Gallery Images
        							    </div>
        								<div class="row mb-3">
                                            <div class="profile-horscope">
                                                <div class="row" id="image-gallery">
                                                    @foreach($images as $image)
                                                    <div class="col-lg-4 marg-btm-20" id="image-{{ $image->id }}">
                                                        <div class="img-box">
                                                            <a href="{{ url('' . $image->image_path) }}"> <img src="{{ url('' . $image->image_path) }}" alt="Image" style="width: 100%;"></a>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						@endif
						
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Id Proof
        							    </div>
        							    @if(isset($user->id_proof_type))
        								<div class="row mb-3">
                                            <form method="post" action="{{ route('admin.member.id_proof_status_update', $user->id) }}" id="idVerificationInfoForm" enctype="multipart/form-data">
                                                @csrf
                                                <div class="row align-items-center">
                                                    <input type="hidden" value="{{ $user->id }}" name="user_id">
                                            
                                                    <!-- Id Proof Type -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="id_proof_type"><i class="fa fa-id-badge"></i> Id Proof Type</label>
                                                            <select id="id_proof_type" name="id_proof_type" class="form-control">
                                                                <option value="" disabled {{ empty($user->id_proof_type) ? 'selected' : '' }}>Select Id Proof Type</option>
                                                                <option value="Aadhar card" {{ isset($user->id_proof_type) && $user->id_proof_type == 'Aadhar card' ? 'selected' : '' }}>Aadhar card</option>
                                                                <option value="Driving licence" {{ isset($user->id_proof_type) && $user->id_proof_type == 'Driving licence' ? 'selected' : '' }}>Driving licence</option>
                                                                <option value="Pan card" {{ isset($user->id_proof_type) && $user->id_proof_type == 'Pan card' ? 'selected' : '' }}>Pan card</option>
                                                            </select>
                                                            <small class="error-text text-danger"></small>
                                                        </div>
                                                    </div>
                                            
                                                    <!-- ID Proof Status -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="id_proof_status"><i class="fa fa-check-circle"></i> ID Proof Status</label>
                                                            <select id="id_proof_status" name="id_proof_status" class="form-control">
                                                                <option value="0" {{ isset($user->id_proof_status) && $user->id_proof_status == '0' ? 'selected' : '' }}>Pending</option>
                                                                <option value="1" {{ isset($user->id_proof_status) && $user->id_proof_status == '1' ? 'selected' : '' }}>Approve</option>
                                                                <option value="2" {{ isset($user->id_proof_status) && $user->id_proof_status == '2' ? 'selected' : '' }}>Reject</option>
                                                            </select>
                                                            <small class="error-text text-danger"></small>
                                                        </div>
                                                    </div>
                                            
                                                    <!-- Front Image -->
                                                    <div class="col-lg-6 mt-3">
                                                        <div class="form-group">
                                                            <label for="front_photo"><i class="fa fa-file-image"></i> Front Image</label>
                                                            <input type="file" id="front_photo" name="front_photo" class="form-control">
                                                            <small class="error-text text-danger"></small>
                                                            @if(!empty($user->front_photo))
                                                                <div class="mt-2">
                                                                    <img src="{{ url('id_proof_images/'.$user->front_photo) }}" alt="Front Image" class="img-thumbnail mb-2" width="100">
                                                                    <br>
                                                                    <a href="{{ url('id_proof_images/'.$user->front_photo) }}" download="{{ $user->front_photo }}" class="btn btn-sm btn-danger mt-1">
                                                                        <i class="lni lni-arrow-down-circle"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                            
                                                    <!-- Back Image -->
                                                    <div class="col-lg-6">
                                                        <div class="form-group">
                                                            <label for="back_photo"><i class="fa fa-file-image"></i> Back Image</label>
                                                            <input type="file" id="back_photo" name="back_photo" class="form-control">
                                                            <small class="error-text text-danger"></small>
                                                            @if(!empty($user->back_photo))
                                                                <div class="mt-2">
                                                                    <img src="{{ url('id_proof_images/'.$user->back_photo) }}" alt="Back Image" class="img-thumbnail mb-2" width="100">
                                                                    <br>
                                                                    <a href="{{ url('id_proof_images/'.$user->back_photo) }}" download="{{ $user->back_photo }}" class="btn btn-sm btn-danger mt-1">
                                                                        <i class="lni lni-arrow-down-circle"></i>
                                                                    </a>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                    
                                                    <style>
                                                        .btn-box button {
                                                            position: relative;
                                                            display: inline-block;
                                                            overflow: hidden;
                                                            font-size: 14px;
                                                            color: #fff;
                                                            line-height: 30px;
                                                            text-transform: uppercase;
                                                            background: linear-gradient(47deg, #0a5c63 0, #0BD6B4 100%);
                                                            padding: 5px 30px;
                                                            text-align: center;
                                                            border-radius: 30px;
                                                            z-index: 1;
                                                            box-shadow: 0 5px 10px rgba(0, 0, 0, 0.5);
                                                            border: none;
                                                        }
                                                    </style>
                                            
                                                    <!-- Submit Button -->
                                                    <div class="col-lg-12">
                                                        <div class="verify-basic-set">
                                                            <div class="btn-box d-flex justify-content-end">
                                                                <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
        								</div>
        								@endif
        							</div>
        						</div>
							</div>
						</div>

						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Education Information
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Degree</h6>
        									</div>
        									@php
                                                $degree_name = null;
                                                if(!empty($user->education->degree)) {
                                                    $degree_name = App\Models\Degree::where('degree_id', $user->education->degree)->first();
                                                }
                                            @endphp
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $degree_name->degree_name ?? ''}}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Institution</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->education->institution ?? "" }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Education Details</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->education->education_details ?? "" }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Career Information
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Occupation</h6>
        									</div>
        									@php
                                                $occupation_name = null;
                                                if(!empty($user->career->occupation)) {
                                                    $occupation_name = App\Models\Occupation::where('occupation_id', $user->career->occupation)->first();
                                                }
                                            @endphp
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $occupation_name->occupation ?? ''}}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Sector</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->career->sector->name ?? "" }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Comapny/Department</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->career->company_department ?? "" }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Designation</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->career->designation ?? "" }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Monthly Income</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->career->monthly_income ?? "" }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Transferable Job</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->career && $user->career->transferable_job == 1 ? 'Yes' : 'No' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						
						@php
                            $permanent_address = \App\Models\Address::where('type', 'permanent')->where('user_id', $user->id)->first();
                            $permanent_country_id = $permanent_address->country_id ?? "";
                            $permanent_state_id = $permanent_address->state_id ?? "";
                            $permanent_city_id = $permanent_address->city_id ?? "";
                            $permanent_location_id = $permanent_address->location_id ?? "";
                            $permanent_pincode = $permanent_address->pincode ?? "";
                        
                            $permanent_country = \App\Models\Country::find($permanent_country_id);
                            $permanent_state = \App\Models\State::find($permanent_state_id);
                            $permanent_city = \App\Models\City::find($permanent_city_id);
                            $permanent_location = \App\Models\Location::find($permanent_location_id);
                        @endphp
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Family Location
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Country</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $permanent_country ? $permanent_country->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">State</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $permanent_state ? $permanent_state->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">City</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $permanent_city ? $permanent_city->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Location</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $permanent_location ? $permanent_location->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Pincode</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $permanent_pincode ?: '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						@php
                            $present_address = \App\Models\Address::where('type', 'present')->where('user_id', $user->id)->first();
                            $present_country_id = $present_address->country_id ?? "";
                            $present_state_id = $present_address->state_id ?? "";
                            $present_city_id = $present_address->city_id ?? "";
                        
                            $present_country = \App\Models\Country::find($present_country_id);
                            $present_state = \App\Models\State::find($present_state_id);
                            $present_city = \App\Models\City::find($present_city_id);
                        @endphp
                        
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Work Location
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Country</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $present_country ? $present_country->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">State</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $present_state ? $present_state->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">City</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $present_city ? $present_city->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Physical Attributes
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Height (in feet)</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->physicalAttribute->height ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Blood Group</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $present_state ? $present_state->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Weight (in kg)</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->physicalAttribute->weight ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Body Type</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->physicalAttribute->body_type ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Complexion</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->physicalAttribute->complexion ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Physical Status</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->physicalAttribute && $user->physicalAttribute->physical_status == 1 ? 'Normal' : ($user->physicalAttribute ? 'Physically Challenged' : '-') }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Disability</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->physicalAttribute->disability ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						
						@php
                            $spiritual_background = \App\Models\SpiritualBackground::where('user_id', $user->id)->first();
                            $religion = $spiritual_background->religion_id ?? "";
                            $caste = $spiritual_background->caste_id ?? "";
                            $sub_caste = $spiritual_background->sub_caste_id ?? "";
                        
                            $religion_name = \App\Models\Religion::find($religion)->name ?? '-';
                            $caste_name = \App\Models\Caste::find($caste)->name ?? '-';
                            $sub_caste_name = \App\Models\SubCaste::find($sub_caste)->name ?? '-';
                        @endphp
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Spiritual Background
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Religion</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $religion_name }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Caste</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $caste_name }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Subcaste</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $sub_caste_name }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						
						@php
                            $astrology = \App\Models\Astrology::where('user_id', $user->id)->first();
                            
                            $sun_sign_id = $astrology->sun_sign ?? null;
                            $moon_sign_id = $astrology->moon_sign ?? null;
                            $lagnam_id = $astrology->lagnam ?? null;
                        
                            $sun_sign_name = \App\Models\Raasi::where('raasi_id', $sun_sign_id)->first()->raasi ?? '-';
                            $moon_sign_name = \App\Models\Raasi::where('raasi_id', $moon_sign_id)->first()->raasi ?? '-';
                            $lagnam_name = \App\Models\Lagnam::where('lagnam_id', $lagnam_id)->first()->lagnam ?? '-'; 
                            $have_dosham = $user->astrology->have_dosham ?? '-';
                        @endphp
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Astrology Information (Horoscope)
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Sun Sign</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $sun_sign_name }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Moon Sign</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $moon_sign_name }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Lagnam</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $lagnam_name }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Time of Birth </h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ isset($user->astrology) && $user->astrology->time_of_birth ? \Carbon\Carbon::parse($user->astrology->time_of_birth)->format('g:i A') : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Have Dosham</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										@php
                                                    $doshamStatus = match($have_dosham) {
                                                        '0' => 'No',
                                                        '1' => 'Yes',
                                                        '2' => "Don't Know",
                                                        default => '-'
                                                    };
                                                @endphp
                                                
                                                <input type="text" class="form-control" value="{{ $doshamStatus }}" readonly style="pointer-events: none;">

        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> City of Birth</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->astrology->city_of_birth ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								
        								<div class="row mb-3">
        								    @php $horoscope_images = App\Models\Upload::where('type', 'horoscope')->where('user_id', $user->id)->get(); @endphp
                                            <div class="profile-horscope">
                                                <div class="row" id="horoscope-gallery">
                                                    @foreach($horoscope_images as $image)
                                                    <div class="col-lg-4 marg-btm-20" id="image-{{ $image->id }}">
                                                        <div class="horoscope-img">
                                                            <a href="{{ url('' . $image->image_path) }}" data-fancybox="gallery1"><img src="{{ url('' . $image->image_path) }}" alt="Image" style="width: 100%;"></a>
                                                        </div>
                                                    </div>
                                                    @endforeach
                                                </div>
                                            </div>
        								</div>
        								
        								
        							</div>
        						</div>
							</div>
						</div>
						
						
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Lifestyle Information
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Smoke</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->lifestyle->smoke ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Drink</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->lifestyle->drink ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Diet</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $user->lifestyle->diet ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						@php
						
    						$family_status      = App\Models\FamilyStatus::all();
                            $family_type        = App\Models\FamilyType::all();
                            $family_value       = App\Models\FamilyValue::all();
                            
                            $degree             = App\Models\Degree::all();
                            $occupation         = App\Models\Occupation::all();
                            $sector             = App\Models\Sector::all();
                            $marital_statuses   = App\Models\MaritalStatus::all();
						
						@endphp
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Family Information
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Family Status</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $family_status->firstWhere('id', optional($user->family)->family_status)?->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Family Value</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $family_value->firstWhere('id', optional($user->family)->family_value)?->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Family Type</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ $family_type->firstWhere('id', optional($user->family)->family_type)?->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Poorvikam</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->poorvikam ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">   About Family</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->about_family ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Father Name</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->father ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">   Father Occupation Details</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->father_occ_details ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">   Mother Name</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->mother ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Mother Occupation Details</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->mother_occ_details ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">   No. of Sisters</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->no_of_sister ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  No. of Sisters Married</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->no_of_sister_married ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">No. of Brothers</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->no_of_brother ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  No. of Brothers Married</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->family)->no_of_brother_married ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
							</div>
						</div>
						
						
						
						
						<div class="row">
							<div class="col-sm-12">
								<div class="card">
        							<div class="card-body">
        							    <div class="head_style">
        							        Partner Preference
        							    </div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Marital Status</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
    										@php
                                                $maritalStatus = optional($user->partner_preference)->marital_status
                                                    ? optional($marital_statuses->firstWhere('id', optional($user->partner_preference)->marital_status))->name ?? '-'
                                                    : '-';
                                            @endphp
                                            
                                            <input type="text" class="form-control" value="{{ $maritalStatus }}" readonly style="pointer-events: none;">

        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Degree</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($degree->firstWhere('degree_id', optional($user->partner_preference)->degree))->degree_name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Occupation</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($occupation->firstWhere('occupation_id', optional($user->partner_preference)->occupation))->occupation ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Sector</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($sector->firstWhere('id', optional($user->partner_preference)->sector))->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								
        								@php
                                            $partnerPreference = optional($user->partner_preference);
                                        
                                            $country_id = $partnerPreference->country ?? null;
                                            $state_id = $partnerPreference->state ?? null;
                                            $city_id = $partnerPreference->city ?? null;
                                        @endphp
                                        
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">   Country</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional(App\Models\Country::find($country_id))->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> State</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional(App\Models\State::find($state_id))->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> City</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional(App\Models\City::find($city_id))->name ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Body Type</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->body_type ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Physical Status</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->physical_status == '1' ? 'Normal' : (optional($user->partner_preference)->physical_status == '0' ? 'Physically Challenged' : '-') }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Complexion</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->complexion ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Have Dosham</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										@php
                                                    $doshamStatus = match(optional($user->partner_preference)->dosham) {
                                                        '0' => 'No',
                                                        '1' => 'Yes',
                                                        '2' => "Doesn't Matter",
                                                        default => '-',
                                                    };
                                                @endphp
                                                
                                                <input type="text" class="form-control" value="{{ $doshamStatus }}" readonly style="pointer-events: none;">
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Family Status</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->family_status ? optional($family_status->find(optional($user->partner_preference)->family_status))->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">  Family Type</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->family_type ? optional($family_type->find(optional($user->partner_preference)->family_type))->name : '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Smoke Habit</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->smoking_habit ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0"> Drink Habit</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->drinking_habit ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        								<div class="row mb-3">
        									<div class="col-sm-3">
        										<h6 class="mb-0">Diet Habit</h6>
        									</div>
        									<div class="col-sm-9 text-secondary">
        										<input type="text" class="form-control" value="{{ optional($user->partner_preference)->diet_habit ?? '-' }}" readonly style="pointer-events: none;" />
        									</div>
        								</div>
        							</div>
        						</div>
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