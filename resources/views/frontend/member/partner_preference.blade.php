@extends('frontend.app.layout') @section('content')

<style>
    .login-page {
        padding: 60px 0px;
        background: #efefef;
    }

    .login-page .login-detail {
        box-shadow: 0px 5px 16px 0px #080F340F;
        border-radius: 15px;
        background: white;
    }

    .login-page .login-detail .login-left {
        background: var(--style-2, linear-gradient(111deg, #29abe2 -1.4%, #00425E 91.89%));
        border-radius: 15px 0px 0px 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
    }

    .login-page .login-detail .login-right {
        padding: 25px;
    }

    .login-page .login-detail .login-right .form-label {
        color: #29abe2;
    }

    .login-page .login-detail .login-right .form-control {
        padding: 8px;
    }

    .login-page .login-detail .login-right .login-title {
        font-size: 25px;
        font-weight: 700;
        line-height: 32.55px;
        letter-spacing: 0.07em;
        text-align: left;
        text-transform: uppercase;
        background: linear-gradient(111.43deg, #29abe2 -1.4%, #00425E 91.89%);
        background-clip: text;
        -webkit-background-clip: text;
        color: transparent !important;
    }
</style>
<style type="text/css">
    .main-menu .navigation>li>a {
        text-transform: unset !important;
        color: #000;
    }

    .main-header .outer-container {
        position: unset;
    }

    .main-header.home-1 .menu-area .mobile-nav-toggler .icon-bar {
        background: #000;
    }

    @media only screen and (min-width: 1200px) and (max-width: 1300px) {
        .main-menu .navigation>li {
            margin: 0px 10px;
        }

        .header-dashboard {
            padding: 35px 0px 0px 18px;
        }

        .sticky-header .main-menu .navigation>li>a {
            padding: 40px 9px !important;
        }

        .header-dashboard .header-account .box-avatar {
            margin-right: 10px;
        }
    }

    @media only screen and (min-width: 1301px) and (max-width: 1400px) {

        .main-menu .navigation>li {
            margin: 0px 16px;
        }

        .sticky-header .main-menu .navigation>li>a {
            padding: 40px 16px !important;
        }

        .header-dashboard {
            padding: 35px 0px 0px 18px;
        }
    }
</style>


@php $member = \App\Models\User::find(Auth::user()->id); @endphp


<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    <div class="container cont">
        <div class="row">

            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar')

            </div>
            <div class="col-lg-6">

                <div class="main-content-seg radius">

                    <!--<div class="verify-se">
                        <svg class="iconedss" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 60">
                            <circle class="circleed" cx="30" cy="30" r="30" fill="none" />
                            <path class="checksss" fill="none" d="m12.5 28l10.0 13 24-22.2" />
                        </svg>

                        <p><span>Verify your profile </span> using Govt ID proofs and get a badge to look genuine.</p>
                    </div>-->
                    
                    <div class="verify-basic">
                        <form action="{{ route('member.partner_preference_update', $member->id) }}" method="POST" id="partnerPreferenceForm">
                            @csrf
                            
                            <div class="verify-basic-set">
                                <div>
                                    <h3>Partner Preference</h3>
                                    </br>
                                </div>
                                <div class="btn-box">
                                    <button type="submit"><i class="fa fa-pencil-alt"></i> Update</button>
                                </div>
                            </div>
                            
                            
                    
                            <div class="row">
                                
                                <!-- About  -->
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label for="about"><i class="fa fa-info-circle"></i> About</label>
                                        <textarea id="about" name="about" class="form-control" rows="4">{{ $member->partner_preference->about ?? '' }}</textarea>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="marital_status"><i class="fa fa-users"></i> Marital Status</label>
                                        <select id="marital_status" name="marital_status" class="form-control">
                                            <option value="" disabled @if(!optional($member->partner_preference)->marital_status) selected @endif>Select</option>
                                            @foreach ($marital_statuses as $marital_status)
                                                <option value="{{ $marital_status->id }}" 
                                                    @if(optional($member->partner_preference)->marital_status == $marital_status->id) selected @endif>
                                                    {{ $marital_status->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                <div class="col-lg-6">    
                                    <div class="form-group">
                                        <label for="degree"><i class="fa fa-graduation-cap"></i> Degree</label>
                                        <select id="degree" name="degree" class="form-control">
                                            <option value="" disabled @if(is_null($member->partner_preference) || !$member->partner_preference->degree) selected @endif>Select</option>
                                            @foreach ($degree as $degree)
                                                <option value="{{$degree->degree_id}}" @if(!is_null($member->partner_preference) && $member->partner_preference->degree == $degree->degree_id) selected @endif>
                                                    {{$degree->degree_name}}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                            
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="occupation"><i class="fa fa-briefcase"></i> Occupation</label>
                                        <select id="occupation" name="occupation" class="form-control">
                                            <option value="" disabled @if(is_null($member->partner_preference) || !$member->partner_preference->occupation) selected @endif>Select</option>
                                            @foreach ($occupation as $occupation)
                                                <option value="{{$occupation->occupation_id}}" @if(!is_null($member->partner_preference) && $member->partner_preference->occupation == $occupation->occupation_id) selected @endif>
                                                    {{ $occupation->occupation }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                <div class="col-lg-6">    
                                    <div class="form-group">
                                        <label for="sector"><i class="fa fa-industry"></i> Sector</label>
                                        <select id="sector" name="sector" class="form-control">
                                            <option value="" disabled @if(is_null($member->partner_preference) || !$member->partner_preference->sector) selected @endif>Select</option>
                                            @foreach ($sector as $sector)
                                                <option value="{{$sector->id}}" @if(!is_null($member->partner_preference) && $member->partner_preference->sector == $sector->id) selected @endif>
                                                    {{ $sector->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                @php
                                    $address    = \App\Models\PartnerPreference::where('user_id', $member->id)->first();
                                    $country_id = $address->country ?? "";
                                    $state_id   = $address->state ?? "";
                                    $city_id    = $address->city ?? "";
                                @endphp
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="country_id"><i class="fa fa-globe"></i> Country</label>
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
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                        
                                <!-- State Select Option -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="state_id"><i class="fa fa-map-marker"></i> State</label>
                                        <select id="state_id" name="state" class="form-control" aria-required="true">
                                            <option value="">--Select State--</option>
                                            <!-- Populated dynamically -->
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                        
                                <!-- City Select Option -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="city_id"><i class="fa fa-city"></i> City</label>
                                        <select id="city_id" name="city" class="form-control" aria-required="true">
                                            <option value="">--Select City--</option>
                                            <!-- Populated dynamically -->
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="body_type"><i class="fa fa-balance-scale"></i> Body Type</label>
                                        <select id="body_type" name="body_type" class="form-control">
                                            <option value="" disabled {{ empty($member->partner_preference->body_type) ? 'selected' : '' }}>Select Body Type</option>
                                            <option value="Slim" {{ isset($member->partner_preference->body_type) && $member->partner_preference->body_type == 'Slim' ? 'selected' : '' }}>Slim</option>
                                            <option value="Athletic" {{ isset($member->partner_preference->body_type) && $member->partner_preference->body_type == 'Athletic' ? 'selected' : '' }}>Athletic</option>
                                            <option value="Average" {{ isset($member->partner_preference->body_type) && $member->partner_preference->body_type == 'Average' ? 'selected' : '' }}>Average</option>
                                            <option value="Heavy" {{ isset($member->partner_preference->body_type) && $member->partner_preference->body_type == 'Heavy' ? 'selected' : '' }}>Heavy</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="physical_status"><i class="fa fa-wheelchair"></i> Physical Status</label>
                                        <select id="physical_status" name="physical_status" class="form-control">
                                            <option value="" disabled {{ empty($member->partner_preference->physical_status) ? 'selected' : '' }}>Select Physical Status</option>
                                            <option value="1" {{ isset($member->partner_preference->physical_status) && $member->partner_preference->physical_status == '1' ? 'selected' : '' }}>Normal</option>
                                            <option value="0" {{ isset($member->partner_preference->physical_status) && $member->partner_preference->physical_status == '0' ? 'selected' : '' }}>Physically Challenged</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="complexion"><i class="fa fa-sun"></i> Complexion</label>
                                        <select id="complexion" name="complexion" class="form-control">
                                            <option value="" disabled {{ empty(optional($member->partner_preference)->complexion) ? 'selected' : '' }}>Select Complexion</option>
                                            <option value="Fair" {{ optional($member->partner_preference)->complexion == 'Fair' ? 'selected' : '' }}>Fair</option>
                                            <option value="Very Fair" {{ optional($member->partner_preference)->complexion == 'Very Fair' ? 'selected' : '' }}>Very Fair</option>
                                            <option value="Wheatish" {{ optional($member->partner_preference)->complexion == 'Wheatish' ? 'selected' : '' }}>Wheatish</option>
                                            <option value="Wheatish Brown" {{ optional($member->partner_preference)->complexion == 'Wheatish Brown' ? 'selected' : '' }}>Wheatish Brown</option>
                                            <option value="Dark" {{ optional($member->partner_preference)->complexion == 'Dark' ? 'selected' : '' }}>Dark</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>

                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="have_dosham"><i class="fa fa-exclamation-circle"></i> Have Dosham</label>
                                        <select id="have_dosham" name="have_dosham" class="form-control">
                                            <option value="" disabled {{ empty($member->partner_preference->dosham) ? 'selected' : '' }}>Select</option>
                                            <option value="0" {{ isset($member->partner_preference->dosham) && $member->partner_preference->dosham == '0' ? 'selected' : '' }}>No</option>
                                            <option value="1" {{ isset($member->partner_preference->dosham) && $member->partner_preference->dosham == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="2" {{ isset($member->partner_preference->dosham) && $member->partner_preference->dosham == '2' ? 'selected' : '' }}>Doesn't Matter</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                    <small class="error-text text-danger"></small>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="family_status"><i class="fa fa-home"></i> Family Status</label>
                                        <select id="family_status" name="family_status" class="form-control">
                                            <option value="" disabled @if(is_null($member->partner_preference) || !$member->partner_preference->family_status) selected @endif>Select</option>
                                            @foreach ($family_status as $family_status)
                                                <option value="{{$family_status->id}}" @if(!is_null($member->partner_preference) && $member->partner_preference->family_status == $family_status->id) selected @endif>
                                                    {{$family_status->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="family_type"><i class="fa fa-users"></i> Family Type</label>
                                        <select id="family_type" name="family_type" class="form-control">
                                            <option value="" disabled @if(is_null($member->partner_preference) || !$member->partner_preference->family_type) selected @endif>Select</option>
                                            @foreach ($family_type as $family_type)
                                                <option value="{{$family_type->id}}" @if(!is_null($member->partner_preference) && $member->partner_preference->family_type == $family_type->id) selected @endif>
                                                    {{$family_type->name}}
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                
                                <!-- Smoke -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="smoking_habit"><i class="fa fa-smoking"></i> Smoke</label>
                                        <select id="smoking_habit" name="smoking_habit" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($member->partner_preference)->smoking_habit == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($member->partner_preference)->smoking_habit == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($member->partner_preference)->smoking_habit == 'Occasionally') selected @endif>Occasionally</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                    
                                <!-- Drink -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="drinking_habit"><i class="fa fa-wine-glass"></i> Drink</label>
                                        <select id="drinking_habit" name="drinking_habit" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($member->partner_preference)->drinking_habit == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($member->partner_preference)->drinking_habit == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($member->partner_preference)->drinking_habit == 'Occasionally') selected @endif>Occasionally</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                    
                                <!-- Diet -->
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label for="diet_habit"><i class="fa fa-leaf"></i> Diet</label>
                                        <select id="diet_habit" name="diet_habit" class="form-control">
                                            <option value="" disabled selected>Select</option>
                                            <option value="No" @if(optional($member->partner_preference)->diet_habit == 'No') selected @endif>No</option>
                                            <option value="Yes" @if(optional($member->partner_preference)->diet_habit == 'Yes') selected @endif>Yes</option>
                                            <option value="Occasionally" @if(optional($member->partner_preference)->diet_habit == 'Occasionally') selected @endif>Occasionally</option>
                                        </select>
                                        <small class="error-text text-danger"></small>
                                    </div>
                                </div>
                                
                                
                            </div>
                        </form>
                    </div>



                </div>




            </div>
            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar2')
            </div>
        </div>
</section>



<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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

<script>
    document.getElementById('partnerPreferenceForm').addEventListener('submit', function (event) {
        event.preventDefault(); 
        let isValid = true;
    
        // Clear all previous error messages
        document.querySelectorAll('.error-text').forEach(el => el.textContent = '');
    
        // Define fields for validation
        const fields = [
            { id: 'marital_status', message: 'Marital status is required' },
            { id: 'degree', message: 'Degree is required' },
            { id: 'occupation', message: 'Occupation is required' },
            { id: 'country_id', message: 'Country is required' },
            { id: 'state_id', message: 'State is required' },
            { id: 'city_id', message: 'City is required' },
            { id: 'have_dosham', message: 'Dosham is required' },
            { id: 'family_status', message: 'Family status is required' },
            { id: 'smoking_habit', message: 'Smoking habit is required' },
            { id: 'drinking_habit', message: 'Drinking habit is required' },
            { id: 'diet_habit', message: 'Diet habit is required' },
        ];
    
        fields.forEach(field => {
            const input = document.getElementById(field.id);
            const errorMessageElement = input.nextElementSibling; // Ensure this is the correct place for the error message
    
            // Check if input is empty
            if (!input.value.trim()) {
                isValid = false;
                if (errorMessageElement) {
                    errorMessageElement.textContent = field.message;
                }
            }
        });
    
        // Submit the form if all validations pass
        if (isValid) {
            this.submit();
        }
    });
    
    // Add event listeners to fields to clear errors on user input
    ['marital_status', 'degree','occupation','country_id','state_id','city_id','have_dosham','family_status','smoking_habit','drinking_habit','diet_habit'].forEach(fieldId => {
        const field = document.getElementById(fieldId);
    
        field.addEventListener('input', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = ''; // Clear error if value is entered
            }
        });
    
        field.addEventListener('change', () => {
            const errorMessageElement = field.nextElementSibling;
            if (field.value.trim() && errorMessageElement) {
                errorMessageElement.textContent = ''; // Clear error if value is changed
            }
        });
    });
</script>

@endsection