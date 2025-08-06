@extends('frontend.app.layout')
@section('content')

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
                padding: 30px 9px !important;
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
                padding: 30px 16px !important;
            }

            .header-dashboard {
                padding: 35px 0px 0px 18px;
            }
        }
    </style>



    @php
        $member = \App\Models\User::find($user->id);
        $auth_user = \App\Models\User::find(auth()->user()->id);
    @endphp


    @php

        use Carbon\Carbon;

        $contact_view = App\Models\ViewContact::where('viewed_by', $auth_user->id)
            ->where('user_id', $member->id)
            ->first();

        $profile_for = App\Models\ProfileFor::where('id', $member->profile_for)->first();

        $daily_contact_view = App\Models\ViewContact::where('viewed_by', $auth_user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();

        $horoscope_view = App\Models\ViewHoroscope::where('viewed_by', $auth_user->id)
            ->where('user_id', $member->id)
            ->first();

        $gallery_view = App\Models\ViewGallery::where('viewed_by', $auth_user->id)
            ->where('user_id', $member->id)
            ->first();

    @endphp



    <!--interest-->
    @php
        $do_expressed_interest = \App\Models\ExpressInterest::where('user_id', $member->id)
            ->where('interested_by', Auth::user()->id)
            ->first();

        $received_expressed_interest = \App\Models\ExpressInterest::where('user_id', Auth::user()->id)
            ->where('interested_by', $member->id)
            ->first();

        if (empty($do_expressed_interest) && empty($received_expressed_interest)) {
            $interest_onclick = 1;
            $interest_text = 'Interest';
        } elseif (!empty($received_expressed_interest)) {
            $interest_onclick = 'do_response';
            $interest_text =
                $received_expressed_interest->status == 0 ? 'Response to Interest' : 'You Accepted Interest';
        } else {
            $interest_onclick = 0;
            $interest_text = $do_expressed_interest->status == 0 ? 'Interest Expressed' : 'Interest Accepted';
        }
    @endphp


    <!--Shortlist-->
    @php
        $shortlist = \App\Models\Shortlist::where('user_id', $member->id)
            ->where('shortlisted_by', Auth::user()->id)
            ->first();
        if (empty($shortlist)) {
            $shortlist_onclick = 1;
            $shortlist_text = 'Shortlist';
        } else {
            $shortlist_onclick = 0;
            $shortlist_text = 'Shortlisted';
        }
    @endphp



    <!--Report Member-->
    @php
        $profile_reported = \App\Models\ReportedUser::where('user_id', $member->id)
            ->where('reported_by', Auth::user()->id)
            ->first();
        if (empty($profile_reported)) {
            $report_onclick = 1;
            $report_text = 'Report';
        } else {
            $report_onclick = 0;
            $report_text = 'Reported';
        }
    @endphp


    <section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
        <div class="container cont">
            <div class="row">




                <div class="col-lg-3 sidebarss-stic">
                    @include('frontend.inc.sidebar')

                </div>


                <div class="col-lg-9">
                    <div class="profile_detail">
                        <div class="heading_wrapper">
                            <div class="row">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-9">
                                    <div class="content_wrapper">
                                        <div class="row">
                                            <div class="col-lg-7 col-md-7">
                                                <h5 class="user_name">{{ $member->name }}</h5>
                                                <p class="member_id">ID : {{ $member->user_unique_id }}</p>
                                                <hr />
                                            </div>
                                            <div class="col-lg-5 col-md-5">
                                                <div class="row">
                                                    <div class="col-8">
                                                        <h6 class="like_title">Interest Status</h6>
                                                        <p class="like_text" id="interest_id_{{ $member->id }}">
                                                            {{ $interest_text }}</p>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="heart_icon">
                                                            <a id="interest_a_id_{{ $member->id }}"
                                                                @if ($interest_onclick == 1) onclick="express_interest({{ $member->id }}, '{{ $auth_user->member->package_validity }}', {{ $auth_user->member->remaining_interest }})"
                                                            @elseif($interest_onclick == 'do_response') href="{{ route('interest_requests') }}" @endif>
                                                                <i class="bi bi-heart"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            @php
                                                $permanent_address = \App\Models\Address::where('type', 'permanent')
                                                    ->where('user_id', $member->id)
                                                    ->first();
                                                $permanent_country_id = $permanent_address->country_id ?? '';
                                                $permanent_state_id = $permanent_address->state_id ?? '';
                                                $permanent_city_id = $permanent_address->city_id ?? '';
                                                $permanent_location_id = $permanent_address->location_id ?? '';
                                                $permanent_pincode = $permanent_address->pincode ?? '';

                                                $permanent_country = \App\Models\Country::find($permanent_country_id);
                                                $permanent_state = \App\Models\State::find($permanent_state_id);
                                                $permanent_city = \App\Models\City::find($permanent_city_id);
                                                $permanent_location = \App\Models\Location::find(
                                                    $permanent_location_id,
                                                );
                                            @endphp

                                            <div class="col-lg-12">
                                                <ul class="desc_list">
                                                    <li><span class="desc_title">Age :</span><span
                                                            class="designation fnt-dm">{{ \Carbon\Carbon::parse($member->member->birthday)->age }}
                                                            years</span></li>
                                                    <li><span class="desc_title">Marital Status :</span><span
                                                            class="designation fnt-dm">{{ $marital_statuses->firstWhere('id', $member->member->marital_status_id)?->name ?? '-' }}</span>
                                                    </li>
                                                    <li><span class="desc_title">Education :</span><span
                                                            class="designation fnt-dm">{{ $degree->firstWhere('degree_id', optional($member->education)->degree)?->degree_name ?? '-' }}</span>
                                                    </li>
                                                    <li><span class="desc_title">location :</span><span
                                                            class="designation fnt-dm">{{ $permanent_city ? $permanent_city->name : '-' }}
                                                            , {{ $permanent_state ? $permanent_state->name : '-' }} ,
                                                            {{ $permanent_country ? $permanent_country->name : '-' }}</span>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>

                                    @php
                                        $today = Carbon::today();
                                        $validityDate = Carbon::parse($auth_user->member->package_validity);
                                    @endphp

                                    <div class="tab_list mt-2 mt-lg-4">
                                        <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="pills-home-tab" data-toggle="pill"
                                                    data-target="#pills-home" type="button" role="tab"
                                                    aria-controls="pills-home" aria-selected="true"><span>Detailed</span>
                                                    Profile</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-profile-tab" data-toggle="pill"
                                                    data-target="#pills-profile" type="button" role="tab"
                                                    aria-controls="pills-profile" aria-selected="false">Partner
                                                    Preference</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-contact-tab" data-toggle="pill"
                                                    data-target="#pills-contact" type="button" role="tab"
                                                    aria-controls="pills-contact" aria-selected="false"><span>Photo</span>
                                                    Gallery</button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-horoscope-tab" data-toggle="pill"
                                                    data-target="#pills-horoscope" type="button" role="tab"
                                                    aria-controls="pills-horoscope" aria-selected="false">Horoscope</button>
                                            </li>
                                            {{-- <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="pills-horoscope-score-tab" data-toggle="pill" data-target="#pills-horoscope-score" type="button" role="tab" aria-controls="pills-horoscope-score" aria-selected="false">Horoscope Score</button>
                                        </li> --}}
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                            $base_url = config('app.url');
                            $default_photo =
                                $member->member && $member->member->gender == '2'
                                    ? $base_url . '/default_images/female.png'
                                    : $base_url . '/default_images/male.png';

                            $profile_photo =
                                $member && $member->photo
                                    ? $base_url . '/profile_images/' . $member->photo
                                    : $default_photo;
                        @endphp

                        <div class="body_wrapper">
                            <div class="row">
                                <div class="col-lg-3 col-md-4 p-0 px-md-2 order-1 order-md-0">
                                    <div class="user_image">
                                        <img src="{{ $profile_photo }}" alt="" />
                                    </div>
                                    <div class="content_box">
                                        <h5 class="user_name">{{ $member->name }}</h5>
                                        <p class="member_id">ID : {{ $member->user_unique_id }}</p>
                                        <ul class="filter_list mt-3">
                                            <li>
                                                <a class="nav-link" id="shortlist_a_id_{{ $member->id }}"
                                                    @if ($shortlist_onclick == 1) onclick="do_shortlist({{ $member->id }})"
                                                @else
                                                    onclick="remove_shortlist({{ $member->id }})" @endif>
                                                    <div id="shortlist_id_{{ $member->id }}"><i
                                                            class="bi bi-list-check"></i>{{ $shortlist_text }}</div>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="nav-link" onclick="ignore_member({{ $member->id }})">
                                                    <div><i class="bi bi-ban"></i>Ignore</div>
                                                </a>
                                            </li>
                                            <li>
                                                <a class="nav-link" id="report_a_id_{{ $member->id }}"
                                                    @if ($report_onclick == 1) onclick="report_member({{ $member->id }})" @endif>
                                                    <div><i class="bi bi-exclamation-circle"></i>{{ $report_text }}</div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-9 col-md-8 p-0 order-0 order-md-1">
                                    <div class="detail_wrapper">
                                        <div class="row">
                                            <div class="col-md-6 mb-2">
                                                <span class="desc_title text-primary"><b>Created By:</b></span>
                                                <span class="designation fnt-dm">{{ $member->created_by }}</span>
                                            </div>
                                            <div class="col-md-6 mb-2">
                                                <span class="desc_title text-primary"><b>Name:</b></span>
                                                <span class="designation fnt-dm">{{ $member->your_name }}</span>
                                            </div>
                                        </div>

                                        <span class="desc_title text-primary"><b>About {{ $profile_for->name }}
                                                :</b></span><br>
                                        <span class="designation fnt-dm">
                                            {{ $member->member->about }}
                                        </span>
                                        <div class="tab-content" id="pills-tabContent">
                                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                                                aria-labelledby="pills-home-tab" tabindex="0">
                                                <ul class="accordion-box accordian-style-one">
                                                    <!--Block-->
                                                    <li class="accordion block active-block">
                                                        <div class="acc-btn active">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/basic-details.svg"
                                                                    class="icon" alt="" /></div>
                                                            Basic Details
                                                        </div>
                                                        <div class="acc-content current">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">

                                                                    <ul class="desc_list">
                                                                        <li><span class="desc_title">Name :</span><span
                                                                                class="designation fnt-dm">{{ $member->name }}</span>
                                                                        </li>
                                                                        @if ($contact_view)
                                                                            <li><span class="desc_title">Phone
                                                                                    :</span><span
                                                                                    class="designation fnt-dm">{{ $member->phone }}</span>
                                                                            </li>
                                                                            <!--<li><span class="desc_title">Alternative Phone :</span><span class="designation fnt-dm">{{ $member->alt_phone ?? '-' }}</span></li>
                                                                                        <li><span class="desc_title">Email :</span><span class="designation fnt-dm">{{ $member->email }}</span></li>-->
                                                                        @else
                                                                            <li><span class="desc_title">Phone
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter: blur(3px);">{{ $member->phone }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Alternative Phone
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter: blur(3px);">{{ $member->alt_phone ?? '-' }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Email
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter: blur(3px);">{{ $member->email }}</span>
                                                                            </li>
                                                                        @endif
                                                                        <li>
                                                                            <span class="desc_title">DOB (Age) :</span>
                                                                            <span
                                                                                class="designation fnt-dm">{{ \Carbon\Carbon::parse($member->member->birthday)->format('d M Y') }}
                                                                                ({{ \Carbon\Carbon::parse($member->member->birthday)->age }}
                                                                                years)</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="desc_title">Marital Status
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $marital_statuses->firstWhere('id', $member->member->marital_status_id)?->name ?? '-' }}
                                                                            </span>
                                                                        </li><br>
                                                                        <style>
                                                                            .view-contact-btn {
                                                                                position: relative;
                                                                                display: inline-block;
                                                                                overflow: hidden;
                                                                                font-size: 14px;
                                                                                color: #fff !important;
                                                                                line-height: 30px;
                                                                                background: linear-gradient(47deg, #0a5c63 0, #0BD6B4 100%);
                                                                                padding: 5px 30px;
                                                                                border-radius: 30px;
                                                                                z-index: 1;
                                                                                box-shadow: 0 5px 10px rgba(0, 0, 0, );
                                                                            }
                                                                        </style>

                                                                        @if (!$contact_view)
                                                                            <!--this profile not viewed by auth user-->
                                                                            <div class="btn-box mt-3">
                                                                                <a class="view-contact-btn"
                                                                                    onclick="view_this_contact({{ $member->id }},'{{ $auth_user->member->package_validity }}',{{ $auth_user->member->remaining_contact_view }},{{ $auth_user->member->remaining_daily_contact_view }},{{ $daily_contact_view }})">
                                                                                    View Contact Details</a>
                                                                            </div>
                                                                        @endif
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <!--Block-->
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/education-details.svg"
                                                                    class="icon" alt="" /></div>
                                                            Education Details
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        <li><span class="desc_title">Degree :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $degree->firstWhere('degree_id', optional($member->education)->degree)?->degree_name ?? '-' }}
                                                                            </span>
                                                                        </li>
                                                                        <li><span class="desc_title">Institution
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->education->institution ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Education Details
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->education->education_details ?? '-' }}</span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <!--Block-->
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/career-details.svg"
                                                                    class="icon" alt="" /></div>
                                                            Career Details
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        <li>
                                                                            <span class="desc_title">Occupation :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $occupation->firstWhere('occupation_id', $member->career->occupation ?? null)?->occupation ?? '-' }}
                                                                            </span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="desc_title">Sector :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $sector->firstWhere('id', $member->career->sector_id ?? null)?->name ?? '-' }}
                                                                            </span>
                                                                        </li>
                                                                        <li><span class="desc_title">Company Department
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->career->company_department ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Designation
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->career->designation ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Monthly Income
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->career->monthly_income ?? '-' }}</span>
                                                                        </li>
                                                                        <li>
                                                                            <span class="desc_title">Transferable Job
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $member->career && $member->career->transferable_job == 1 ? 'Yes' : ($member->career ? 'No' : '-') }}
                                                                            </span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <!--Block-->
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/family-location.svg"
                                                                    class="icon" alt="" /></div>
                                                            Family Location
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">

                                                                        <li><span class="desc_title">Country :</span><span
                                                                                class="designation fnt-dm">{{ $permanent_country ? $permanent_country->name : '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">State :</span><span
                                                                                class="designation fnt-dm">{{ $permanent_state ? $permanent_state->name : '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">City :</span><span
                                                                                class="designation fnt-dm">{{ $permanent_city ? $permanent_city->name : '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Location :</span><span
                                                                                class="designation fnt-dm">{{ $permanent_location ? $permanent_location->name : '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Pincode :</span><span
                                                                                class="designation fnt-dm">{{ $permanent_pincode ?: '-' }}</span>
                                                                        </li>

                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/work-place.svg"
                                                                    class="icon" alt="" /></div>
                                                            Work Location
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        @php
                                                                            $present_address = \App\Models\Address::where(
                                                                                'type',
                                                                                'present',
                                                                            )
                                                                                ->where('user_id', $member->id)
                                                                                ->first();
                                                                            $present_country_id =
                                                                                $present_address->country_id ?? '';
                                                                            $present_state_id =
                                                                                $present_address->state_id ?? '';
                                                                            $present_city_id =
                                                                                $present_address->city_id ?? '';

                                                                            $present_country = \App\Models\Country::find(
                                                                                $present_country_id,
                                                                            );
                                                                            $present_state = \App\Models\State::find(
                                                                                $present_state_id,
                                                                            );
                                                                            $present_city = \App\Models\City::find(
                                                                                $present_city_id,
                                                                            );
                                                                        @endphp

                                                                        <li><span class="desc_title">Country :</span><span
                                                                                class="designation fnt-dm">{{ $present_country ? $present_country->name : '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">State :</span><span
                                                                                class="designation fnt-dm">{{ $present_state ? $present_state->name : '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">City :</span><span
                                                                                class="designation fnt-dm">{{ $present_city ? $present_city->name : '-' }}</span>
                                                                        </li>

                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <!--Block-->
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/physical-artibutes.svg"
                                                                    class="icon" alt="" /></div>
                                                            Physical Attributes
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        <li><span class="desc_title">Height (in feet)
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute->height ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Weight (in kg)
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute->weight ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Complexion
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute->complexion ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Disability
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute->disability ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Blood Group
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute->blood_group ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Body Type
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute->body_type ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Physical Status
                                                                                :</span><span
                                                                                class="designation fnt-dm">{{ $member->physicalAttribute && $member->physicalAttribute->physical_status == 1 ? 'Normal' : ($member->physicalAttribute ? 'Physically Challenged' : '-') }}</span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/spirtual.svg"
                                                                    class="icon" alt="" /></div>
                                                            Spiritual Background
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        @php
                                                                            $spiritual_background = \App\Models\SpiritualBackground::where(
                                                                                'user_id',
                                                                                $member->id,
                                                                            )->first();
                                                                            $religion =
                                                                                $spiritual_background->religion_id ??
                                                                                '';
                                                                            $caste =
                                                                                $spiritual_background->caste_id ?? '';
                                                                            $sub_caste =
                                                                                $spiritual_background->sub_caste_id ??
                                                                                '';

                                                                            $religion_name =
                                                                                \App\Models\Religion::find($religion)
                                                                                    ->name ?? '-';
                                                                            $caste_name =
                                                                                \App\Models\Caste::find($caste)->name ??
                                                                                '-';
                                                                            $sub_caste_name =
                                                                                \App\Models\SubCaste::find($sub_caste)
                                                                                    ->name ?? '-';
                                                                        @endphp

                                                                        <li><span class="desc_title">Religion :</span><span
                                                                                class="designation fnt-dm">{{ $religion_name }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Caste :</span><span
                                                                                class="designation fnt-dm">{{ $caste_name }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Subcaste :</span><span
                                                                                class="designation fnt-dm">{{ $sub_caste_name }}</span>
                                                                        </li>

                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>

                                                    <!--Block-->
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/astrology.svg"
                                                                    class="icon" alt="" /></div>
                                                            Astrology Information (Horoscope)
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        @php
                                                                            $astrology = \App\Models\Astrology::where(
                                                                                'user_id',
                                                                                $member->id,
                                                                            )->first();

                                                                            $sun_sign_id = $astrology->sun_sign ?? null;
                                                                            $moon_sign_id =
                                                                                $astrology->moon_sign ?? null;
                                                                            $lagnam_id = $astrology->lagnam ?? null;

                                                                            $sun_sign_name =
                                                                                \App\Models\Raasi::where(
                                                                                    'raasi_id',
                                                                                    $sun_sign_id,
                                                                                )->first()->raasi ?? '-';
                                                                            $moon_sign_name =
                                                                                \App\Models\Raasi::where(
                                                                                    'raasi_id',
                                                                                    $moon_sign_id,
                                                                                )->first()->raasi ?? '-';
                                                                            $lagnam_name =
                                                                                \App\Models\Lagnam::where(
                                                                                    'lagnam_id',
                                                                                    $lagnam_id,
                                                                                )->first()->lagnam ?? '-';
                                                                            $have_dosham =
                                                                                $member->astrology->have_dosham ?? '-';
                                                                        @endphp

                                                                        @if ($horoscope_view)
                                                                            <li><span class="desc_title">Sun Sign
                                                                                    :</span><span
                                                                                    class="designation fnt-dm">{{ $sun_sign_name }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Moon Sign
                                                                                    :</span><span
                                                                                    class="designation fnt-dm">{{ $moon_sign_name }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Lagnam
                                                                                    :</span><span
                                                                                    class="designation fnt-dm">{{ $lagnam_name }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Time of Birth
                                                                                    :</span><span
                                                                                    class="designation fnt-dm">{{ isset($member->astrology) && $member->astrology->time_of_birth ? \Carbon\Carbon::parse($member->astrology->time_of_birth)->format('g:i A') : '-' }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Have Dosham
                                                                                    :</span>
                                                                                <span class="designation fnt-dm">
                                                                                    @if ($have_dosham === '0')
                                                                                        No
                                                                                    @elseif($have_dosham === '1')
                                                                                        Yes
                                                                                    @elseif($have_dosham === '2')
                                                                                        Don't Know
                                                                                    @else
                                                                                        -
                                                                                    @endif
                                                                                </span>
                                                                            </li>
                                                                            <li><span class="desc_title">City of Birth
                                                                                    :</span><span
                                                                                    class="designation fnt-dm">{{ $member->astrology->city_of_birth ?? '-' }}</span>
                                                                            </li>
                                                                        @else
                                                                            <li><span class="desc_title">Sun Sign
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter:blur(3px);">{{ $sun_sign_name }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Moon Sign
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter:blur(3px);">{{ $moon_sign_name }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Lagnam
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter:blur(3px);">{{ $lagnam_name }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Time of Birth
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter:blur(3px);">{{ isset($member->astrology) && $member->astrology->time_of_birth ? \Carbon\Carbon::parse($member->astrology->time_of_birth)->format('g:i A') : '-' }}</span>
                                                                            </li>
                                                                            <li><span class="desc_title">Have Dosham
                                                                                    :</span>
                                                                                <span class="designation fnt-dm"
                                                                                    style="filter:blur(3px);">
                                                                                    @if ($have_dosham === '0')
                                                                                        No
                                                                                    @elseif($have_dosham === '1')
                                                                                        Yes
                                                                                    @elseif($have_dosham === '2')
                                                                                        Don't Know
                                                                                    @else
                                                                                        -
                                                                                    @endif
                                                                                </span>
                                                                            </li>
                                                                            <li><span class="desc_title">City of Birth
                                                                                    :</span><span
                                                                                    class="designation fnt-dm"
                                                                                    style="filter:blur(3px);">{{ $member->astrology->city_of_birth ?? '-' }}</span>
                                                                            </li>
                                                                        @endif

                                                                        @if (!$horoscope_view)
                                                                            <!--this profile not viewed by auth user-->
                                                                            <div class="btn-box mt-3">
                                                                                <a class="view-contact-btn"
                                                                                    onclick="view_this_horoscope({{ $member->id }},'{{ $auth_user->member->package_validity }}',{{ $auth_user->member->remaining_horoscope_view }})">
                                                                                    View Horoscope</a>
                                                                            </div>
                                                                        @endif
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/healthy-lifestyle.svg"
                                                                    class="icon" alt="" /></div>
                                                            Lifestyle Information
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <ul class="desc_list">
                                                                        <li><span class="desc_title">Smoke :</span><span
                                                                                class="designation fnt-dm">{{ $member->lifestyle->smoke ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Drink :</span><span
                                                                                class="designation fnt-dm">{{ $member->lifestyle->drink ?? '-' }}</span>
                                                                        </li>
                                                                        <li><span class="desc_title">Diet :</span><span
                                                                                class="designation fnt-dm">{{ $member->lifestyle->diet ?? '-' }}</span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                    <li class="accordion block">
                                                        <div class="acc-btn">
                                                            <div class="icon-outer"><img
                                                                    src="<?php echo url(''); ?>/frontend/images/webimages/profile/family-details.svg"
                                                                    class="icon" alt="" /></div>
                                                            Family Information
                                                        </div>
                                                        <div class="acc-content">
                                                            <div class="content-text">
                                                                <div class="wrapper-box">
                                                                    <span class="desc_title text-primary"><b>Description
                                                                            :</b></span><br>
                                                                    <span class="designation fnt-dm">
                                                                        <?php
                                                                        if($member->family){
                                                                            echo  $member->family->about_family;
                                                                        }else{
                                                                            echo "-";
                                                                        }
                                                                        ?>
                                                                    </span>
                                                                    <ul class="desc_list">
                                                                        <!-- Family Status -->
                                                                        <li><span class="desc_title">Family Status :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $family_status->firstWhere('id', optional($member->family)->family_status)?->name ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Family Value -->
                                                                        <li><span class="desc_title">Family Value :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $family_value->firstWhere('id', optional($member->family)->family_value)?->name ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Family Type -->
                                                                        <li><span class="desc_title">Family Type :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ $family_type->firstWhere('id', optional($member->family)->family_type)?->name ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Poorvikam -->
                                                                        <li><span class="desc_title">Poorvikam :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->poorvikam ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Father Name -->
                                                                        <li><span class="desc_title">Father Name :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->father ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Father Occupation Details -->
                                                                        <li><span class="desc_title">Father Occupation
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->father_occ_details ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Mother Name -->
                                                                        <li><span class="desc_title">Mother Name :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->mother ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- Mother Occupation Details -->
                                                                        <li><span class="desc_title">Mother Occupation
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->mother_occ_details ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- No. of Sisters -->
                                                                        <li><span class="desc_title">No. of Sisters
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->no_of_sister ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- No. of Sisters Married -->
                                                                        <li><span class="desc_title">No. of Sisters Married
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->no_of_sister_married ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- No. of Brothers -->
                                                                        <li><span class="desc_title">No. of Brothers
                                                                                :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->no_of_brother ?? '-' }}
                                                                            </span>
                                                                        </li>

                                                                        <!-- No. of Brothers Married -->
                                                                        <li><span class="desc_title">No. of Brothers
                                                                                Married :</span>
                                                                            <span class="designation fnt-dm">
                                                                                {{ optional($member->family)->no_of_brother_married ?? '-' }}
                                                                            </span>
                                                                        </li>
                                                                    </ul>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="tab-pane fade" id="pills-profile" role="tabpanel"
                                                aria-labelledby="pills-profile-tab" tabindex="0">
                                                <span class="desc_title text-primary"><b>About :</b></span><br>
                                                <span class="designation fnt-dm">
                                                    <?php
                                                    if($member->partner_preference){
                                                        echo $member->partner_preference->about;
                                                    }else{
                                                        echo "-";
                                                    }
                                                    ?>
                                                </span>
                                                <ul class="desc_list1">
                                                    <li><span class="desc_title">Marital Status :</span>
                                                        <span class="designation fnt-dm">
                                                            @if (optional($member->partner_preference)->marital_status)
                                                                {{ optional($marital_statuses->firstWhere('id', optional($member->partner_preference)->marital_status))->name ?? '-' }}
                                                            @else
                                                                -
                                                            @endif
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">Degree :</span><span
                                                            class="designation fnt-dm">{{ optional($degree->firstWhere('degree_id', optional($member->partner_preference)->degree))->degree_name ?? '-' }}</span>
                                                    </li>
                                                    <li><span class="desc_title">Occupation :</span><span
                                                            class="designation fnt-dm">{{ optional($occupation->firstWhere('occupation_id', optional($member->partner_preference)->occupation))->occupation ?? '-' }}</span>
                                                    </li>
                                                    <li><span class="desc_title">Sector :</span><span
                                                            class="designation fnt-dm">{{ optional($sector->firstWhere('id', optional($member->partner_preference)->sector))->name ?? '-' }}</span>
                                                    </li>
                                                    @php
                                                        $partnerPreference = optional($member->partner_preference);

                                                        $country_id = $partnerPreference->country ?? null;
                                                        $state_id = $partnerPreference->state ?? null;
                                                        $city_id = $partnerPreference->city ?? null;
                                                    @endphp

                                                    <li><span class="desc_title">Country :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional(App\Models\Country::find($country_id))->name ?? '-' }}
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">State :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional(App\Models\State::find($state_id))->name ?? '-' }}
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">City :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional(App\Models\City::find($city_id))->name ?? '-' }}
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">Body Type :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->body_type ?? '-' }}
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">Physical Status :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->physical_status == '1' ? 'Normal' : (optional($member->partner_preference)->physical_status == '0' ? 'Physically Challenged' : '-') }}
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">Complexion :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->complexion ?? '-' }}
                                                        </span>
                                                    </li>

                                                    <li><span class="desc_title">Have Dosham :</span>
                                                        <span class="designation fnt-dm">
                                                            @if (optional($member->partner_preference)->dosham === '0')
                                                                No
                                                            @elseif(optional($member->partner_preference)->dosham === '1')
                                                                Yes
                                                            @elseif(optional($member->partner_preference)->dosham === '2')
                                                                Doesn't Matter
                                                            @else
                                                                -
                                                            @endif
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">Family Status :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->family_status ? optional($family_status->find(optional($member->partner_preference)->family_status))->name : '-' }}
                                                        </span>
                                                    </li>

                                                    <li><span class="desc_title">Family Type :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->family_type ? optional($family_type->find(optional($member->partner_preference)->family_type))->name : '-' }}
                                                        </span>
                                                    </li>
                                                    <li><span class="desc_title">Smoking Habit :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->smoking_habit ?? '-' }}
                                                        </span>
                                                    </li>

                                                    <li><span class="desc_title">Drinking Habit :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->drinking_habit ?? '-' }}
                                                        </span>
                                                    </li>

                                                    <li><span class="desc_title">Diet Habit :</span>
                                                        <span class="designation fnt-dm">
                                                            {{ optional($member->partner_preference)->diet_habit ?? '-' }}
                                                        </span>
                                                    </li>
                                                </ul>
                                            </div>

                                            @php $images = App\Models\Upload::where('type', 'gallery')->where('user_id', $member->id)->get(); @endphp


                                            <div class="tab-pane fade" id="pills-contact" role="tabpanel"
                                                aria-labelledby="pills-contact-tab" tabindex="0">
                                                <div class="row gy-4">
                                                    @if ($images->isNotEmpty())
                                                        @foreach ($images as $image)
                                                            <div class="col-md-3 col-6">
                                                                <div class="profile-img-box">
                                                                    @if ($gallery_view)
                                                                        <a href="{{ url('' . $image->image_path) }}"
                                                                            data-fancybox="gallery"><img
                                                                                src="{{ url('' . $image->image_path) }}"
                                                                                alt="" /></a>
                                                                    @else
                                                                        <a><img src="{{ url('' . $image->image_path) }}"
                                                                                alt=""
                                                                                style="filter: blur(10px);" /></a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="text-center">
                                                            <span>No image found!</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                @if ($images->isNotEmpty() && !$gallery_view)
                                                    <!--this profile not viewed by auth user-->
                                                    <div class="btn-box mt-3">
                                                        <a class="view-contact-btn"
                                                            onclick="view_this_gallery({{ $member->id }},'{{ $auth_user->member->package_validity }}',{{ $auth_user->member->remaining_gallery_image_view }})">
                                                            View Gallery</a>
                                                    </div>
                                                @endif
                                            </div>



                                            @php $horoscope_images = App\Models\Upload::where('type', 'horoscope')->where('user_id', $member->id)->get(); @endphp


                                            <div class="tab-pane fade" id="pills-horoscope" role="tabpanel"
                                                aria-labelledby="pills-horoscope-tab" tabindex="0">
                                                <div class="row gy-4">
                                                    @if ($horoscope_images->isNotEmpty())
                                                        @foreach ($horoscope_images as $image)
                                                            <div class="col-md-3 col-6">
                                                                <div class="profile-img-box">
                                                                    @if ($horoscope_view)
                                                                        <a href="{{ url('' . $image->image_path) }}"
                                                                            data-fancybox="gallery"><img
                                                                                src="{{ url('' . $image->image_path) }}"
                                                                                alt="" /></a>
                                                                    @else
                                                                        <a><img src="{{ url('' . $image->image_path) }}"
                                                                                alt=""
                                                                                style="filter: blur(10px);" /></a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        @endforeach
                                                    @else
                                                        <div class="text-center">
                                                            <span>No image found!</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                @if ($horoscope_images->isNotEmpty() && !$horoscope_view)
                                                    <!--this profile not viewed by auth user-->
                                                    <div class="btn-box mt-3">
                                                        <a class="view-contact-btn"
                                                            onclick="view_this_horoscope({{ $member->id }},'{{ $auth_user->member->package_validity }}',{{ $auth_user->member->remaining_horoscope_view }})">
                                                            View Horoscope</a>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="tab-pane fade" id="pills-horoscope-score" role="tabpanel"
                                                aria-labelledby="pills-horoscope-score-tab" tabindex="0">
                                                <h1>Tseting</h1>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </section>





    <!-- Ignore Modal -->
    <div class="modal fade ignore_member_modal" id="modal-zoom">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">Ignore Member!</h5>
                    <button type="button" class="close" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure that you want to ignore this member?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary" id="ignore_button">Ignore</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Report Profile -->
    <div class="modal fade report_modal" id="modal-zoom">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">Report Member!</h5>
                    <button type="button" class="close" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('reportusers.store') }}" id="report-modal-form" method="POST">
                        @csrf
                        <input type="hidden" name="member_id" id="member_id" value="">
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label">Report Reason<span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <textarea name="reason" rows="4" class="form-control" placeholder="Report Reason" required></textarea>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" onclick="submitReport()">Report</button>
                </div>
            </div>
        </div>
    </div>

    @include('frontend.modals.package_update_alert_modal')
    @include('frontend.modals.confirm_modal')
    @include('frontend.modals.contact_view_notification_modal')

    <script>
        function open_nav() {
            console.log("open_nav");

            const popup = document.querySelector('.limit-popup');
            if (popup) {
                popup.style.display = 'Block'; // Hides the popup
            }
            const popup1 = document.querySelector('.modal-backdrop');
            if (popup1) {
                popup1.style.position = 'fixed'; // Hides the popup
            }
        }
    </script>

    <style>
        .toast.toast-success {
            background-color: #266f26 !important;
            opacity: 1 !important;
        }

        .toast.toast-error {
            background-color: #b50415 !important;
            opacity: 1 !important;
        }
    </style>

    <!-- Include jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

    <!-- Toastr CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <!-- Toastr JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            @if (session('error'))
                toastr.error("{{ session('error') }}", "Error", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            @endif

            @if (session('success'))
                toastr.success("{{ session('success') }}", "Success", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            @endif

            @if (session('info'))
                toastr.info("{{ session('info') }}", "Info", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            @endif

            @if (session('warning'))
                toastr.warning("{{ session('warning') }}", "Warning", {
                    timeOut: 7000,
                    closeButton: true,
                    progressBar: true
                });
            @endif
        });
    </script>



    <script>
        function view_this_horoscope(id, package_validity, remaining_horoscope_view) {
            let today = new Date();
            let validityDate = new Date(package_validity);

            if (validityDate < today || remaining_horoscope_view <= 0) {
                $('.package_update_alert_modal').modal('show');
            } else {
                $('.confirm_modal').modal('show');
                $("#confirm_modal_title").html("Confirm to see horoscope");
                $("#confirm_modal_content").html(
                    "<p class='fs-14'>Are you sure confirm to see this member horoscope?</p><p><b>Remaining Horoscope View : </b>" +
                    remaining_horoscope_view +
                    "</p><small class='text-danger fs-12' >** View the gallery will cost 1 from your remaining horoscope view **</small>"
                );
                $("#confirm_button").attr("onclick", "do_view_this_horoscope(" + id + ")");
            }
        }

        function view_this_gallery(id, package_validity, remaining_gallery_view) {
            let today = new Date();
            let validityDate = new Date(package_validity);

            if (validityDate < today || remaining_gallery_view <= 0) {
                $('.package_update_alert_modal').modal('show');
            } else {
                $('.confirm_modal').modal('show');
                $("#confirm_modal_title").html("Confirm to see gallery");
                $("#confirm_modal_content").html(
                    "<p class='fs-14'>Are you sure confirm to see this member gallery?</p><p><b>Remaining Gallery View : </b>" +
                    remaining_gallery_view +
                    "</p><small class='text-danger fs-12' >** View the gallery will cost 1 from your remaining gallery view **</small>"
                );
                $("#confirm_button").attr("onclick", "do_view_this_gallery(" + id + ")");
            }
        }

        function view_this_contact(id, package_validity, remaining_contact_view, remaining_daily_contact_view,
            daily_contact_view) {
            // alert(remaining_daily_contact_view);

            let today = new Date();
            let validityDate = new Date(package_validity);

            if (validityDate < today || remaining_contact_view <= 0) {
                $('.package_update_alert_modal').modal('show');
            } else if (remaining_daily_contact_view <= daily_contact_view) {
                open_nav();
                $('.contact_view_notification_modal').modal('show');
            } else {
                $('.confirm_modal').modal('show');
                $("#confirm_modal_title").html("Confirm to see contact details");
                $("#confirm_modal_content").html(
                    "<p class='fs-14'>Are you sure confirm to see this member contact?</p><p><b>Remaining Contact View : </b>" +
                    remaining_contact_view +
                    "</p><small class='text-danger fs-12' >** View the contact details will cost 1 from your remaining contact view **</small>"
                );
                $("#confirm_button").attr("onclick", "do_view_this_contact(" + id + ")");
            }
        }


        function do_view_this_gallery(id) {
            $('.confirm_modal').modal('hide');
            $.post('{{ route('view_gallery_details') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        location.reload();
                    } else {
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );
        }

        function do_view_this_horoscope(id) {
            $('.confirm_modal').modal('hide');
            $.post('{{ route('view_horoscope_details') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        location.reload();
                    } else {
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );
        }

        function do_view_this_contact(id) {
            $('.confirm_modal').modal('hide');
            $.post('{{ route('view_contact_details') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        location.reload();
                    } else {
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );
        }



        // interest
        function express_interest(id, package_validity, remaining_interest) {

            let today = new Date();
            let validityDate = new Date(package_validity);

            if (validityDate < today || remaining_interest <= 0) {
                $('.package_update_alert_modal').modal('show');
            } else {
                $("#interest_a_id_" + id).removeAttr("onclick");
                $("#interest_id_" + id).html("Processing...");
                $.post('{{ route('express-interest.store') }}', {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    function(data) {
                        if (data == 1) {
                            $("#interest_id_" + id).html("Interest Expressed");
                            // $("#interest_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
                            toastr.success('Interest Expressed Sucessfully.', 'Success');

                        } else {
                            $("#interest_id_" + id).html("Interest");
                            toastr.error('Something went wrong', 'Error');
                        }
                    }
                );
            }

        }



        // Shortlist
        function do_shortlist(id) {
            $("#shortlist_a_id_" + id).removeAttr("onclick");
            $("#shortlist_id_" + id).html("Shortlisting...");
            $.post('{{ route('member.add_to_shortlist') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        $("#shortlist_id_" + id).html("Shortlisted");
                        // $("#shortlist_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
                        $("#shortlist_a_id_" + id).attr("onclick", "remove_shortlist(" + id + ")");
                        toastr.success('You Have Shortlisted This Member.', 'Success');

                    } else {
                        $("#shortlist_id_" + id).html("Shortlist");
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );
        }

        function remove_shortlist(id) {
            $("#shortlist_a_id_" + id).removeAttr("onclick");
            $("#shortlist_id_" + id).html("Removing..");
            $.post('{{ route('member.remove_from_shortlist') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        $("#shortlist_id_" + id).html("Shortlist");
                        // $("#shortlist_id_" + id).attr("class", "d-block fs-10 opacity-60 text-dark");
                        $("#shortlist_a_id_" + id).attr("onclick", "do_shortlist(" + id + ")");
                        toastr.success('You Have Removed This Member From Your Shortlist.', 'Success');

                    } else {
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );
        }


        // Ignore
        function ignore_member(id) {
            $('.ignore_member_modal').modal('show');
            $("#ignore_button").attr("onclick", "do_ignore(" + id + ")");
        }

        function do_ignore(id) {
            // Prevent multiple request sending
            $("#ignore_button").removeAttr("onclick");
            $('.ignore_member_modal').modal('hide');

            $.post('{{ route('member.add_to_ignore_list') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        $("#block_id_" + id).hide();
                        toastr.success('You Have Ignored This Member.', 'Success');
                    } else {
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );

        }



        //report member
        function report_member(id) {
            $('.report_modal').modal('show');
            $('#member_id').val(id);
        }

        function submitReport() {
            $('#report-modal-form').submit();
        }
    </script>




@endsection
