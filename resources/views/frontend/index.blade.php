@extends('frontend.app.layout')
@section('content')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <section class="banner-section"
        style="background-image: url(<?php echo url(''); ?>/frontend/images/webimages/banner-bg.png);">
        <div class="bg-layer"></div>

        <style>


            input[type="date"]::-webkit-calendar-picker-indicator {
                filter: invert(100%);
            }

            .contact-sectionss .contact-form-area .form-inner .form-group .select2-container {
                position: relative;
                width: 100%;
                height: 40px;
                background: #fff0;
                padding: 5px 10px 5px 10px;
                font-size: 14px;
                font-weight: 500;
                color: #fff;
                border-radius: 5px;
                border: 1px solid #fff;
                box-shadow: 0 0px 20px 0px rgba(0, 0, 0, 0.1);
                transition: all 500ms ease;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow b {
                border-color: #fff3f3 transparent transparent transparent;
            }

            .select2-container--default .select2-selection--single .select2-selection__arrow {
                height: 32px;
                position: absolute;
                top: 4px;
                right: 4px;
                width: 20px;
                color: #fff;
            }

            .select2-container--default .select2-selection--single {
                background-color: unset !important;
                border: unset !important;
                border-radius: unset !important;
                color: #fff;
            }

            .select2-container--default .select2-selection--single .select2-selection__placeholder {
                color: #ffffff !important;
            }

            .select2-container--default .select2-selection--single .select2-selection__rendered {
                color: #ffffff !important;
                line-height: 28px;
            }

            .select2-container--default .select2-selection--single .select2-selection__clear {
                color: #ffffff;
                line-height: 28px;
            }
        </style>

        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12 content-column contact-sectionss">
                    <div class="content-box">
                        @if (session('success'))
                            <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
                            @endif @if (session('danger'))
                                <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
                            @endif

                            <script>
                                setTimeout(function() {
                                    $('#successMessage').fadeOut('slow');
                                }, 5000);

                                setTimeout(function() {
                                    $('#dangerMessage').fadeOut('slow');
                                }, 5000);
                            </script>
                            <div class="contact-form-area">
                                <h3 class=" form-reg">Create Your Account</h3>
                                <div class="form-inner">
                                    @if (Auth::Check())
                                        <form action="{{ route('member.listing') }}" method="get" class="default-form">
                                            @csrf
                                            <div class="row">

                                                <!-- Age From -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Age From</label>
                                                        <input type="text" class="form-control" name="age_from">
                                                    </div>
                                                </div>

                                                <!-- Age To -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Age To</label>
                                                        <input type="text" class="form-control" name="age_to">
                                                    </div>
                                                </div>

                                                <!-- Member Id -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Member Id</label>
                                                        <input type="text" class="form-control" name="member_code">
                                                    </div>
                                                </div>

                                                <!-- Marital Status -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Marital Status <span> * </span></label>
                                                        @php $marital_statuses = \App\Models\MaritalStatus::all(); @endphp
                                                        <select name="marital_status" data-live-search="true">
                                                            <option value="">Select One</option>
                                                            @foreach ($marital_statuses as $marital_status)
                                                                <option value="{{ $marital_status->id }}">
                                                                    {{ $marital_status->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- Submit Button -->
                                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                                    <div class="form-group message-btn centred">
                                                        <button type="submit" class="theme-btn-two regis-btn"
                                                            name="submit-form">Search</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    @else
                                        <form method="post" action="{{ route('user.signup') }}" class="default-form"
                                            id="signupForm">
                                            @csrf
                                            <div class="row">
                                                <!-- Profile Created By -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Profile Created By<span> * </span></label>
                                                        <select name="created_by" id="created_by" class="js-select2">
                                                            <option value="">Select Profile Created By</option>
                                                            @php $created_by = App\Models\ProfileCreator::get(); @endphp
                                                            @if ($created_by)
                                                                @foreach ($created_by as $key => $value)
                                                                    <option value="{{ $value->id }}"
                                                                        {{ old('created_by') == $value->id ? 'selected' : '' }}>
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('created_by')
                                                            <span id="createdByError" class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!--Your Name -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Enter Your Name<span> * </span></label>
                                                        <input type="text" name="your_name" id="your_name"
                                                            placeholder="Enter Your Name" value="{{ old('your_name') }}">
                                                        @error('your_name')
                                                            <span  id="yourNameError" class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <!-- Profile For -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Profile For<span> * </span></label>
                                                        <select name="profile_for" id="profile_for" class="js-select2">
                                                            <option value="">Select Profile For</option>
                                                            @php $profile_for = App\Models\ProfileFor::get(); @endphp
                                                            @if ($profile_for)
                                                                @foreach ($profile_for as $key => $value)
                                                                    <option value="{{ $value->id }}"
                                                                        {{ old('profile_for') == $value->id ? 'selected' : '' }}>
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('profile_for')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Name -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Name <span> * </span></label>
                                                        <input type="text" name="name" id="name"
                                                            placeholder="Enter Name" value="{{ old('name') }}">
                                                        @error('name')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Gender -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Gender <span> * </span></label>
                                                        <select name="gender" id="gender">
                                                            <option value="">--Select Gender--</option>
                                                            <option value="1"
                                                                {{ old('gender') == 1 ? 'selected' : '' }}>Male</option>
                                                            <option value="2"
                                                                {{ old('gender') == 2 ? 'selected' : '' }}>Female</option>
                                                        </select>
                                                        @error('gender')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- DOB -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>DOB <span> * </span></label>
                                                        <input name="dob" id="dob" placeholder="Date of Birth"
                                                            class="textbox-n" type="date" value="{{ old('dob') }}">
                                                        @error('dob')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Mobile Number -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Mobile Number <span> * </span></label>
                                                        <input type="text" name="phone" id="phone"
                                                            placeholder="Enter Mobile Number" min="1000000000"
                                                            max="9999999999" value="{{ old('phone') }}"
                                                            oninput="this.value = this.value.slice(0, 10)">
                                                        @error('phone')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Email Address -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Email Address <span> * </span></label>
                                                        <input type="email" name="email" id="email"
                                                            placeholder="Email Address" value="{{ old('email') }}">
                                                        @error('email')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Religion -->
                                                <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Religion <span> * </span></label>
                                                        <select name="religion" id="religion" aria-required="true">
                                                            <option value="">--Select Religion--</option>
                                                            @php $religion = App\Models\Religion::get(); @endphp
                                                            @if ($religion)
                                                                @foreach ($religion as $key => $value)
                                                                    <option value="{{ $value->id }}"
                                                                        {{ old('religion') == $value->id ? 'selected' : '' }}>
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('religion')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Caste -->
                                                <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Caste <span> * </span></label>
                                                        <select name="caste" id="caste" aria-required="true">
                                                            <option value="">--Select Caste--</option>
                                                            @if (old('religion'))
                                                                @php
                                                                    $castes = App\Models\Caste::where(
                                                                        'religion_id',
                                                                        old('religion'),
                                                                    )->get();
                                                                @endphp
                                                                @foreach ($castes as $key => $value)
                                                                    <option value="{{ $value->id }}"
                                                                        {{ old('caste') == $value->id ? 'selected' : '' }}>
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('caste')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- SubCaste -->
                                                <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>SubCaste <span> * </span></label>
                                                        <select name="sub_caste" id="sub_caste" aria-required="true">
                                                            <option value="">--Select SubCaste--</option>
                                                            @if (old('caste'))
                                                                @php
                                                                    $subCastes = App\Models\SubCaste::where(
                                                                        'caste_id',
                                                                        old('caste'),
                                                                    )->get();
                                                                @endphp
                                                                @foreach ($subCastes as $key => $value)
                                                                    <option value="{{ $value->id }}"
                                                                        {{ old('sub_caste') == $value->id ? 'selected' : '' }}>
                                                                        {{ $value->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('sub_caste')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Country -->
                                                <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Country <span> * </span></label>
                                                        <select id="country" name="country" aria-required="true">
                                                            <option value="">--Select Country--</option>
                                                            @php $countries = App\Models\Country::where('status', 1)->get(); @endphp
                                                            @foreach ($countries as $country)
                                                                <option value="{{ $country->id }}"
                                                                    {{ old('country') == $country->id ? 'selected' : '' }}>
                                                                    {{ $country->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('country')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- State -->
                                                <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>State <span> * </span></label>
                                                        <select id="state" name="state" aria-required="true">
                                                            <option value="">--Select State--</option>
                                                            @if (old('country'))
                                                                @php
                                                                    $states = App\Models\State::where(
                                                                        'country_id',
                                                                        old('country'),
                                                                    )->get();
                                                                @endphp
                                                                @foreach ($states as $state)
                                                                    <option value="{{ $state->id }}"
                                                                        {{ old('state') == $state->id ? 'selected' : '' }}>
                                                                        {{ $state->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('state')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- City -->
                                                <div class="col-lg-4 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>City <span> * </span></label>
                                                        <select id="city" name="city" aria-required="true">
                                                            <option value="">--Select City--</option>
                                                            @if (old('state'))
                                                                @php
                                                                    $cities = App\Models\City::where(
                                                                        'state_id',
                                                                        old('state'),
                                                                    )->get();
                                                                @endphp
                                                                @foreach ($cities as $city)
                                                                    <option value="{{ $city->id }}"
                                                                        {{ old('city') == $city->id ? 'selected' : '' }}>
                                                                        {{ $city->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('city')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Location -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Location <span> * </span></label>
                                                        <select id="location" name="location" aria-required="true">
                                                            <option value="">--Select Location--</option>
                                                            @if (old('city'))
                                                                @php
                                                                    $locations = App\Models\Location::where(
                                                                        'city_id',
                                                                        old('city'),
                                                                    )->get();
                                                                @endphp
                                                                @foreach ($locations as $location)
                                                                    <option value="{{ $location->id }}"
                                                                        {{ old('location') == $location->id ? 'selected' : '' }}>
                                                                        {{ $location->name }}</option>
                                                                @endforeach
                                                            @endif
                                                        </select>
                                                        @error('location')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>


                                                <!-- Pincode -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group">
                                                        <label>Pincode <span> * </span></label>
                                                        <input type="text" id="pincode" name="pincode"
                                                            class="form-control" readonly value="{{ old('pincode') }}">
                                                        @error('pincode')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>


                                                <!-- Password -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group position-relative">
                                                        <label>Password <span> * </span></label>
                                                        <input type="password" name="password" id="password"
                                                            placeholder="Enter Password" value="{{ old('password') }}">
                                                        <i class="fa-solid fa-eye toggle-password" toggle="#password"
                                                            style="position: absolute; top: 38px; right: 15px; cursor: pointer;margin-top: 10px;"></i>
                                                        @error('password')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Confirm Password -->
                                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                                    <div class="form-group position-relative">
                                                        <label>Confirm Password <span> * </span></label>
                                                        <input type="password" name="password_confirmation"
                                                            id="password_confirmation"
                                                            placeholder="Enter Confirm Password"
                                                            value="{{ old('password_confirmation') }}">
                                                        <i class="fa-solid fa-eye toggle-password"
                                                            toggle="#password_confirmation"
                                                            style="position: absolute; top: 38px; right: 15px; cursor: pointer;margin-top: 10px;"></i>
                                                        @error('password_confirmation')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>




                                                <!-- Terms and Conditions -->
                                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                                    <div class="form-group d-flex items-center justify-content-start">
                                                        <input type="checkbox" name="terms" id="terms"
                                                            style="transform: scale(1.5); margin-right: 10px; width: max-content"
                                                            {{ old('terms') ? 'checked' : '' }}>

                                                        <label for="terms"
                                                            style="margin: 0;margin-right: 10px !important;">I agree to the
                                                            <span style="border-bottom:1px solid blue; color:blue"> TC &
                                                                privacy policy</span></label>
                                                        @error('terms')
                                                            <span class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                    </div>
                                                </div>

                                                <!-- Submit Button -->
                                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                                    <div class="form-group message-btn centred">
                                                        <button type="submit" class="theme-btn-two regis-btn"
                                                            name="submit-form">Register</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    @endif
                                </div>
                            </div>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="team-section team-page-1">
        <div class="container">
            <div class="sec-title center">
                <p class="fnt-poppins bg-color-text-1 clr-head-para">Introducing Profile</p>
                <h2 class="fnt-dm clr-head">Highlighted Profile</h2>

            </div>
            <div class="four-item-carousel owl-carousel owl-theme owl-dots-none">

                @php
                    $users = App\Models\User::orderBy('created_at', 'desc')
                        ->where('user_type', 'user')

                        ->where('blocked', 0)
                        ->where('deactivated', 0)
                        ->get();
                @endphp

                @if ($users)
                    @foreach ($users as $key => $user)
                        @php
                            $base_url = config('app.url');
                            $default_photo =
                                $user->member && $user->member->gender == '2'
                                    ? $base_url . '/default_images/female.png'
                                    : $base_url . '/default_images/male.png';

                            $profile_photo =
                                $user && $user->photo ? $base_url . '/profile_images/' . $user->photo : $default_photo;
                        @endphp

                        <div class="team-block">
                            <div class="team-block-one">
                                <div class="shape-small">
                                    <img src="<?php echo url(''); ?>/frontend/images/webimages/shape.png">
                                    <i class="fa fa-arrow-right"></i></a>
                                </div>
                                <div class="inner-box">
                                    <figure class="image-box"><a href="{{ route('member_profile', $user->id) }}"><img
                                                src="{{ $profile_photo }}" alt=""></a>
                                    </figure>
                                    <div class="lower-content">

                                        <h2 class="fnt-dm"><a
                                                href="{{ route('member_profile', $user->id) }}">{{ $user->name }} <span
                                                    class="fnt-dm"> (Age -
                                                    {{ \Carbon\Carbon::parse($user->member->birthday)->age }})</span></a>
                                        </h2>
                                        <!--<span class="designation fnt-dm">B.Tech</span>
                                        <p class="designation fnt-dm">Coimbatore</p>-->
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <section class="team-section team-page-1 d-none">
        <div class="container">

            <div class="four-item-carousel owl-carousel owl-theme owl-dots-none">
                <div class="team-block">
                    <div class="team-block-one">
                        <div class="shape-small">
                            <img src="<?php echo url(''); ?>/frontend/images/webimages/shape.png">
                            <i class="fa fa-arrow-right"></i></a>
                        </div>
                        <div class="inner-box">
                            <figure class="image-box"><a href="#"><img
                                        src="<?php echo url(''); ?>/frontend/images/webimages/profile-1.png"
                                        alt=""></a>
                            </figure>
                            <div class="lower-content">

                                <h2 class="fnt-dm"><a href="#">Yassin Bankole <span class="fnt-dm"> (Age -
                                            27)</span></a></h2>
                                <span class="designation fnt-dm">B.Tech</span>
                                <p class="designation fnt-dm">Coimbatore</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-block">
                    <div class="team-block-one">
                        <div class="shape-small">
                            <img src="<?php echo url(''); ?>/frontend/images/webimages/shape.png">
                            <i class="fa fa-arrow-right"></i>
                        </div>
                        <div class="inner-box">
                            <figure class="image-box"><a href="#"><img
                                        src="<?php echo url(''); ?>/frontend/images/webimages/profile-2.jpg"
                                        alt=""></a>
                            </figure>
                            <div class="lower-content">

                                <h2 class="fnt-dm"><a href="#">Yassin Bankole <span class="fnt-dm"> (Age -
                                            27)</span></a></h2>
                                <span class="designation fnt-dm">B.Tech</span>
                                <p class="designation fnt-dm">Coimbatore</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-block">
                    <div class="team-block-one">
                        <div class="shape-small">
                            <img src="<?php echo url(''); ?>/frontend/images/webimages/shape.png">
                            <i class="fa fa-arrow-right"></i>
                        </div>
                        <div class="inner-box">
                            <figure class="image-box"><a href="#"><img
                                        src="<?php echo url(''); ?>/frontend/images/webimages/profile-3.jpg"
                                        alt=""></a>
                            </figure>
                            <div class="lower-content">

                                <h2 class="fnt-dm"><a href="#">Yassin Bankole <span class="fnt-dm"> (Age -
                                            27)</span></a></h2>
                                <span class="designation fnt-dm">B.Tech</span>
                                <p class="designation fnt-dm">Coimbatore</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="team-block">
                    <div class="team-block-one">
                        <div class="shape-small">
                            <img src="<?php echo url(''); ?>/frontend/images/webimages/shape.png">
                            <i class="fa fa-arrow-right"></i>
                        </div>
                        <div class="inner-box">
                            <figure class="image-box"><a href="#"><img
                                        src="<?php echo url(''); ?>/frontend/images/webimages/profile-4.png"
                                        alt=""></a>
                            </figure>
                            <div class="lower-content">

                                <h2 class="fnt-dm"><a href="#">Yassin Bankole <span class="fnt-dm"> (Age -
                                            27)</span></a></h2>
                                <span class="designation fnt-dm">B.Tech</span>
                                <p class="designation fnt-dm">Coimbatore</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="padd-both-50"
        style="background-image:url(<?php echo url(''); ?>/frontend/images/webimages/bg-third.png);">
        <div class="container">
            <div class=" text-center">

                <h2 class="fnt-dm clr-head marg-btm-40">How Does It Work?</h2>

            </div>
            <div class="row">
                <div class="col-lg-3">
                    <div class="icon-clr">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-1.png">
                    </div>
                    <div class="cont-work">
                        <h3>Create an Account</h3>
                        <p>Lorem ipsum dolor sit amet, consetetu sadipscing elitr, sed diam nonumy.</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="icon-clr">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-1.png">
                    </div>
                    <div class="cont-work">
                        <h3>Browse Profile</h3>
                        <p>Lorem ipsum dolor sit amet, consetetu sadipscing elitr, sed diam nonumy.</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="icon-clr">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-1.png">
                    </div>
                    <div class="cont-work">
                        <h3>Connect</h3>
                        <p>Lorem ipsum dolor sit amet, consetetu sadipscing elitr, sed diam nonumy.</p>
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="icon-clr">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-1.png">
                    </div>
                    <div class="cont-work">
                        <h3>Interact</h3>
                        <p>Lorem ipsum dolor sit amet, consetetu sadipscing elitr, sed diam nonumy.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="padd-both-50">
        <div class="auto-container">
            <div class="row align-items-center justify-content-center">
                <div class="col-lg-5">
                    <div class="">
                        <p class="fnt-poppins bg-color-text-1 clr-head-para">About us</p>
                        <h2 class="fnt-dm clr-head marg-btm-30 ">WELCOME TO THE MATRIMONY.IN</h2>
                    </div>
                    <div class="dis-b marg-btm-20 mb-center" style="display:none;">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/welcom.png">
                    </div>
                    <p class="fnt-dm marg-btm-20 clr-000 txt-jus">Ready Matrimonial provides decent Matrimonial PHP
                        Script in various design templates at a reasonable price. It is also available in Android & iOs
                        versions.</p>
                    <ul class="tick-icon">
                        <li>Profile with fully updated details</li>
                        <li>Multiple & easy way to contact</li>
                        <li>Automatic Matching System</li>
                        <li>Easy & flexible navigations</li>
                    </ul>

                    <div class="">
                        <a class="btn-welcome" href="">Read More</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="dis-n" style="display:block;">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/welcom.png">
                    </div>
                </div>


            </div>
        </div>
    </section>

    <section class="padd-both-50" style="background:rgba(243, 243, 243, 1);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="text-center">
                        <h3 class="fnt-dm marg-btm-20 clr-sec-abt  fnt-we-700 marg-btm-30 dis-b" style="display:none;">
                            Connect with matches the way you like</h3>
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/second-abt.png">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="">
                        <h3 class="fnt-dm clr-sec-abt fnt-45 fnt-we-700 marg-btm-30 dis-n" style="display:block;">
                            Connect with matches the way you like</h3>
                        <p class="clr-000 fnt-dm txt-jus">Offer subscription plans for premium features that enhance the
                            user experience. These features may include unlimited messaging, highlighted profiles, or
                            advanced matching algorithms. Implement in-app purchases and seamless payment integration
                            for user convenience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="padd-both-50" style="background: url(<?php echo url(''); ?>/frontend/images/webimages/bg-green.png);">

        <div class="container">
            <div class="row">
                <div class="col-lg-12 text-center">
                    <h3 class="clr-fff marg-btm-40 fnt-35 txt-trans-upper letter-space-1 fnt-dm">Trusted by Millions
                    </h3>
                    <p class="max-wi-600 text-center fnt-dm clr-fff">"Love doesn't make the world go around. Love is
                        what makes the ride worthwhile." Millions of Active Matrimonial users around the world find
                        their true love and partners from this site. We are always there to help and find you the
                        suitable match for yourself.</p>
                </div>
                <div class="col-lg-4">
                    <div class="set-btns">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-data-1.png"> <a href="#">Best
                            Matches</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="set-btns">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-data-2.png"> <a
                            href="#">Verified Profiles</a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="set-btns">
                        <img src="<?php echo url(''); ?>/frontend/images/webimages/icon-data-3.png"> <a href="#">100%
                            Privacy</a>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <section class="pricing-section pricing-page">
        <div class="container">
            <div class="sec-title center">
                <p class="fnt-poppins bg-color-text-1 clr-head-para">Packages</p>
                <h2 class="fnt-dm clr-head">Best Packages for you</h2>

            </div>

            <div class="row">

                <style>
                    .badge-img {
                        text-align: center;
                        margin-top: 20px;
                    }

                    .badge-img img {
                        width: 150px;
                    }
                </style>

                @php
                    $packages = App\Models\Package::where('active', 1)->where('id', '!=', 1)->get();
                @endphp

                @if ($packages)
                    @foreach ($packages as $key => $value)
                        <div class="col-lg-4 col-md-6 col-sm-12 pricing-column">
                            <div class="pricing-block-one">
                                <div class="pricing-table">

                                    <div class="table-header">
                                        <h3 class="title">{{ $value->name }}</h3>

                                    </div>

                                    <div class="badge-img">
                                        <img src="{{ url('package_image/' . $value->image) }}" alt="">
                                    </div>

                                    <div class="table-content">
                                        <ul>
                                            <li>{{ $value->contact_view }} Contact View</li>

                                            <li>{{ $value->daily_contact_view }} Daily Contact View</li>

                                            <li>{{ $value->express_interest }} Express Interest</li>

                                            <li>{{ $value->horoscope_view }} Horoscope View</li>

                                            <li>{{ $value->gallery_image_view }} Gallery Image View</li>

                                            <li>{{ $value->validity }} Validity Days</li>

                                            @if ($value->auto_profile_match == 1)
                                                <li class="check">Show Auto Profile Match</li>
                                            @else
                                                <li class="uncheck">Show Auto Profile Match</li>
                                            @endif

                                        </ul>
                                    </div>
                                    <div class="table-footer">
                                        <p class="price-fnt">₹ {{ $value->price }}</p>
                                        @if (Auth::check())
                                            <a href="{{ route('package_payment_methods', encrypt($value->id)) }}"
                                                type="submit" class="theme-btn-two bg-gradient">Upgrade</a>
                                        @else
                                            <a href="#" class="theme-btn-two bg-gradient">Upgrade</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif


            </div>

        </div>
        </div>
    </section>


    <section class="testimonial-style-six" style="background:linear-gradient(111.43deg, #29abe2 -1.4%, #00425E 91.89%);">
        <div class="container">
            <div class="sec-title center">
                <p class="fnt-poppins  clr-fff">Testimonials</p>
                <h2 class="fnt-dm clr-fff">Success Stories</h2>

            </div>
            <div class="inner-box">
                <div class="testimonial-carousel owl-carousel owl-theme">
                    <div class="testimonial-content">
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-md-12 col-sm-12 image-column">
                                <div class="image-box">
                                    <figure class="image"><img
                                            src="<?php echo url(''); ?>/frontend/images/webimages/testimonial.png"
                                            alt=""></figure>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-12 col-sm-12 content-column">
                                <div class="content-box">
                                    <ul class="ratingsss clearfix">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <div class="text">I can proudly say that I've found my soulmate here, and I would
                                        recommend Matrimony to anyone in search of love and companionship. Thank you for
                                        bringing us together!</div>
                                    <div class="author-info">
                                        <h3 class="name">Yassin Arahasas </h3>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-md-12 col-sm-12 image-column">
                                <div class="image-box">
                                    <figure class="image"><img
                                            src="<?php echo url(''); ?>/frontend/images/webimages/testimonial.png"
                                            alt=""></figure>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-12 col-sm-12 content-column">
                                <div class="content-box">
                                    <ul class="ratingsss clearfix">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <div class="text">I can proudly say that I've found my soulmate here, and I would
                                        recommend Matrimony to anyone in search of love and companionship. Thank you for
                                        bringing us together!</div>
                                    <div class="author-info">
                                        <h3 class="name">Yassin eee </h3>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-content">
                        <div class="row align-items-center">
                            <div class="col-lg-4 col-md-12 col-sm-12 image-column">
                                <div class="image-box">
                                    <figure class="image"><img
                                            src="<?php echo url(''); ?>/frontend/images/webimages/testimonial.png"
                                            alt=""></figure>
                                </div>
                            </div>
                            <div class="col-lg-7 col-md-12 col-sm-12 content-column">
                                <div class="content-box">
                                    <ul class="ratingsss clearfix">
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                        <li><i class="fas fa-star"></i></li>
                                    </ul>
                                    <div class="text">I can proudly say that I've found my soulmate here, and I would
                                        recommend Matrimony to anyone in search of love and companionship. Thank you for
                                        bringing us together!</div>
                                    <div class="author-info">
                                        <h3 class="name">Yassin ddd </h3>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </section>

    <section class="faq-section">
        <div class="container">
            <div class="sec-title center">

                <h2 class="fnt-dm"> Frequently Asked Questions</h2>

            </div>

            <div class="row">
                <div class="col-lg-6 col-md-12 col-sm-12">
                    <ul class="accordion-box">
                        <li class="accordion block">
                            <div class="acc-btn active">
                                <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                <h4>How to register on Tamil Matrimony?</h4>
                            </div>
                            <div class="acc-content current">
                                <div class="content">
                                    <div class="text">Ut enim ad minim veniam quis nostrud exercitation ullamco laboris
                                        nisi ut aliquip ex ea commodo consequat aute irure dolor</div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                <h4>What is Tamil Matrimony "Prime"?</h4>
                            </div>
                            <div class="acc-content">
                                <div class="content">
                                    <div class="text">Ut enim ad minim veniam quis nostrud exercitation ullamco laboris
                                        nisi ut aliquip ex ea commodo consequat aute irure dolor</div>
                                </div>
                            </div>
                        </li>
                        <li class="accordion block">
                            <div class="acc-btn">
                                <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                <h4>What are the features of Tamil Matrimony?</h4>
                            </div>
                            <div class="acc-content">
                                <div class="content">
                                    <div class="text">Ut enim ad minim veniam quis nostrud exercitation ullamco laboris
                                        nisi ut aliquip ex ea commodo consequat aute irure dolor</div>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
                <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                    <div class="faq-content">

                        <ul class="accordion-box">
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                    <h4>How to register on Tamil Matrimony?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="content ">
                                        <div class="text">Ut enim ad minim veniam quis nostrud exercitation ullamco
                                            laboris nisi ut aliquip ex ea commodo consequat aute irure dolor</div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn ">
                                    <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                    <h4>What is Assisted Service from Tamil Matrimony?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">Ut enim ad minim veniam quis nostrud exercitation ullamco
                                            laboris nisi ut aliquip ex ea commodo consequat aute irure dolor</div>
                                    </div>
                                </div>
                            </li>
                            <li class="accordion block">
                                <div class="acc-btn">
                                    <div class="icon-outer"><i class="fas fa-plus"></i></div>
                                    <h4>What are some of the top-notch safety measures in Tamil Matrimony?</h4>
                                </div>
                                <div class="acc-content">
                                    <div class="content">
                                        <div class="text">Ut enim ad minim veniam quis nostrud exercitation ullamco
                                            laboris nisi ut aliquip ex ea commodo consequat aute irure dolor</div>
                                    </div>
                                </div>
                            </li>

                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#profile_for').select2({
                placeholder: "Select Profile For",
                allowClear: true
            });
            $('#gender').select2({
                placeholder: "Select Gender",
                allowClear: true
            });
            $('#religion').select2({
                placeholder: "Select Religion",
                allowClear: true
            });
            $('#caste').select2({
                placeholder: "Select Caste",
                allowClear: true
            });
            $('#sub_caste').select2({
                placeholder: "Select SubCaste",
                allowClear: true
            });
            $('#country').select2({
                placeholder: "Select Country",
                allowClear: true
            });
            $('#state').select2({
                placeholder: "Select State",
                allowClear: true
            });
            $('#city').select2({
                placeholder: "Select City",
                allowClear: true
            });
            $('#location').select2({
                placeholder: "Select Location",
                allowClear: true
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            let baseUrl = "{{ url('/') }}"; // Get the base URL dynamically

            // Fetch States Based on Country
            $('#country').change(function() {
                let countryId = $(this).val();
                if (countryId) {
                    $.ajax({
                        url: `${baseUrl}/get-all-states/${countryId}`,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#state').empty().append(
                                '<option value="">--Select State--</option>');
                            $('#city').empty().append(
                                '<option value="">--Select City--</option>');
                            $('#location').empty().append(
                                '<option value="">--Select Location--</option>');
                            $('#pincode').val('');
                            $.each(data, function(key, value) {
                                $('#state').append(
                                    `<option value="${value.id}">${value.name}</option>`
                                    );
                            });
                        },
                    });
                } else {
                    $('#state').empty().append('<option value="">--Select State--</option>');
                    $('#city').empty().append('<option value="">--Select City--</option>');
                    $('#location').empty().append('<option value="">--Select Location--</option>');
                    $('#pincode').val('');
                }
            });

            // Fetch Cities Based on State
            $('#state').change(function() {
                let stateId = $(this).val();
                if (stateId) {
                    $.ajax({
                        url: `${baseUrl}/get-all-cities/${stateId}`,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#city').empty().append(
                                '<option value="">--Select City--</option>');
                            $('#location').empty().append(
                                '<option value="">--Select Location--</option>');
                            $('#pincode').val('');
                            $.each(data, function(key, value) {
                                $('#city').append(
                                    `<option value="${value.id}">${value.name}</option>`
                                    );
                            });
                        },
                    });
                } else {
                    $('#city').empty().append('<option value="">--Select City--</option>');
                    $('#location').empty().append('<option value="">--Select Location--</option>');
                    $('#pincode').val('');
                }
            });

            // Fetch Locations Based on City
            $('#city').change(function() {
                let cityId = $(this).val();
                if (cityId) {
                    $.ajax({
                        url: `${baseUrl}/get-all-locations/${cityId}`,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#location').empty().append(
                                '<option value="">--Select Location--</option>');
                            $('#pincode').val('');
                            $.each(data, function(key, value) {
                                $('#location').append(
                                    `<option value="${value.id}">${value.name}</option>`
                                    );
                            });
                        },
                    });
                } else {
                    $('#location').empty().append('<option value="">--Select Location--</option>');
                    $('#pincode').val('');
                }
            });

            // Fetch Pincode Based on Location
            $('#location').change(function() {
                let locationId = $(this).val();
                if (locationId) {
                    $.ajax({
                        url: `${baseUrl}/get-location-pincode/${locationId}`,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            $('#pincode').val(data.pincode);
                        },
                    });
                } else {
                    $('#pincode').val('');
                }
            });
        });
    </script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.js-select2').select2({
                placeholder: "Select an option",
                allowClear: true
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Fetch Castes based on Religion
            $('select[name="religion"]').on('change', function() {
                var religionId = $(this).val();
                if (religionId) {
                    $.ajax({
                        url: "{{ route('get.castes') }}",
                        type: "POST",
                        data: {
                            religion_id: religionId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(data) {
                            $('select[name="caste"]').empty().append(
                                '<option value="">--Select Caste--</option>');
                            $.each(data, function(key, value) {
                                $('select[name="caste"]').append('<option value="' +
                                    value.id + '">' + value.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('select[name="caste"]').empty().append('<option value="">--Select Caste--</option>');
                    $('select[name="sub_caste"]').empty().append(
                        '<option value="">--Select SubCaste--</option>');
                }
            });

            // Fetch SubCastes based on Caste
            $('select[name="caste"]').on('change', function() {
                var casteId = $(this).val();
                if (casteId) {
                    $.ajax({
                        url: "{{ route('get.subcastes') }}",
                        type: "POST",
                        data: {
                            caste_id: casteId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(data) {
                            $('select[name="sub_caste"]').empty().append(
                                '<option value="">--Select SubCaste--</option>');
                            $.each(data, function(key, value) {
                                $('select[name="sub_caste"]').append('<option value="' +
                                    value.id + '">' + value.name + '</option>');
                            });
                        }
                    });
                } else {
                    $('select[name="sub_caste"]').empty().append(
                        '<option value="">--Select SubCaste--</option>');
                }
            });
        });
    </script>

    <script>
        document.getElementById('signupForm').addEventListener('submit', function(event) {
            let isValid = true;

            // Clear previous error messages
            document.querySelectorAll('.text-danger').forEach(span => span.textContent = '');

            // Get form values
            const profileFor = document.getElementById('profile_for').value.trim();
            const createdBy = document.getElementById('created_by').value.trim();
            const yourName = document.getElementById('your_name').value.trim();
            const name = document.getElementById('name').value.trim();
            const gender = document.getElementById('gender').value.trim();
            const dob = document.getElementById('dob').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const email = document.getElementById('email').value.trim();
            const religion = document.getElementById('religion').value.trim();
            const caste = document.getElementById('caste').value.trim();
            const subCaste = document.getElementById('sub_caste').value.trim();
            const country = document.getElementById('country').value.trim();
            const state = document.getElementById('state').value.trim();
            const city = document.getElementById('city').value.trim();
            const location = document.getElementById('location').value.trim();
            const terms = document.getElementById('terms').checked;

            // Profile For validation
            if (!profileFor) {
                document.getElementById('profileForError').textContent = "Please select a profile.";
                isValid = false;
            }

            // Created By validation
            if (!createdBy) {
                document.getElementById('createdByError').textContent = "Please select a created By Profile.";
                isValid = false;
            }

            // Name validation
            if (!name) {
                document.getElementById('nameError').textContent = "Name is required.";
                isValid = false;
            }

            // yourName validation
            if (!yourName) {
                document.getElementById('yourNameError').textContent = "your Name is required.";
                isValid = false;
            }

            // Gender validation
            if (!gender) {
                document.getElementById('genderError').textContent = "Please select a gender.";
                isValid = false;
            }

            // DOB validation
            if (!dob) {
                document.getElementById('dobError').textContent = "Date of birth is required.";
                isValid = false;
            } else {
                const dobDate = new Date(dob);
                const today = new Date();
                const age = today.getFullYear() - dobDate.getFullYear();
                const monthDifference = today.getMonth() - dobDate.getMonth();
                const dayDifference = today.getDate() - dobDate.getDate();

                if (monthDifference < 0 || (monthDifference === 0 && dayDifference < 0)) {
                    age--;
                }

                if (age < 18) {
                    document.getElementById('dobError').textContent = "You must be at least 18 years old.";
                    isValid = false;
                }
            }

            // Phone number validation
            const phoneRegex = /^[6-9]\d{9}$/;
            if (!phoneRegex.test(phone)) {
                document.getElementById('phoneError').textContent = "Invalid phone number.";
                isValid = false;
            }

            // Email validation
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                document.getElementById('emailError').textContent = "Invalid email address.";
                isValid = false;
            }

            // Religion validation
            if (!religion) {
                document.getElementById('religion').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a religion.</span>"
                );
                isValid = false;
            }

            // Caste validation
            if (!caste) {
                document.getElementById('caste').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a caste.</span>"
                );
                isValid = false;
            }

            // SubCaste validation
            if (!subCaste) {
                document.getElementById('sub_caste').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a subcaste.</span>"
                );
                isValid = false;
            }

            // Country validation
            if (!country) {
                document.getElementById('country').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a country.</span>"
                );
                isValid = false;
            }

            // State validation
            if (!state) {
                document.getElementById('state').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a state.</span>"
                );
                isValid = false;
            }

            // City validation
            if (!city) {
                document.getElementById('city').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a city.</span>"
                );
                isValid = false;
            }

            // Location validation
            if (!location) {
                document.getElementById('location').parentNode.insertAdjacentHTML(
                    "beforeend",
                    "<span class='text-danger'>Please select a location.</span>"
                );
                isValid = false;
            }

            // Terms and Conditions validation
            if (!terms) {
                document.getElementById('termsError').textContent = "You must agree to the terms and conditions.";
                isValid = false;
            }

            // Prevent form submission if not valid
            if (!isValid) {
                event.preventDefault();
            }
        });
    </script>

@endsection
