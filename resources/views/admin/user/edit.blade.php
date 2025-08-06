@extends('admin.layout.app')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<h6 class="mb-0 text-uppercase">User Edit</h6>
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
            /*.accordion .accordion-button.collapsed {
                background: #1fa06e !important;
                color: #fff !important;
            }*/
            
            .accordion-button:not(.collapsed) {
                background-color: #1fa06e !important;
                color: #fff !important;
            }
            .accordion-button:not(.collapsed)::after{
                filter:brightness(0) invert(1);
            }
            .accordion-button:not(.collapsed) {
                --bs-accordion-btn-icon: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23ffffff'%3e%3cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3e%3c/svg%3e");
            }

            .main-img-set{
                width:100%;
                height:400px;
                position:relative;
                margin-bottom:20px;
            }
            .main-img-set img{
                width:100%;
                height:100%;
                object-fit:cover;
                border-radius:10px;
            }
            .icons-editeds{
                width: 35px;
                height: 35px;
                line-height: 35px;
                background: #fff;
                text-align: center;
                border: 1px solid #29abe2;
                border-radius: 5px;
                color: #29abe2;
                position: absolute;
                top: 5%;
                right: 5%;
                z-index: 99;
            }
            .icons-editeds a{
                color:#29abe2;
            }
            
            .profile-horscope .img-box{
                width:100%;
                height:250px;
                margin-bottom:20px;
            }
              .profile-horscope .img-box img{
                width:100%;
                height:100%;
                object-fit:cover;
                 border-radius:10px;
            }
            
             .horoscope-img{
                width:100%;
                height:250px;
                margin-bottom:20px;
            }
             .horoscope-img img{
                width:100%;
                height:100%;
                object-fit:contain;
            }

        </style>
        
        
        <div class="card">
			<div class="card-body">
				<hr/>
				<div class="accordion" id="accordionExample">
				    
				    @php
				        $profile_for        = App\Models\ProfileFor::all();
                        $marital_statuses   = App\Models\MaritalStatus::all();
                        $degrees             = App\Models\Degree::all();
                        $occupations         = App\Models\Occupation::all();
                        $sectors             = App\Models\Sector::all();
                        $raasis              = App\Models\Raasi::all();
                        $lagnams             = App\Models\Lagnam::all();
                        $family_statuses      = App\Models\FamilyStatus::all();
                        $family_types        = App\Models\FamilyType::all();
                        $family_values       = App\Models\FamilyValue::all();
				    @endphp
				    
					<div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                    				  <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                    					Basic Information
                    				  </button>
                    				</h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                            
                            <form action="{{ route('admin.member.basic_info_update', $user->id) }}" method="POST" id="basicInfoForm">
                                @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Profile For</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="profile_for" name="profile_for" class="form-control">
                                            <option value="" disabled @if(!$user->member->on_behalves_id) selected @endif>Select</option>
                                            @foreach ($profile_for as $profile_for)
                                                <option value="{{$profile_for->id}}" @if($user->member->on_behalves_id == $profile_for->id) selected @endif>
                                                    {{$profile_for->name}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Full Name</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="name" class="form-control" value="{{ $user->name }}"/> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Email</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="email" class="form-control" value="{{ $user->email }}"/> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Phone</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="phone" class="form-control" value="{{ $user->phone }}"/> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Alternative phone</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="alt_phone" class="form-control" value="{{ $user->alt_phone }}"/> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Date Of Birth</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="date" class="form-control" name="dob" value="{{ $user->member->birthday }}"/> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Gender</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="gender" name="gender" class="form-control">
                                            <option value="1" @if($user->member->gender ==  1) selected @endif >Male </option>
                                            <option value="2" @if($user->member->gender ==  2) selected @endif >Female </option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Marital Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="marital_status" name="marital_status" class="form-control">
                                            <option value="" disabled @if(!$user->member->marital_status_id) selected @endif>Select</option>
                                            @foreach ($marital_statuses as $marital_status)
                                                <option value="{{$marital_status->id}}" @if($user->member->marital_status_id == $marital_status->id) selected @endif>
                                                    {{$marital_status->name}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                    					Education Information
                    				  </button>
                    				</h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                            
                            <form action="{{ route('admin.member.education_update', $user->id) }}" method="POST" id="educationInfoForm">
                            @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Degree</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="degree" name="degree" class="form-control">
                                            @foreach ($degrees as $degree)
                                                <option value="{{$degree->degree_id}}" @if(!is_null($user->education) && $user->education->degree == $degree->degree_id) selected @endif>
                                                    {{$degree->degree_name}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Institution</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="institution" value="{{ $user->education->institution ?? "" }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Education Details</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="education_details" class="form-control" value="{{ $user->education->education_details ?? "" }}"/>  
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                    					Career Information
                    				  </button>
                    				</h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                            
                            <form action="{{ route('admin.member.career_update', $user->id) }}" method="POST" id="careerInfoForm">
                            @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Occupation</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="occupation" name="occupation" class="form-control">
                                            <option value="" disabled @if(is_null($user->career) || !$user->career->occupation) selected @endif>Select</option>
                                            @foreach ($occupations as $occupation)
                                                <option value="{{$occupation->occupation_id}}" @if(!is_null($user->career) && $user->career->occupation == $occupation->occupation_id) selected @endif>
                                                    {{ $occupation->occupation }}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Sector</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="sector" name="sector" class="form-control">
                                            <option value="" disabled @if(is_null($user->career) || !$user->career->sector_id) selected @endif>Select</option>
                                            @foreach ($sectors as $sector)
                                                <option value="{{$sector->id}}" @if(!is_null($user->career) && $user->career->sector_id == $sector->id) selected @endif>
                                                    {{ $sector->name }}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Comapny/Department</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="company_department" value="{{ $user->career->company_department ?? "" }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Designation</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="designation" value="{{ $user->career->designation ?? "" }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Monthly Income</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="monthly_income" value="{{ $user->career->monthly_income ?? "" }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Transferable Job</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="transferable_job" name="transferable_job" class="form-control">
                                            <option value="" disabled @if(is_null($user->career) || !$user->career->transferable_job) selected @endif>Select</option>
                                            <option value="1" {{ (isset($user->career->transferable_job) && $user->career->transferable_job == 1) ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ (isset($user->career->transferable_job) && $user->career->transferable_job == 0) ? 'selected' : '' }}>No</option>
                                        </select>
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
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
                    @endphp
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                    					Family Location
                    				  </button>
                    				</h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                            
                            <form action="{{ route('admin.member.family_location_update', $user->id) }}" method="POST" id="familyLocationInfoForm">
                                @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Country</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="permanent_country_id" name="country" class="form-control" aria-required="true" required>
                                            <option value="">--Select Country--</option>
                                            @php
                                                $countries = App\Models\Country::where('status', 1)->get();
                                            @endphp
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $permanent_country_id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">State</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="permanent_state_id" name="state" class="form-control" aria-required="true" required>
                                            <option value="">--Select State--</option>
                                            <!-- Populated dynamically -->
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">City</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="permanent_city_id" name="city" class="form-control" aria-required="true" required>
                                            <option value="">--Select City--</option>
                                            <!-- Populated dynamically -->
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Location</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="permanent_location_id" name="location" class="form-control" aria-required="true" required>
                                            <option value="">--Select Location--</option>
                                            <!-- Populated dynamically -->
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Pincode</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" id="permanent_pincode" name="pincode" class="form-control" value="{{ $permanent_pincode }}" placeholder="Enter Pincode"> 
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    @php
                        $present_address = \App\Models\Address::where('type', 'present')->where('user_id', $user->id)->first();
                        $present_country_id = $present_address->country_id ?? "";
                        $present_state_id = $present_address->state_id ?? "";
                        $present_city_id = $present_address->city_id ?? "";
                    @endphp
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                    					Work Location
                    				  </button>
                    				</h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <form action="{{ route('admin.member.work_location_update', $user->id) }}" method="POST" id="workLocationInfoForm">
                                @csrf 
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Country</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="present_country_id" name="country" class="form-control" aria-required="true" required>
                                            <option value="">--Select Country--</option>
                                            @php
                                                $countries = App\Models\Country::where('status', 1)->get();
                                            @endphp
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $present_country_id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">State</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="present_state_id" name="state" class="form-control" aria-required="true" required>
                                            <option value="">--Select State--</option>
                                            <!-- Populated dynamically -->
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">City</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="present_city_id" name="city" class="form-control" aria-required="true" required>
                                            <option value="">--Select City--</option>
                                            <!-- Populated dynamically -->
                                        </select> 
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                            
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                    					Physical Attributes
                    				  </button>
                    				</h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                            
                            <form action="{{ route('admin.member.physical_attributes_update', $user->id) }}" method="POST" id="physicalAttributesInfoForm">
                            @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Height (in feet)</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="height" value="{{ $user->physicalAttribute->height ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Blood Group</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="blood_group" value="{{ $user->physicalAttribute->blood_group ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Weight (in kg)</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="weight" value="{{ $user->physicalAttribute->weight ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Body Type</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="body_type" name="body_type" class="form-control">
                                            <option value="" disabled {{ empty($user->physicalAttribute->body_type) ? 'selected' : '' }}>Select Body Type</option>
                                            <option value="Slim" {{ isset($user->physicalAttribute->body_type) && $user->physicalAttribute->body_type == 'Slim' ? 'selected' : '' }}>Slim</option>
                                            <option value="Athletic" {{ isset($user->physicalAttribute->body_type) && $user->physicalAttribute->body_type == 'Athletic' ? 'selected' : '' }}>Athletic</option>
                                            <option value="Average" {{ isset($user->physicalAttribute->body_type) && $user->physicalAttribute->body_type == 'Average' ? 'selected' : '' }}>Average</option>
                                            <option value="Heavy" {{ isset($user->physicalAttribute->body_type) && $user->physicalAttribute->body_type == 'Heavy' ? 'selected' : '' }}>Heavy</option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Complexion</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="complexion" name="complexion" class="form-control">
                                            <option value="" disabled {{ empty($user->physicalAttribute->complexion) ? 'selected' : '' }}>Select Complexion</option>
                                            <option value="Fair" {{ isset($user->physicalAttribute->complexion) && $user->physicalAttribute->complexion == 'Fair' ? 'selected' : '' }}>Fair</option>
                                            <option value="Very Fair" {{ isset($user->physicalAttribute->complexion) && $user->physicalAttribute->complexion == 'Very Fair' ? 'selected' : '' }}>Very Fair</option>
                                            <option value="Wheatish" {{ isset($user->physicalAttribute->complexion) && $user->physicalAttribute->complexion == 'Wheatish' ? 'selected' : '' }}>Wheatish</option>
                                            <option value="Wheatish Brown" {{ isset($user->physicalAttribute->complexion) && $user->physicalAttribute->complexion == 'Wheatish Brown' ? 'selected' : '' }}>Wheatish Brown</option>
                                            <option value="Dark" {{ isset($user->physicalAttribute->complexion) && $user->physicalAttribute->complexion == 'Dark' ? 'selected' : '' }}>Dark</option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Physical Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="physical_status" name="physical_status" class="form-control">
                                            <option value="" disabled {{ empty($user->physicalAttribute->physical_status) ? 'selected' : '' }}>Select Physical Status</option>
                                            <option value="1" {{ isset($user->physicalAttribute->physical_status) && $user->physicalAttribute->physical_status == '1' ? 'selected' : '' }}>Normal</option>
                                            <option value="0" {{ isset($user->physicalAttribute->physical_status) && $user->physicalAttribute->physical_status == '0' ? 'selected' : '' }}>Physically Challenged</option>
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Disability</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="disability" value="{{ $user->physicalAttribute->disability ?? '-' }}"/>  
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    @php
                        $spiritual_background = \App\Models\SpiritualBackground::where('user_id', $user->id)->first();
                        $religion = $spiritual_background->religion_id ?? "";
                        $caste = $spiritual_background->caste_id ?? "";
                        $sub_caste = $spiritual_background->sub_caste_id ?? "";
                    @endphp
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSeven">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
                    					Spiritual Background
                    				  </button>
                    				</h2>
                        <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                
                            <form action="{{ route('admin.member.spiritual_background_update', $user->id) }}" method="POST" id="spiritualBackgroundInfoForm">
                            @csrf 
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Religion</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="religion_id" name="religion" class="form-control" aria-required="true">
                                            <option value="">--Select Religion--</option>
                                            @php
                                                $religions = App\Models\Religion::where('status', 1)->get();
                                            @endphp
                                            @foreach ($religions as $value)
                                                <option value="{{ $value->id }}"
                                                    {{ $value->id == $religion ? 'selected' : '' }}>
                                                    {{ $value->name }}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Caste</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="caste_id" name="caste" class="form-control" aria-required="true">
                                            <option value="">--Select Caste--</option>
                                            <!-- Populated dynamically -->
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Subcaste</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="sub_caste_id" name="subcaste" class="form-control" aria-required="true">
                                            <option value="">--Select Subcaste--</option>
                                            <!-- Populated dynamically -->
                                        </select> 
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    @php
                        $astrology    = \App\Models\Astrology::where('user_id', $user->id)->first();
                        $sun_sign_id  = $astrology->sun_sign ?? "";
                        $moon_sign_id = $astrology->moon_sign ?? "";
                    @endphp
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingEight">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
                    					Astrology Information (Horoscope)
                    				  </button>
                    				</h2>
                        <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                            
                            <form action="{{ route('admin.member.astrology_update', $user->id) }}" method="POST" id="astrologyInfoForm">
                            @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Sun Sign</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="sun_sign" name="sun_sign" class="form-control">
                                            <option value="" disabled @if(is_null($user->astrology) || !$user->astrology->sun_sign) selected @endif>Select</option>
                                            @foreach ($raasis as $raasi)
                                                <option value="{{$raasi->raasi_id}}" @if(!is_null($user->astrology) && $user->astrology->sun_sign == $raasi->raasi_id) selected @endif>
                                                    {{$raasi->raasi}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Moon Sign</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="moon_sign" name="moon_sign" class="form-control" aria-required="true">
                                            <option value="">--Select Moon Sign--</option>
                                            <!-- Populated dynamically -->
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Lagnam</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="lagnam" name="lagnam" class="form-control">
                                            <option value="" disabled @if(is_null($user->astrology) || !$user->astrology->lagnam) selected @endif>Select</option>
                                            @foreach ($lagnams as $lagnam)
                                                <option value="{{$lagnam->lagnam_id}}" @if(!is_null($user->astrology) && $user->astrology->lagnam == $lagnam->lagnam_id) selected @endif>
                                                    {{$lagnam->lagnam}}
                                                </option>
                                            @endforeach
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Time of Birth </h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="time" class="form-control" name="time_of_birth" value="{{ isset($user->astrology) && $user->astrology->time_of_birth ? $user->astrology->time_of_birth : '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Have Dosham</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="have_dosham" name="have_dosham" class="form-control">
                                            <option value="" disabled {{ empty($user->astrology->have_dosham) ? 'selected' : '' }}>Select</option>
                                            <option value="0" {{ isset($user->astrology->have_dosham) && $user->astrology->have_dosham == '0' ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ isset($user->astrology->have_dosham) && $user->astrology->have_dosham == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="2" {{ isset($user->astrology->have_dosham) && $user->astrology->have_dosham == '2' ? 'selected' : '' }}>Don't Know</option>
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> City of Birth</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="city_of_birth" value="{{ $user->astrology->city_of_birth ?? '-' }}"/>  
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingNine">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
                    					Lifestyle Information
                    				  </button>
                    				</h2>
                        <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <form action="{{ route('admin.member.lifestyle_update', $user->id) }}" method="POST" id="lifestyleForm">
                                @csrf 
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Smoke</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="smoke" name="smoke" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($user->lifestyle)->smoke == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($user->lifestyle)->smoke == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($user->lifestyle)->smoke == 'Occasionally') selected @endif>Occasionally</option>
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Drink</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="drink" name="drink" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($user->lifestyle)->drink == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($user->lifestyle)->drink == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($user->lifestyle)->drink == 'Occasionally') selected @endif>Occasionally</option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Diet</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="diet" name="diet" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($user->lifestyle)->diet == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($user->lifestyle)->diet == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($user->lifestyle)->diet == 'Occasionally') selected @endif>Occasionally</option>
                                        </select>  
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
					
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTen">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
                    					Family Information
                    				  </button>
                    				</h2>
                        <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <form action="{{ route('admin.member.family_update', $user->id) }}" method="POST" id="familyInfoForm">
                                @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Family Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="family_status" name="family_status" class="form-control">
                                            <option value="" disabled @if(is_null($user->family) || !$user->family->family_status) selected @endif>Select</option>
                                            @foreach ($family_statuses as $family_status)
                                                <option value="{{$family_status->id}}" @if(!is_null($user->family) && $user->family->family_status == $family_status->id) selected @endif>
                                                    {{$family_status->name}}
                                                </option>
                                            @endforeach
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Family Value</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="family_value" name="family_value" class="form-control">
                                            <option value="" disabled @if(is_null($user->family) || !$user->family->family_value) selected @endif>Select</option>
                                            @foreach ($family_values as $family_value)
                                                <option value="{{$family_value->id}}" @if(!is_null($user->family) && $user->family->family_value == $family_value->id) selected @endif>
                                                    {{$family_value->name}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Family Type</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="family_type" name="family_type" class="form-control">
                                            <option value="" disabled @if(is_null($user->family) || !$user->family->family_type) selected @endif>Select</option>
                                            @foreach ($family_types as $family_type)
                                                <option value="{{$family_type->id}}" @if(!is_null($user->family) && $user->family->family_type == $family_type->id) selected @endif>
                                                    {{$family_type->name}}
                                                </option>
                                            @endforeach
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Poorvikam</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="poorvikam" value="{{ optional($user->family)->poorvikam ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">   About Family</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="about_family" class="form-control" value="{{ optional($user->family)->about_family ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Father Name</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="father" class="form-control" value="{{ optional($user->family)->father ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">   Father Occupation Details</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="father_occ_details" class="form-control" value="{{ optional($user->family)->father_occ_details ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">   Mother Name</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="mother" class="form-control" value="{{ optional($user->family)->mother ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Mother Occupation Details</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="mother_occ_details" class="form-control" value="{{ optional($user->family)->mother_occ_details ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">   No. of Sisters</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="no_of_sister" class="form-control" value="{{ optional($user->family)->no_of_sister ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  No. of Sisters Married</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="no_of_sister_married" class="form-control" value="{{ optional($user->family)->no_of_sister_married ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">No. of Brothers</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" name="no_of_brother" class="form-control" value="{{ optional($user->family)->no_of_brother ?? '-' }}"/>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  No. of Brothers Married</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<input type="text" class="form-control" name="no_of_brother_married" value="{{ optional($user->family)->no_of_brother_married ?? '-' }}"/>  
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingLast">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLast" aria-expanded="false" aria-controls="collapseLast">
                    					Partner Preference
                    				  </button>
                    				</h2>
                        <div id="collapseLast" class="accordion-collapse collapse" aria-labelledby="headingLast" data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                            <form action="{{ route('admin.member.partner_preference_update', $user->id) }}" method="POST" id="partnerPreferenceForm">
                            @csrf
                                <div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Marital Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
									<select id="marital_status" name="marital_status" class="form-control">
                                        <option value="" disabled @if(!optional($user->partner_preference)->marital_status) selected @endif>Select</option>
                                        @foreach ($marital_statuses as $marital_status)
                                            <option value="{{ $marital_status->id }}" 
                                                @if(optional($user->partner_preference)->marital_status == $marital_status->id) selected @endif>
                                                {{ $marital_status->name }}
                                            </option>
                                        @endforeach
                                    </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Degree</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="degree" name="degree" class="form-control">
                                            @foreach ($degrees as $degree)
                                                <option value="{{ $degree->degree_id }}" 
                                                    @if(optional($user->partner_preference)->degree == $degree->degree_id) selected @endif>
                                                    {{ $degree->degree_name }}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Occupation</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="occupation" name="occupation" class="form-control">
                                            <option value="" disabled @if(is_null($user->partner_preference) || !$user->partner_preference->occupation) selected @endif>Select</option>
                                            @foreach ($occupations as $occupation)
                                                <option value="{{$occupation->occupation_id}}" @if(!is_null($user->partner_preference) && $user->partner_preference->occupation == $occupation->occupation_id) selected @endif>
                                                    {{ $occupation->occupation }}
                                                </option>
                                            @endforeach
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Sector</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="sector" name="sector" class="form-control">
                                            <option value="" disabled @if(is_null($user->partner_preference) || !$user->partner_preference->sector) selected @endif>Select</option>
                                            @foreach ($sectors as $sector)
                                                <option value="{{$sector->id}}" @if(!is_null($user->partner_preference) && $user->partner_preference->sector == $sector->id) selected @endif>
                                                    {{ $sector->name }}
                                                </option>
                                            @endforeach
                                        </select> 
									</div>
								</div>
								
								@php
                                    $address    = \App\Models\PartnerPreference::where('user_id', $user->id)->first();
                                    $country_id = $address->country ?? "";
                                    $state_id   = $address->state ?? "";
                                    $city_id    = $address->city ?? "";
                                @endphp
                                
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">   Country</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="country_id" name="country" class="form-control" aria-required="true">
                                            <option value="">--Select Country--</option>
                                            @php
                                                $countries = App\Models\Country::where('status', 1)->get();
                                            @endphp
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ $country->id == $country_id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> State</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="state_id" name="state" class="form-control" aria-required="true">
                                            <option value="">--Select State--</option>
                                            <!-- Populated dynamically -->
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> City</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="city_id" name="city" class="form-control" aria-required="true">
                                            <option value="">--Select City--</option>
                                            <!-- Populated dynamically -->
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Body Type</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="body_type" name="body_type" class="form-control">
                                            <option value="" disabled {{ empty($user->partner_preference->body_type) ? 'selected' : '' }}>Select Body Type</option>
                                            <option value="Slim" {{ isset($user->partner_preference->body_type) && $user->partner_preference->body_type == 'Slim' ? 'selected' : '' }}>Slim</option>
                                            <option value="Athletic" {{ isset($user->partner_preference->body_type) && $user->partner_preference->body_type == 'Athletic' ? 'selected' : '' }}>Athletic</option>
                                            <option value="Average" {{ isset($user->partner_preference->body_type) && $user->partner_preference->body_type == 'Average' ? 'selected' : '' }}>Average</option>
                                            <option value="Heavy" {{ isset($user->partner_preference->body_type) && $user->partner_preference->body_type == 'Heavy' ? 'selected' : '' }}>Heavy</option>
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Physical Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="physical_status" name="physical_status" class="form-control">
                                            <option value="" disabled {{ empty($user->partner_preference->physical_status) ? 'selected' : '' }}>Select Physical Status</option>
                                            <option value="1" {{ isset($user->partner_preference->physical_status) && $user->partner_preference->physical_status == '1' ? 'selected' : '' }}>Normal</option>
                                            <option value="0" {{ isset($user->partner_preference->physical_status) && $user->partner_preference->physical_status == '0' ? 'selected' : '' }}>Physically Challenged</option>
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Complexion</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="complexion" name="complexion" class="form-control">
                                            <option value="" disabled {{ empty(optional($user->partner_preference)->complexion) ? 'selected' : '' }}>Select Complexion</option>
                                            <option value="Fair" {{ optional($user->partner_preference)->complexion == 'Fair' ? 'selected' : '' }}>Fair</option>
                                            <option value="Very Fair" {{ optional($user->partner_preference)->complexion == 'Very Fair' ? 'selected' : '' }}>Very Fair</option>
                                            <option value="Wheatish" {{ optional($user->partner_preference)->complexion == 'Wheatish' ? 'selected' : '' }}>Wheatish</option>
                                            <option value="Wheatish Brown" {{ optional($user->partner_preference)->complexion == 'Wheatish Brown' ? 'selected' : '' }}>Wheatish Brown</option>
                                            <option value="Dark" {{ optional($user->partner_preference)->complexion == 'Dark' ? 'selected' : '' }}>Dark</option>
                                        </select>  
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Have Dosham</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="have_dosham" name="have_dosham" class="form-control">
                                            <option value="" disabled {{ empty($user->partner_preference->dosham) ? 'selected' : '' }}>Select</option>
                                            <option value="0" {{ isset($user->partner_preference->dosham) && $user->partner_preference->dosham == '0' ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ isset($user->partner_preference->dosham) && $user->partner_preference->dosham == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="2" {{ isset($user->partner_preference->dosham) && $user->partner_preference->dosham == '2' ? 'selected' : '' }}>Doesn't Matter</option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Family Status</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="family_status" name="family_status" class="form-control">
                                            <option value="" disabled @if(is_null($user->partner_preference) || !$user->partner_preference->family_status) selected @endif>Select</option>
                                            @foreach ($family_statuses as $family_status)
                                                <option value="{{$family_status->id}}" @if(!is_null($user->partner_preference) && $user->partner_preference->family_status == $family_status->id) selected @endif>
                                                    {{$family_status->name}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">  Family Type</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="family_type" name="family_type" class="form-control">
                                            <option value="" disabled @if(is_null($user->partner_preference) || !$user->partner_preference->family_type) selected @endif>Select</option>
                                            @foreach ($family_types as $family_type)
                                                <option value="{{$family_type->id}}" @if(!is_null($user->partner_preference) && $user->partner_preference->family_type == $family_type->id) selected @endif>
                                                    {{$family_type->name}}
                                                </option>
                                            @endforeach
                                        </select>
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Smoke Habit</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="smoking_habit" name="smoking_habit" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($user->partner_preference)->smoking_habit == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($user->partner_preference)->smoking_habit == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($user->partner_preference)->smoking_habit == 'Occasionally') selected @endif>Occasionally</option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0"> Drink Habit</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="drinking_habit" name="drinking_habit" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($user->partner_preference)->drinking_habit == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($user->partner_preference)->drinking_habit == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($user->partner_preference)->drinking_habit == 'Occasionally') selected @endif>Occasionally</option>
                                        </select> 
									</div>
								</div>
								<div class="row mb-3">
									<div class="col-sm-3">
										<h6 class="mb-0">Diet Habit</h6>
									</div>
									<div class="col-sm-9 text-secondary">
										<select id="diet_habit" name="diet_habit" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($user->partner_preference)->diet_habit == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($user->partner_preference)->diet_habit == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($user->partner_preference)->diet_habit == 'Occasionally') selected @endif>Occasionally</option>
                                        </select>
									</div>
								</div>
                                <div class="btn-box d-flex justify-content-end">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </form>
                                
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <style>
                        .main-images-upload-profile a {
                            padding: 12px 18px;
                            background: #fff;
                            border: 1px solid #29abe2;
                            border-radius: 13px;
                            font-family: "DM Sans", sans-serif !important;
                            z-index: 99;
                            font-weight: 600;
                            color: #29abe2;
                        }
                        .delete-image-btn {
                            background: #d90000;
                            border-radius: 8px;
                            color: #fff;
                            padding: 2px 10px;
                            border: unset;
                        }
                    </style>
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingGallery">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGallery" aria-expanded="false" aria-controls="collapseGallery">
                    					Photos & Horoscope
                    				  </button>
                    				</h2>
                        <div id="collapseGallery" class="accordion-collapse collapse" aria-labelledby="headingGallery" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                              <!--content start-->
                              @php $base_url = config('app.url'); $user = \App\Models\User::find($user->id); $default_photo = ($user->member && $user->member->gender == '2') ? $base_url . '/default_images/female.png' : $base_url . '/default_images/male.png';
                                $profile_photo = $user && $user->photo ? $base_url . '/profile_images/' . $user->photo : $default_photo; @endphp
                                
                                <div class="main-profile">
                                   <div class="row">
                                       <div class="col-lg-6">
                                            <div class="main-img-set">
                                        <a href="{{ $profile_photo }}"><img src="{{ $profile_photo }}" alt="Profile Photo" id="profileImage"></a>
                                        <div class="icons-editeds">
                                            <a href="javascript:void(0);" onclick="document.getElementById('profile-image-upload').click();">
                                                <i class="lni lni-pencil"></i>
                                            </a>
                                            <!-- Hidden file input for uploading a single image -->
                                            <input type="file" id="profile-image-upload" name="profile_image" style="display:none" accept="image/*" onchange="submitImageFormProfile()">
                                        </div>
                                    </div>
                                       </div>
                                   </div>
                                </div>
                                <div class="main-content-seg mt-5">
                                
                                    <div class="main-images-upload-profile">
                                        <div class="mb-5">
                                            <a href="javascript:void(0);" onclick="document.getElementById('image-upload').click();">
                                            <i class="lni lni-pencil"></i> Add Gallery
                                        </a>
                                        </div>
                                        <!-- Hidden file input for uploading multiple images -->
                                        <input type="file" id="image-upload" name="images[]" style="display:none" multiple onchange="submitImageForm()">
                                    </div>
                                
                                    @php $images = App\Models\Upload::where('type', 'gallery')->where('user_id', $user->id)->get(); @endphp
                                
                                    <div class="profile-horscope">
                                        <div class="row" id="image-gallery">
                                            @foreach($images as $image)
                                            <div class="col-lg-4 marg-btm-20" id="image-{{ $image->id }}">
                                                <div class="img-box">
                                                    <a href="{{ url('' . $image->image_path) }}"> <img src="{{ url('' . $image->image_path) }}" alt="Image" style="width: 100%;"></a>
                                                </div>
                                                <button class="delete-image-btn" data-id="{{ $image->id }}" onclick="deleteImage({{ $image->id }})"><i class="fa fa-trash" aria-hidden="true"></i>&nbsp;Delete</button>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                
                                    <hr class="mb-5">
                                
                                    <div class="main-images-upload-profile">
                                       <div class="mb-5">
                                            <a href="javascript:void(0);" onclick="document.getElementById('horoscope-upload').click();">
                                            <i class="fa fa-images"></i> Add Horoscope
                                        </a>
                                       </div>
                                        <!-- Hidden file input for uploading multiple images -->
                                        <input type="file" id="horoscope-upload" name="horoscope[]" style="display:none" multiple onchange="submitImageForm2()">
                                    </div>
                                    @php $horoscope_images = App\Models\Upload::where('type', 'horoscope')->where('user_id', $user->id)->get(); @endphp
                                
                                
                                
                                    <div class="profile-horscope">
                                        <div class="row" id="horoscope-gallery">
                                            @foreach($horoscope_images as $image)
                                            <div class="col-lg-4 marg-btm-20" id="image-{{ $image->id }}">
                                                <div class="horoscope-img">
                                                    <a href="{{ url('' . $image->image_path) }}" data-fancybox="gallery1"><img src="{{ url('' . $image->image_path) }}" alt="Image" style="width: 100%;"></a>
                                                </div>
                                                <button class="delete-image-btn" data-id="{{ $image->id }}" onclick="deleteImage({{ $image->id }})"><i class="fa fa-trash" aria-hidden="true"></i>&nbsp;Delete</button>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                
                                
                                
                                </div>
                              <!--content end-->
                            </div>
                        </div>
                    </div>
                    
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingIdproof">
                    				  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseIdproof" aria-expanded="false" aria-controls="collapseIdproof">
                    					Id Proof
                    				  </button>
                    				</h2>
                        <div id="collapseIdproof" class="accordion-collapse collapse" aria-labelledby="headingIdproof" data-bs-parent="#accordionExample">
                            <div class="accordion-body"> 
                                  <form method="post" action="{{ route('admin.member.id_proof_update', $user->id) }}" id="idVerificationInfoForm" enctype="multipart/form-data">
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
                                        
                                        <div class="col-lg-6">
                                            
                                        </div>
                                
                                        <!-- Front Image -->
                                        <div class="col-lg-6 mt-3">
                                            <div class="form-group">
                                                <label for="front_photo"><i class="fa fa-file-image"></i> Front Image</label>
                                                <input type="file" id="front_photo" name="front_photo" class="form-control">
                                                <small class="error-text text-danger"></small>
                                                @if(!empty($user->front_photo)) 
                                                    <img src="{{ url('id_proof_images/'.$user->front_photo) }}" alt="Front Image" class="img-thumbnail mb-2 mt-2" width="100">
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
                                                    <img src="{{ url('id_proof_images/'.$user->back_photo) }}" alt="Back Image" class="img-thumbnail mb-2 mt-2" width="100">
                                                @endif
                                            </div>
                                        </div>
                                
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

<!-- Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
function submitImageFormProfile() {
    const fileInput = document.getElementById('profile-image-upload');
    if (fileInput.files.length === 0) {
        alert('Please select an image before uploading.');
        return;
    }

    // Show confirmation alert
    if (!confirm('Are you sure you want to update your profile image?')) {
        fileInput.value = ''; // Reset the input
        return;
    }

    const formData = new FormData();
    formData.append('profile_image', fileInput.files[0]);

    // Append the user ID to the form data
    const userId = @json($user->id);  // Get the user ID from the server-side
    formData.append('user_id', userId);

    // Use the route name (update with your correct route name)
    const updateProfileImageUrl = "{{ route('admin.profile.image.upload') }}";

    fetch(updateProfileImageUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Use Toastr to show a success message
                toastr.success("Profile image has been updated successfully.", "Success", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });

                // Update the profile image preview
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('profileImage').src = e.target.result;
                };
                reader.readAsDataURL(fileInput.files[0]);
            } else {
                toastr.error("Failed to update profile image. Please try again.", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            toastr.error("An error occurred while updating the profile image.", "Error", {
                timeOut: 7000,
                closeButton: true,
                progressBar: true
            });
        });
}
</script>

<script>
    const imageUploadUrl = @json(route('admin.gallery.update')); // URL for image upload
    const imageUploadUrlHoroscope = @json(route('admin.horoscope.update')); // URL for image upload
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const appUrl = @json(env('APP_URL')); // Get the APP_URL from the environment

    function submitImageForm() {
        let formData = new FormData();
        let imageFiles = document.getElementById('image-upload').files;
        const userId = @json($user->id);  // Get the user ID from the server-side
    
        for (let i = 0; i < imageFiles.length; i++) {
            formData.append('images[]', imageFiles[i]);  
        }
    
        formData.append('user_id', userId);  // Append the user ID to the form data
    
        let xhr = new XMLHttpRequest();
        xhr.open('POST', imageUploadUrl, true);
    
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
    
        xhr.onload = function() {
            if (xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);
                if (response.status) {
                    // Display the uploaded images
                    displayUploadedImages(response.data); 
                    toastr.success("Gallery images have been updated successfully.", "Success", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                } else {
                    toastr.error("Failed to upload images", "Error", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                }
            } else {
                toastr.error("Failed to upload images", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            }
        };
        xhr.send(formData);
    }

    function displayUploadedImages(images) {
        const galleryContainer = document.getElementById('image-gallery');

        images.forEach(image => {
            let imageElement = document.createElement('div');
            imageElement.classList.add('col-lg-4', 'marg-btm-20');
            imageElement.id = 'image-' + image.id;

            let img = document.createElement('img');

            img.src = appUrl + '/gallery_images/' + image.name;
            img.alt = image.name;
            img.style.width = '100%';
            img.style.height = 'auto';

            let deleteButton = document.createElement('button');
            deleteButton.classList.add('delete-image-btn');
            deleteButton.textContent = 'Delete';
            deleteButton.onclick = function() { deleteImage(image.id); };

            imageElement.appendChild(img);
            imageElement.appendChild(deleteButton);

            galleryContainer.appendChild(imageElement);
        });
    }
    
    function submitImageForm2() {
        let formData = new FormData();
        let imageFiles = document.getElementById('horoscope-upload').files;
        const userId = @json($user->id);  // Get the user ID from the server-side
    
        for (let i = 0; i < imageFiles.length; i++) {
            formData.append('horoscope[]', imageFiles[i]);  // 'horoscope[]' allows multiple files
        }
    
        formData.append('user_id', userId);  // Append the user ID to the form data
    
        let xhr = new XMLHttpRequest();
        xhr.open('POST', imageUploadUrlHoroscope, true);
    
        xhr.setRequestHeader('X-CSRF-TOKEN', csrfToken);
    
        xhr.onload = function() {
            if (xhr.status === 200) {
                let response = JSON.parse(xhr.responseText);
                if (response.status) {
                    // Display the uploaded images
                    displayUploadedImages2(response.data); 
                    toastr.success("Horoscope images have been updated successfully.", "Success", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                } else {
                    toastr.error("Failed to upload images", "Error", {
                        timeOut: 7000,
                        closeButton: true,
                        progressBar: true
                    });
                }
            } else {
                toastr.error("Failed to upload images", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            }
        };
        xhr.send(formData);
    }
    
    function displayUploadedImages2(images) {
        const galleryContainer = document.getElementById('horoscope-gallery');

        images.forEach(image => {
            let imageElement = document.createElement('div');
            imageElement.classList.add('col-lg-4', 'marg-btm-20');
            imageElement.id = 'image-' + image.id;

            let img = document.createElement('img');

            img.src = appUrl + '/horoscope_images/' + image.name;
            img.alt = image.name;
            img.style.width = '100%';
            img.style.height = 'auto';

            let deleteButton = document.createElement('button');
            deleteButton.classList.add('delete-image-btn');
            deleteButton.textContent = 'Delete';
            deleteButton.onclick = function() { deleteImage(image.id); };

            imageElement.appendChild(img);
            imageElement.appendChild(deleteButton);

            galleryContainer.appendChild(imageElement);
        });
    }

    function deleteImage(imageId) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const userId = @json($user->id);  
    
        const deleteUrl = @json(route('admin.image.delete'));  
    
        $.ajax({
            url: deleteUrl,
            type: 'DELETE',
            data: {
                image_id: imageId,
                user_id: userId,
                _token: csrfToken  
            },
            success: function(response) {
                if (response.status) {
                    const imageElement = document.getElementById('image-' + imageId);
                    if (imageElement) {
                        imageElement.remove();  
                    }
                    toastr.success(response.message, "Success", { 
                        timeOut: 7000, 
                        closeButton: true, 
                        progressBar: true 
                    });
                } else {
                    toastr.error(response.message, "Error", { 
                        timeOut: 7000, 
                        closeButton: true, 
                        progressBar: true 
                    });
                }
            },
            error: function() {
                toastr.error('Failed to delete the image.', "Error", { 
                    timeOut: 7000, 
                    closeButton: true, 
                    progressBar: true 
                });
            }
        });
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


<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateStates(countryId, selectedStateId = null) {
            if (countryId) {
                $.ajax({
                    url: `${baseUrl}/get-all-states/${countryId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#permanent_state_id').empty().append('<option value="">--Select State--</option>');
                        $.each(data, function (key, value) {
                            $('#permanent_state_id').append(`<option value="${value.id}" ${value.id == selectedStateId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateCities(stateId, selectedCityId = null) {
            if (stateId) {
                $.ajax({
                    url: `${baseUrl}/get-all-cities/${stateId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#permanent_city_id').empty().append('<option value="">--Select City--</option>');
                        $.each(data, function (key, value) {
                            $('#permanent_city_id').append(`<option value="${value.id}" ${value.id == selectedCityId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateLocations(cityId, selectedLocationId = null) {
            if (cityId) {
                $.ajax({
                    url: `${baseUrl}/get-all-locations/${cityId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#permanent_location_id').empty().append('<option value="">--Select Location--</option>');
                        $.each(data, function (key, value) {
                            $('#permanent_location_id').append(`<option value="${value.id}" ${value.id == selectedLocationId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate states, cities, and locations on page load if pre-selected
        populateStates('{{ $permanent_country_id }}', '{{ $permanent_state_id }}');
        populateCities('{{ $permanent_state_id }}', '{{ $permanent_city_id }}');
        populateLocations('{{ $permanent_city_id }}', '{{ $permanent_location_id }}');

        // Country change
        $('#permanent_country_id').change(function () {
            populateStates($(this).val());
        });

        // State change
        $('#permanent_state_id').change(function () {
            populateCities($(this).val());
        });

        // City change
        $('#permanent_city_id').change(function () {
            populateLocations($(this).val());
        });
    });
</script>

<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateStates(countryId, selectedStateId = null) {
            if (countryId) {
                $.ajax({
                    url: `${baseUrl}/get-all-states/${countryId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#present_state_id').empty().append('<option value="">--Select State--</option>');
                        $.each(data, function (key, value) {
                            $('#present_state_id').append(`<option value="${value.id}" ${value.id == selectedStateId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateCities(stateId, selectedCityId = null) {
            if (stateId) {
                $.ajax({
                    url: `${baseUrl}/get-all-cities/${stateId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#present_city_id').empty().append('<option value="">--Select City--</option>');
                        $.each(data, function (key, value) {
                            $('#present_city_id').append(`<option value="${value.id}" ${value.id == selectedCityId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate states, cities, and locations on page load if pre-selected
        populateStates('{{ $present_country_id }}', '{{ $present_state_id }}');
        populateCities('{{ $present_state_id }}', '{{ $present_city_id }}');

        // Country change
        $('#present_country_id').change(function () {
            populateStates($(this).val());
        });

        // State change
        $('#present_state_id').change(function () {
            populateCities($(this).val());
        });
    });
</script>


<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateCastes(ReligionId, selectedCasteId = null) {
            if (ReligionId) {
                $.ajax({
                    url: `${baseUrl}/get-all-castes/${ReligionId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#caste_id').empty().append('<option value="">--Select Caste--</option>');
                        $.each(data, function (key, value) {
                            $('#caste_id').append(`<option value="${value.id}" ${value.id == selectedCasteId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateSubCastes(CasteId, selectedSubCasteId = null) {
            if (CasteId) {
                $.ajax({
                    url: `${baseUrl}/get-all-subcastes/${CasteId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#sub_caste_id').empty().append('<option value="">--Select SubCaste--</option>');
                        $.each(data, function (key, value) {
                            $('#sub_caste_id').append(`<option value="${value.id}" ${value.id == selectedSubCasteId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate castes, sub-castes, and locations on page load if pre-selected
        populateCastes('{{ $religion }}', '{{ $caste }}');
        populateSubCastes('{{ $caste }}', '{{ $sub_caste }}');

        // Country change
        $('#religion_id').change(function () {
            populateCastes($(this).val());
        });

        // State change
        $('#caste_id').change(function () {
            populateSubCastes($(this).val());
        });
    });
</script>


<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateMoonSign(sunSignId, selectedMoonSignId = null) {
            if (sunSignId) {
                $.ajax({
                    url: `${baseUrl}/get-all-moonsign/${sunSignId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (response) {
                        $('#moon_sign').empty().append('<option value="">--Select Moon Sign--</option>');
                    
                        // Iterate through the data array
                        $.each(response.data, function (key, value) {
                            $('#moon_sign').append(
                                `<option value="${value.id}" ${parseInt(value.id) === parseInt(selectedMoonSignId) ? 'selected' : ''}>${value.name}</option>`
                            );
                        });
                    }
                });
            }
        }
        

        populateMoonSign('{{ $sun_sign_id }}', '{{ $moon_sign_id }}');

        $('#sun_sign').change(function () {
            populateMoonSign($(this).val());
        });
    });
</script>

<script>
    $(document).ready(function () {
        let baseUrl = "{{ url('/') }}";

        function populateStates(countryId, selectedStateId = null) {
            if (countryId) {
                $.ajax({
                    url: `${baseUrl}/get-all-states/${countryId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#state_id').empty().append('<option value="">--Select State--</option>');
                        $.each(data, function (key, value) {
                            $('#state_id').append(`<option value="${value.id}" ${value.id == selectedStateId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        function populateCities(stateId, selectedCityId = null) {
            if (stateId) {
                $.ajax({
                    url: `${baseUrl}/get-all-cities/${stateId}`,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('#city_id').empty().append('<option value="">--Select City--</option>');
                        $.each(data, function (key, value) {
                            $('#city_id').append(`<option value="${value.id}" ${value.id == selectedCityId ? 'selected' : ''}>${value.name}</option>`);
                        });
                    }
                });
            }
        }

        // Populate states, cities, and locations on page load if pre-selected
        populateStates('{{ $country_id }}', '{{ $state_id }}');
        populateCities('{{ $state_id }}', '{{ $city_id }}');

        // Country change
        $('#country_id').change(function () {
            populateStates($(this).val());
        });

        // State change
        $('#state_id').change(function () {
            populateCities($(this).val());
        });
    });
</script>


@endsection