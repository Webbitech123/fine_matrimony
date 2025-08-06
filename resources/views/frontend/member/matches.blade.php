@extends('frontend.app.layout')
@section('content')

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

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

        .team-matches .team-block-inner-one {
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
            z-index: 1;
            background: #fff;
            border-radius: 10px;
        }

        .team-matches .team-block-inner-one .image-box {
            width: 100%;
            height: 200px;
        }

        .team-matches .team-block-inner-one .image-box {
            width: 100%;
            height: 265px;
        }

        .team-matches .team-block-inner-one .image-box img {
            width: 100%;
            height: 135%;
            object-fit: cover;
        }

        .team-matches .team-block-inner-one:hover .shape-small {
            bottom: 0px;
            right: 0px;
            position: absolute;
            z-index: 5;
            display: block;
            transition: 0.6s;
            pointer-events: none;
        }

        .team-matches .team-block-inner-one .shape-small {
            display: none;
        }

        .team-matches .team-block-inner-one:hover .shape-small i {
            position: absolute;
            right: 10px;
            /* z-index: 99999; */
            bottom: 10px;
            font-size: 16px;
            color: #fff;
        }

        .team-block-inner-one .inner-box {
            position: relative;
            background: #fff;
            /*  padding: 25px;*/
            /*  text-align: center;*/
            border-top-right-radius: 200px;
            border-top-left-radius: 200px;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
        }

        .team-block-inner-one .inner-box .image-box {
            position: relative;
            /*background: #4527a4;
                  border-radius: 50%;*/
            overflow: hidden;
            object-position: top;
            aspect-ratio: 1;
            border-top-right-radius: 15px;
            border-top-left-radius: 15px;
        }

        .team-block-inner-one .inner-box .image-box img {
            width: 100%;
            /*  border-radius: 50%;*/
            transition: all 500ms ease;
        }

        .team-block-inner-one:hover .inner-box .image-box img {
            transform: scale(1.1);
        }

        .team-block-inner-one .inner-box .lower-content {
            position: relative;
            padding: 15px;

        }

        .team-block-inner-one .inner-box .lower-content h2 {
            position: relative;
            display: block;
            font-size: 20px;
            line-height: 20px;
            font-weight: 600;
            color: #222;
            /* text-transform: uppercase; */
            margin-bottom: 10px;

        }

        .team-block-inner-one .inner-box .lower-content ul {}

        .team-block-inner-one .inner-box .desc-list li {
            font-size: 13px;
            color: #000;
        }

        .desc-title {
            color: #29abe2;
            margin-right: 20px;
        }

        .team-block-inner-one .inner-box .lower-content h2 a span {
            font-size: 11px;
        }

        .team-block-inner-one .inner-box .lower-content h2 a {
            display: inline-block;
            color: #222;
        }

        .team-block-inner-one .inner-box .lower-content h2 small {
            font-size: 14px;
        }

        .team-block-inner-one .inner-box .lower-content h2 small span {
            color: #29abe2;
        }

        .team-block-inner-one .inner-box .lower-content h2 a:hover {
            color: #ed1e79;
        }

        .team-block-inner-one .inner-box .lower-content .designation {
            position: relative;
            font-size: 13px;
        }

        .team-block-inner-one .inner-box .lower-content .icon-1 {
            position: absolute;
            left: 7px;
            top: -77px;
            background: #131d27;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            -webkit-animation: zoom-fade 5s infinite linear;
            animation: zoom-fade 5s infinite linear;
        }

        .team-block-inner-one .inner-box .lower-content .icon-2 {
            position: absolute;
            right: -4px;
            top: -115px;
            background: #ff0000;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            -webkit-animation: zoom-fade 2s infinite linear;
            animation: zoom-fade 2s infinite linear;
        }

        .text-primary {
            color: #29abe2;
        }

        .text-primary:hover {
            color: #29abe2;
        }

        .text-primary:active {
            color: #29abe2;
        }

        .mySwiper .swiper-wrapper img {
            border-radius: 10px;

        }
    </style>

    <section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">

        <div class="container cont">
            <div class="mb-4">
                <ul class="top-header-list mb-4">
                    <li><a>All Matches</a></li>
                    <li><a>Newly Joined</a></li>
                    <li><a>Nearby Matches</a></li>
                    <li><a>Viewed you</a></li>
                </ul>
            </div>
            <div class="title-top-check mb-4">
                <h4>{{ $count }} Matches</h4>
                <div class="check-top">
                    <input type="checkbox" id="show" />
                    <label for="show">Show profiles I have not viewed</label>
                </div>
                <div class="check-top">
                    <input type="checkbox" id="showWithPhoto" />
                    <label for="showWithPhoto">Show profiles with photos only</label>
                </div>
            </div>

            <div class="maintab matches">
                <!-- Tab headers -->
                <div class="row">
                    <div class="col-lg-3">
                        <div class="sidebar-matches">
                            <!-- Tabs -->
                            <div class="tabs">
                                <button class="tab-button active" onclick="openTab(event, 'recent')">Filter
                                    Profiles</button>
                                <button class="tab-button" onclick="openTab(event, 'new')">Sort Profiles</button>
                            </div>
                            <!-- Tab Content: Rece  ntly Active -->
                            <div id="recent" class="tab-content active">
                                <div class="filter-accordion">
                                    <!-- Accordion Item: Age Range -->
                                    <button class="accordion active">Basic Details <span
                                            class="arrow">&#9662;</span></button>
                                    <div class="panel" style="display: block;">
                                        <!-- or add a class like 'open' if you're using CSS -->
                                        <div class="age-field field-detail">
                                            <label>Age</label><br>
                                            <div>
                                                <span id="minAgeDisplay">-</span> yrs - <span id="maxAgeDisplay">-</span>
                                                yrs
                                                <span class="edit-icon" onclick="openAgePopup()">&#9998;</span>
                                            </div>
                                        </div>
                                        <div class="height-field field-detail">
                                            <label>Height</label><br>
                                            <div>
                                                <span id="minHeightDisplay">-</span> feet - <span
                                                    id="maxHeightDisplay">-</span> feet
                                                <span class="edit-icon" onclick="openHeightPopup()">&#9998;</span>
                                            </div>
                                        </div>
                                        <div class="profile-field field-detail">
                                            <label>Profile Created By</label><br>
                                            <div>
                                                <span id="profileDisplay">-</span>
                                                <span class="edit-icon" onclick="openPopup('Profile')">&#9998;</span>
                                            </div>
                                        </div>
                                        <div class="marital-field field-detail">
                                            <label>Marital Status</label><br>
                                            <div>
                                                <span id="maritalDisplay">-</span>
                                                <span class="edit-icon" onclick="openPopup('Marital')">&#9998;</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="filter-accordion">
                                    <!-- Accordion Item: Age Range -->
                                    <button class="accordion">Professional Details <span class="arrow">&#9662;</span>
                                    </button>
                                    <div class="panel">
                                        <div class="career-field field-detail">
                                            <label>Degree</label><br>
                                            <div>
                                                <span id="degreeDisplay">-</span>
                                                <span class="edit-icon" onclick="openPopup('Degree')">&#9998;</span>
                                            </div>
                                        </div>
                                        <div class="occupation-field field-detail">
                                            <label>Occupation</label><br>
                                            <div>
                                                <span id="occupationDisplay">-</span>
                                                <span class="edit-icon" onclick="openPopup('Occupation')">&#9998;</span>
                                            </div>
                                        </div>
                                        <div class="sector-field field-detail">
                                            <label>Sector</label><br>
                                            <div>
                                                <span id="sectorDisplay">-</span>
                                                <span class="edit-icon" onclick="openPopup('Sector')">&#9998;</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button class="accordion">Religious Details <span class="arrow">&#9662;</span></button>
                                <div class="panel">
                                    <!-- Denomination Field -->
                                    <div class="denomination-field field-detail">
                                        <label>Denomination</label><br>
                                        <div>
                                            <span id="denominationDisplay">Catholic</span>
                                            <span class="edit-icon" onclick="openPopup('Denomination')">&#9998;</span>
                                        </div>
                                    </div>

                                    <!-- Division Field -->
                                    <div class="division-field field-detail">
                                        <label>Division</label><br>
                                        <div>
                                            <span id="divisionDisplay">Roman Catholic</span>
                                            <span class="edit-icon" onclick="openPopup('Division')">&#9998;</span>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <!-- Tab Content: sort-profile -->
                            <div id="new" class="tab-content sort-profile">
                                <h4>Sort profiles on the basis of</h4>
                                <form>
                                    <div class="sort-list">
                                        <label for="type_1">
                                            <h5>Last Login</h5>
                                            <p>Show recently logged-in members first</p>
                                        </label>
                                        <input id="type_1" name="sortlist" type="radio" />
                                    </div>

                                    <div class="sort-list">
                                        <label for="type_2">
                                            <h5>Date Created</h5>
                                            <p>Show recently created profiles first </p>
                                        </label>
                                        <input id="type_2" name="sortlist" type="radio" />
                                    </div>

                                    <div class="sort-list">
                                        <label for="type_3">
                                            <h5>Latest Photos</h5>
                                            <p>Show members who have added photos recently first</p>
                                        </label>
                                        <input id="type_3" name="sortlist" type="radio" />
                                    </div>
                                    <div class="text-center"><button class="btn btn-primary">Apply</button></div>
                                </form>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="team-matches">
                            <div class="row ">
                                @if ($data)
                                    @foreach ($data as $key => $value)
                                        @php
                                            $member = \App\Models\User::find($value['id']);
                                            $auth_user = \App\Models\User::find(auth()->user()->id);
                                            $marital_statuses = \App\Models\MaritalStatus::all();
                                            $degree = \App\Models\Degree::all();
                                        @endphp

                                        @php
                                            $liked = App\Models\LikedProfile::where('user_id', $member->id)
                                                ->where('liked_by', auth()->id())
                                                ->exists();

                                            $likeCount = App\Models\LikedProfile::where(
                                                'user_id',
                                                $member->id,
                                            )->count();

                                        @endphp

                                        <div class="col-lg-12 pl-1 pr-1" id="block_id_{{ $member->id }}">
                                            <div class="team-block-inner-one">
                                                <div class="row">
                                                    <div class="col-lg-4 p-0">

                                                        <figure class="image-box">
                                                            @if ($member->member->marital_status_id != '' && $member->member->marital_status_id != null)
                                                                @if ($member->member->marital_status_id != 1)
                                                                    <div class="wrap">
                                                                        <span
                                                                            class="ribbon6">{{ $marital_statuses->firstWhere('id', $member->member->marital_status_id)?->name ?? '-' }}</span>
                                                                    </div>
                                                                @endif
                                                            @endif
                                                            <a href="{{ route('member_profile', $member->id) }}"><img
                                                                    src="{{ $value['photo'] }}" alt=""></a>
                                                        </figure>
                                                    </div>
                                                    <div class="col-lg-8">
                                                        <div class="inner-box">
                                                            <div class="lower-content">

                                                                <h2 class="fnt-dm"><a
                                                                        href="{{ route('member_profile', $member->id) }}">{{ $value['name'] }}</a>
                                                                    <small>(Member Id :
                                                                        <span>{{ $member->user_unique_id }}</span>)</small>
                                                                    @if ($member->id_proof_status == 1)
                                                                        <span class="verify-member"><i
                                                                                class="bi bi-check2-circle"></i> Verified
                                                                            Member </span>
                                                                    @endif
                                                                    <div class="detail-heart"
                                                                        style="position: absolute;right: 0; top:0;">
                                                                        <i class="fa fa-heart like-icon"
                                                                            data-user-id="{{ $member->id }}"
                                                                            style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                                        @if ($likeCount)
                                                                            <p style="font-size:12px">
                                                                                {{ $likeCount }}Like</p>
                                                                        @endif
                                                                    </div>
                                                                </h2>


                                                                @if ($member->isOnline())
                                                                    <span style="color:green;">● Online</span>
                                                                @else
                                                                    @if ($member->lastSeen())
                                                                        <span>Last seen: {{ $member->lastSeen() }}</span>
                                                                    @endif
                                                                @endif

                                                                <br>



                                                                <ul class="desc-list">
                                                                    <li><span class="desc-title">Age</span><span
                                                                            class="designation fnt-dm">{{ \Carbon\Carbon::parse($member->member->birthday)->age }}
                                                                            years</span></li>
                                                                    <li><span class="desc-title">Marital Status</span><span
                                                                            class="designation fnt-dm">{{ $marital_statuses->firstWhere('id', $member->member->marital_status_id)?->name ?? '-' }}</span>
                                                                    </li>
                                                                    <li><span class="desc-title">Education</span><span
                                                                            class="designation fnt-dm">{{ $degree->firstWhere('degree_id', optional($member->education)->degree)?->degree_name ?? '-' }}</span>
                                                                    </li>


                                                                    @php
                                                                        $permanent_address = \App\Models\Address::where(
                                                                            'type',
                                                                            'permanent',
                                                                        )
                                                                            ->where('user_id', $member->id)
                                                                            ->first();
                                                                        $permanent_country_id =
                                                                            $permanent_address->country_id ?? '';
                                                                        $permanent_state_id =
                                                                            $permanent_address->state_id ?? '';
                                                                        $permanent_city_id =
                                                                            $permanent_address->city_id ?? '';
                                                                        $permanent_location_id =
                                                                            $permanent_address->location_id ?? '';
                                                                        $permanent_pincode =
                                                                            $permanent_address->pincode ?? '';

                                                                        $permanent_country = \App\Models\Country::find(
                                                                            $permanent_country_id,
                                                                        );
                                                                        $permanent_state = \App\Models\State::find(
                                                                            $permanent_state_id,
                                                                        );
                                                                        $permanent_city = \App\Models\City::find(
                                                                            $permanent_city_id,
                                                                        );
                                                                        $permanent_location = \App\Models\Location::find(
                                                                            $permanent_location_id,
                                                                        );
                                                                    @endphp


                                                                    @php
                                                                        $interest_class = 'text-primary';
                                                                        $do_expressed_interest = \App\Models\ExpressInterest::where(
                                                                            'user_id',
                                                                            $member->id,
                                                                        )
                                                                            ->where('interested_by', Auth::user()->id)
                                                                            ->first();

                                                                        $received_expressed_interest = \App\Models\ExpressInterest::where(
                                                                            'user_id',
                                                                            Auth::user()->id,
                                                                        )
                                                                            ->where('interested_by', $member->id)
                                                                            ->first();

                                                                        if (
                                                                            empty($do_expressed_interest) &&
                                                                            empty($received_expressed_interest)
                                                                        ) {
                                                                            $interest_onclick = 1;
                                                                            $interest_text = 'Interest';
                                                                            $interest_class = 'text-dark';
                                                                            $message_modal_type = 'express_first';
                                                                        } elseif (
                                                                            !empty($received_expressed_interest)
                                                                        ) {
                                                                            $interest_onclick = 'do_response';
                                                                            if (
                                                                                $received_expressed_interest->status ==
                                                                                0
                                                                            ) {
                                                                                $interest_text = 'Response to Interest';
                                                                                $message_modal_type = 'response_needed';
                                                                            } else {
                                                                                $interest_text =
                                                                                    'You Accepted Interest';
                                                                                $message_modal_type = 'go_to_message';
                                                                            }
                                                                        } else {
                                                                            $interest_onclick = 0;
                                                                            if ($do_expressed_interest->status == 0) {
                                                                                $interest_text = 'Interest Expressed';
                                                                                $message_modal_type =
                                                                                    'waiting_response';
                                                                            } else {
                                                                                $interest_text = 'Interest Accepted';
                                                                                $message_modal_type = 'go_to_message';
                                                                            }
                                                                        }
                                                                    @endphp


                                                                    <li><span class="desc-title">location</span><span
                                                                            class="designation fnt-dm">{{ $permanent_city ? $permanent_city->name : '-' }}
                                                                            ,
                                                                            {{ $permanent_state ? $permanent_state->name : '-' }}
                                                                            ,
                                                                            {{ $permanent_country ? $permanent_country->name : '-' }}</span>
                                                                    </li>
                                                                </ul>
                                                            </div>
                                                            <div class="user-icons mobile-view">
                                                                <ul id="v-pills-tab1" role="tablist">
                                                                    <li> <a class="nav-link active"
                                                                            href="{{ route('member_profile', $member->id) }}">
                                                                            <div><i class="bi bi-person"></i> </div>
                                                                            <div>View Profile</div>
                                                                        </a></li>
                                                                    <li>
                                                                        <a class="nav-link {{ $interest_class }}"
                                                                            id="interest_a_id_{{ $member->id }}"
                                                                            @if ($interest_onclick == 1) onclick="express_interest({{ $member->id }}, '{{ $auth_user->member->package_validity }}', {{ $auth_user->member->remaining_interest }})"
                                                                    @elseif($interest_onclick == 'do_response') href="{{ route('interest_requests') }}" @endif>
                                                                            <div>
                                                                                <i class="bi bi-heart"></i>
                                                                            </div>
                                                                            <div id="interest_id_{{ $member->id }}">
                                                                                {{ $interest_text }}</div>
                                                                        </a>
                                                                    </li>

                                                                    @php
                                                                        $shortlist = \App\Models\Shortlist::where(
                                                                            'user_id',
                                                                            $member->id,
                                                                        )
                                                                            ->where('shortlisted_by', Auth::user()->id)
                                                                            ->first();
                                                                        if (empty($shortlist)) {
                                                                            $shortlist_onclick = 1;
                                                                            $shortlist_text = 'Shortlist';
                                                                            $shortlist_class = 'text-dark';
                                                                        } else {
                                                                            $shortlist_onclick = 0;
                                                                            $shortlist_text = 'Shortlisted';
                                                                            $shortlist_class = 'text-primary';
                                                                        }
                                                                    @endphp


                                                                    <li>
                                                                        <a id="shortlist_a_id_{{ $member->id }}"
                                                                            @if ($shortlist_onclick == 1) onclick="do_shortlist({{ $member->id }})"
                                                                    @else
                                                                    onclick="remove_shortlist({{ $member->id }})" @endif
                                                                            class="nav-link {{ $shortlist_class }}">
                                                                            <div><i class="bi bi-list-check"></i></div>
                                                                            <div id="shortlist_id_{{ $member->id }}">
                                                                                {{ $shortlist_text }}</div>
                                                                        </a>
                                                                    </li>

                                                                    @php
                                                                        $profile_reported = \App\Models\ReportedUser::where(
                                                                            'user_id',
                                                                            $member->id,
                                                                        )
                                                                            ->where('reported_by', Auth::user()->id)
                                                                            ->first();
                                                                        if (empty($profile_reported)) {
                                                                            $report_onclick = 1;
                                                                            $report_text = 'Report';
                                                                            $report_class = 'text-dark';
                                                                        } else {
                                                                            $report_onclick = 0;
                                                                            $report_text = 'Reported';
                                                                            $report_class = 'text-primary';
                                                                        }
                                                                    @endphp

                                                                    <li>
                                                                        <a class="nav-link"
                                                                            onclick="ignore_member({{ $member->id }})">
                                                                            <div><i class="bi bi-ban"></i></div>
                                                                            <div>Ignore</div>
                                                                        </a>
                                                                    </li>

                                                                    <li>
                                                                        <a class="nav-link {{ $report_class }}"
                                                                            id="report_a_id_{{ $member->id }}"
                                                                            @if ($report_onclick == 1) onclick="report_member({{ $member->id }})" @endif>
                                                                            <div><i class="bi bi-exclamation-circle"></i>
                                                                            </div>
                                                                            <div>{{ $report_text }}</div>
                                                                        </a>
                                                                    </li>

                                                                </ul>
                                                            </div>


                                                            @php

                                                                $viewExists = App\Models\ViewContact::where(
                                                                    'viewed_by',
                                                                    auth()->id(),
                                                                )
                                                                    ->where('user_id', $member->id)
                                                                    ->exists();
                                                            @endphp



                                                            <div class="contact-dev my-3 pl-4">
                                                                <div class="row ">
                                                                    <a class="btn btn-send-msg"
                                                                        onclick="handleSendMessage('{{ $message_modal_type }}', {{ $member->id }})">
                                                                        <i class="fa fa-comments mr-1"></i> Send Message
                                                                    </a>
                                                                    @if ($viewExists)
                                                                        <a href="javascript:void(0);"
                                                                            class="btn btn-call-now" data-toggle="modal"
                                                                            data-target="#callConfirmModal"
                                                                            data-phone="{{ $member->phone }}"
                                                                            data-member-id="{{ $member->id }}">
                                                                            <i class="fa fa-phone mr-1"></i>Call Now
                                                                        </a>
                                                                    @else
                                                                        <a href="{{ route('member_profile', $member->id) }}"
                                                                            class="btn btn-call-now">
                                                                            <i class="fa fa-phone mr-1"></i>Call Now
                                                                        </a>
                                                                    @endif
                                                                </div>
                                                            </div>


                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </section>


    <div class="modal fade" id="callConfirmModal" tabindex="-1" role="dialog" aria-labelledby="callConfirmModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Call</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span>&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Are you sure you want to call this member?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <a href="#" class="btn btn-primary" id="confirmCallBtn">Call Now</a>
                </div>
            </div>
        </div>
    </div>





    <!-- 1. When user needs to express interest first -->
    <div class="modal fade" id="expressFirstModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Express Interest First</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>You haven't expressed interest in this user yet. Would you like to express interest now?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary"
                        onclick="express_interest({{ $member->id }}, '{{ $auth_user->member->package_validity }}', {{ $auth_user->member->remaining_interest }})">Express
                        Interest</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. When interest is expressed but waiting for response -->
    <div class="modal fade" id="waitingResponseModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Waiting for Response</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>You've already expressed interest in this user. Please wait for their response.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. When response to interest is needed -->
    <div class="modal fade" id="responseNeededModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Response Needed</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>This user has expressed interest in you. Please respond to their interest request before messaging.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Later</button>
                    <a href="{{ route('interest_requests') }}" class="btn btn-primary">Respond to Interest</a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. When interest is accepted and can message -->
    <div class="modal fade" id="goToMessageModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Start Messaging</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>You may now start a conversation with this user. Would you like to proceed?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <a href="{{ route('user.main.message') }}" class="btn btn-primary">Go to Messages</a>
                </div>
            </div>
        </div>
    </div>



    @php

        $profile_for = \App\Models\ProfileFor::all();
        $marital_statuses = \App\Models\MaritalStatus::all();
        $degrees = \App\Models\Degree::all();
        $occupations = \App\Models\Occupation::all();
        $sectors = \App\Models\Sector::all();

    @endphp


    <!-- Fullscreen Popup -->
    <div class="filter-popup">

        <!-- Marital Status for Popup -->
        <div id="maritalPopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Marital Status</h3>
                <label>Choose Option</label><br>
                <select id="popupMarital">
                    @if ($marital_statuses)
                        @foreach ($marital_statuses as $status)
                            <option value="{{ $status->name }}">{{ $status->name }}</option>
                        @endforeach
                    @endif
                </select><br><br>
                <button class="send" onclick="submitSelection('Marital')">Submit</button>
                <button class="remove-card" onclick="closePopup('Marital')" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- Profile for Popup -->
        <div id="profilePopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Profile Created By</h3>

                <label>Choose Option</label><br>
                <select id="popupProfile">
                    @if ($profile_for)
                        @foreach ($profile_for as $key => $value)
                            <option value="{{ $value->name }}">{{ $value->name }}</option>
                        @endforeach
                    @endif
                </select><br><br>

                <button class="send" onclick="submitSelection('Profile')">Submit</button>
                <button class="remove-card" onclick="closePopup('Profile')" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- Age Popup -->
        <div id="agePopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Age Range</h3>
                <div class="select-range">
                    <div>
                        <div class="row mb-3">
                            <label>Min Age: </label><br>
                            <select id="popupMinAge" name="min_age">
                                <option value="">Select</option>
                                <?php for ($i = 20; $i <= 55; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="row">
                            <label>Max Age: </label><br>
                            <select id="popupMaxAge" name="max_age">
                                <option value="">Select</option>
                                <?php for ($i = 20; $i <= 55; $i++): ?>
                                <option value="<?= $i ?>"><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                </div>

                <button class="send" onclick="submitAgeSelection()">Submit</button>
                <button class="remove-card" onclick="closeAgePopup()" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- Height Popup -->
        <div id="heightPopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Height Range</h3>
                <div class="select-range">
                    <div>
                        <div class="row mb-3">
                            <label for="popupMinHeight">Min Height (in feet):</label>
                            <input type="number" step="0.01" min="1" max="10" id="popupMinHeight"
                                placeholder="e.g. 4.5" />
                        </div>
                        <div class="row">
                            <label for="popupMaxHeight">Max Height (in feet):</label>
                            <input type="number" step="0.01" min="1" max="10" id="popupMaxHeight"
                                placeholder="e.g. 6.0" />
                        </div>
                    </div>
                </div>
                <button class="send" onclick="submitHeightSelection()">Submit</button>
                <button class="remove-card" onclick="closeHeightPopup()" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- Degree Popup -->
        <div id="degreePopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Degree</h3>
                <label>Choose Option</label><br>
                <select id="popupDegree">
                    @if ($degrees)
                        @foreach ($degrees as $value)
                            <option value="{{ $value->degree_name }}">{{ $value->degree_name }}</option>
                        @endforeach
                    @endif
                </select><br><br>
                <button class="send" onclick="submitSelection('Degree')">Submit</button>
                <button class="remove-card" onclick="closePopup('Degree')" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- Occupation Popup -->
        <div id="occupationPopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Occupation</h3>
                <label>Choose Option</label><br>
                <select id="popupOccupation">
                    @if ($degrees)
                        @foreach ($occupations as $value)
                            <option value="{{ $value->occupation }}">{{ $value->occupation }}</option>
                        @endforeach
                    @endif
                </select><br><br>
                <button class="send" onclick="submitSelection('Occupation')">Submit</button>
                <button class="remove-card" onclick="closePopup('Occupation')" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- sector Popup -->
        <div id="sectorPopup" class="age-fullscreen-popup">
            <div class="popup-content">
                <h3>Select Sector</h3>
                <label>Choose Option</label><br>
                <div id="popupSectorCheckboxes">
                    @if ($degrees)
                        <label>
                            <input type="checkbox" id="selectAllSectors"> All
                        </label><br>

                        @foreach ($sectors as $value)
                            <label>
                                <input type="checkbox" class="sectorCheckbox" name="sectors[]"
                                    value="{{ $value->name }}">
                                {{ $value->name }}
                            </label><br>
                        @endforeach
                    @endif
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const selectAll = document.getElementById('selectAllSectors');
                        const checkboxes = document.querySelectorAll('.sectorCheckbox');

                        selectAll.addEventListener('change', function() {
                            checkboxes.forEach(cb => cb.checked = this.checked);
                        });

                        checkboxes.forEach(cb => {
                            cb.addEventListener('change', function() {
                                if (!this.checked) {
                                    selectAll.checked = false;
                                } else {
                                    // If all checkboxes are checked, check the "All" checkbox
                                    if (document.querySelectorAll('.sectorCheckbox:checked').length ===
                                        checkboxes.length) {
                                        selectAll.checked = true;
                                    }
                                }
                            });
                        });
                    });
                </script>
                <br><br>
                <button class="send" onclick="submitSelection('Sector')">Submit</button>
                <button class="remove-card" onclick="closePopup('Sector')" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>





        <!-- Denomination Popup -->
        <div id="denominationPopup" class="fullscreen-popup">
            <div class="popup-content">
                <h3>Select Denomination</h3>
                <select id="popupDenomination" onchange="updateDisplayLive('Denomination')">
                    <option value="">Select</option>
                    <option value="Catholic">Catholic</option>
                    <option value="Orthodox">Orthodox</option>
                    <option value="Protestant">Protestant</option>
                    <option value="CSI">CSI</option>
                    <option value="Pentecostal">Pentecostal</option>
                </select>
                <button class="send" onclick="submitSelection('Denomination')">Submit</button>
                <button class="remove-card" onclick="closePopup('Denomination')"
                    style="margin-left: 10px;">Cancel</button>
            </div>
        </div>

        <!-- Division Popup -->
        <div id="divisionPopup" class="fullscreen-popup">
            <div class="popup-content">
                <h3>Select Division</h3>
                <select id="popupDivision">
                    <option value="">Select</option>
                    <option value="Roman Catholic">Roman Catholic</option>
                    <option value="Syro Malabar">Syro Malabar</option>
                    <option value="Marthoma">Marthoma</option>
                    <option value="Jacobite">Jacobite</option>
                    <option value="Malankara Catholic">Malankara Catholic</option>
                </select><br><br>
                <button class="send" onclick="submitSelection('Division')">Submit</button>
                <button class="remove-card" onclick="closePopup('Division')" style="margin-left: 10px;">Cancel</button>
            </div>
        </div>



    </div>

    <!-- Ignore Modal -->
    <div class="modal fade ignore_member_modal" id="modal-zoom">
        <div class="modal-dialog modal-dialog-centered modal-dialog-zoom">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title h6">Ignore Member!</h5>
                    <button type="button" class="remove-card" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure that you want to ignore this member?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary send" id="ignore_button">Ignore</button>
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
                    <button type="button" class="remove-card" data-dismiss="modal"></button>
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

    @include('frontend.modals.confirm_modal')
    @include('frontend.modals.package_update_alert_modal')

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


    <script>
        function openHeightPopup() {
            const min = document.getElementById('minHeightDisplay').textContent;
            const max = document.getElementById('maxHeightDisplay').textContent;

            document.getElementById('popupMinHeight').value = min !== '--' ? min : '';
            document.getElementById('popupMaxHeight').value = max !== '--' ? max : '';

            document.getElementById('heightPopup').style.display = 'flex';
        }

        function closeHeightPopup() {
            document.getElementById('heightPopup').style.display = 'none';
        }

        function submitHeightSelection() {
            const min = document.getElementById('popupMinHeight').value;
            const max = document.getElementById('popupMaxHeight').value;

            if (min && max && parseInt(min) <= parseInt(max)) {
                document.getElementById('minHeightDisplay').textContent = min;
                document.getElementById('maxHeightDisplay').textContent = max;
                closeHeightPopup();
            } else {
                alert("Please select valid Min and Max Height values.");
            }
        }

        // Set default values on load
        document.addEventListener("DOMContentLoaded", () => {
            document.getElementById('popupMinHeight').value = "150";
            document.getElementById('popupMaxHeight').value = "180";
        });

        // Set default values when page loads
        document.addEventListener("DOMContentLoaded", () => {
            // Optionally ensure popup select reflects display on page load
            document.getElementById('popupMinAge').value = "21";
            document.getElementById('popupMaxAge').value = "28";
        });

        function openAgePopup() {
            // Load current display values into popup
            const minDisplay = document.getElementById('minAgeDisplay').textContent;
            const maxDisplay = document.getElementById('maxAgeDisplay').textContent;

            document.getElementById('popupMinAge').value = minDisplay !== '--' ? minDisplay : '';
            document.getElementById('popupMaxAge').value = maxDisplay !== '--' ? maxDisplay : '';

            document.getElementById('agePopup').style.display = 'flex';
        }

        function closeAgePopup() {
            document.getElementById('agePopup').style.display = 'none';
        }

        function submitAgeSelection() {
            const min = document.getElementById('popupMinAge').value;
            const max = document.getElementById('popupMaxAge').value;

            if (min && max && parseInt(min) <= parseInt(max)) {
                document.getElementById('minAgeDisplay').textContent = min;
                document.getElementById('maxAgeDisplay').textContent = max;
                closeAgePopup();
            } else {
                alert("Please select valid Min and Max Age values.");
            }
        }


        function showAgeSelect(type) {
            // Hide any open popups first
            document.querySelectorAll('.age-select-popup').forEach(popup => popup.style.display = 'none');

            // Show the relevant popup
            const popup = document.getElementById(type + 'AgePopup');
            popup.style.display = 'block';
        }

        function setAge(type, value) {
            document.getElementById(type + 'Age').value = value;
            document.getElementById(type + 'AgePopup').style.display = 'none';
        }
    </script>






    <script>
        function openMainTab(event, tabId) {
            const container = event.target.closest('.maintab');
            const tabs = container.querySelectorAll('.tab');
            const contents = container.querySelectorAll('.tab-content');

            tabs.forEach(tab => tab.classList.remove('active'));
            contents.forEach(content => content.classList.remove('active'));

            event.target.classList.add('active');
            container.querySelector('#' + tabId).classList.add('active');
        }

        function updateDisplayLive(type) {
            const select = document.getElementById(`popup${type}`);
            const display = document.getElementById(`${type.toLowerCase()}Display`);
            if (select && display) {
                display.textContent = select.value || '--';
            }
        }

        document.addEventListener("DOMContentLoaded", () => {
            setSelectValue("popupDenomination", "-");
            setSelectValue("popupDivision", "-");
            setSelectValue("popupMarital", "-");
            setSelectValue("popupDegree", "-");
            setSelectValue("popupOccupation", "-");
            setSelectValue("popupSector", "-");
        });

        function openPopup(type) {
            const displayId = `${type.toLowerCase()}Display`;
            const popupId = `${type.toLowerCase()}Popup`;

            if (type === 'Sector') {
                // Deselect all checkboxes
                document.querySelectorAll('.sectorCheckbox').forEach(cb => cb.checked = false);
                document.getElementById('selectAllSectors').checked = false;

                // Re-check based on current display value
                const currentValues = document.getElementById(displayId).textContent.split(',').map(s => s.trim());
                document.querySelectorAll('.sectorCheckbox').forEach(cb => {
                    if (currentValues.includes(cb.value)) cb.checked = true;
                });

                // Auto-check "All" if all individual are checked
                const total = document.querySelectorAll('.sectorCheckbox').length;
                const checked = document.querySelectorAll('.sectorCheckbox:checked').length;
                document.getElementById('selectAllSectors').checked = (total === checked);
            } else {
                const value = document.getElementById(displayId).textContent;
                const select = document.getElementById(`popup${type}`);
                if (select) {
                    select.value = value !== '--' ? value : '';
                }
            }

            document.getElementById(popupId).style.display = 'flex';
        }


        function closePopup(type) {
            // alert(type);
            document.getElementById(`${type.toLowerCase()}Popup`).style.display = 'none';
        }


        function submitSelection(type) {
            if (type === 'Sector') {
                const checkboxes = document.querySelectorAll('.sectorCheckbox:checked');
                const selectedValues = Array.from(checkboxes).map(cb => cb.value);

                if (selectedValues.length > 0) {
                    document.getElementById('sectorDisplay').textContent = selectedValues.join(', ');
                    closePopup(type);
                } else {
                    alert('Please select at least one Sector');
                }
            } else {
                const value = document.getElementById(`popup${type}`).value;
                if (value) {
                    document.getElementById(`${type.toLowerCase()}Display`).textContent = value;
                    closePopup(type);
                } else {
                    alert(`Please select a valid ${type}`);
                }
            }
        }


        function setSelectValue(id, value) {
            const el = document.getElementById(id);
            if (el) el.value = value;
        }
    </script>




    <script>
        const acc = document.querySelectorAll(".accordion");

        acc.forEach(button => {
            button.addEventListener("click", function() {
                this.classList.toggle("active");
                const panel = this.nextElementSibling;
                panel.style.display = panel.style.display === "block" ? "none" : "block";
            });
        });


        function openTab(evt, tabId) {
            const tabContents = document.querySelectorAll('.tab-content');
            const tabButtons = document.querySelectorAll('.tab-button');

            // Hide all tab contents
            tabContents.forEach(tab => tab.classList.remove('active'));

            // Remove active class from all buttons
            tabButtons.forEach(btn => btn.classList.remove('active'));

            // Show selected tab and activate the button
            document.getElementById(tabId).classList.add('active');
            evt.currentTarget.classList.add('active');
        }
    </script>


    <script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>></script>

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
        document.addEventListener('DOMContentLoaded', function() {
            let selectedPhone = '';
            let selectedMemberId = '';

            document.querySelectorAll('.btn-call-now[data-toggle="modal"]').forEach(button => {
                button.addEventListener('click', function() {
                    selectedPhone = this.getAttribute('data-phone');
                    selectedMemberId = this.getAttribute('data-member-id');
                });
            });

            document.getElementById('confirmCallBtn').addEventListener('click', function() {
                fetch("{{ route('store.contact.profile') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            member_id: selectedMemberId
                        })
                    }).then(response => response.json())
                    .then(data => {
                        // Optional: handle response
                        window.location.href = `tel:${selectedPhone}`;
                    });
            });
        });
    </script>




    <script>
        function handleSendMessage(modalType, memberId) {
            switch (modalType) {
                case 'express_first':
                    $('#expressFirstModal').modal('show');
                    break;
                case 'waiting_response':
                    $('#waitingResponseModal').modal('show');
                    break;
                case 'response_needed':
                    $('#responseNeededModal').modal('show');
                    break;
                case 'go_to_message':
                    $('#goToMessageModal').modal('show');
                    break;
            }
        }
    </script>


    <script>
        // interest
        /*function express_interest(id)
        {
            $('.confirm_modal').modal('show');
            $("#confirm_modal_title").html("Confirm Express Interest");
            $("#confirm_modal_content").html("<p class='fs-14'>Are you sure confirm to interest this member?</p>");
            $("#confirm_button").attr("onclick","do_express_interest("+id+")");
        }*/

        function express_interest(id, package_validity, remaining_interest) {
            let today = new Date();
            let validityDate = new Date(package_validity);

            if (validityDate < today || remaining_interest <= 0) {
                $('.package_update_alert_modal').modal('show');
            } else {
                $('.confirm_modal').modal('show');
                $("#confirm_modal_title").html("Confirm Express Interest");
                $("#confirm_modal_content").html(
                    "<p class='fs-14'>Are you sure you want to express interest in this member?</p><p><b>Remaining Express Interest : </b>" +
                    remaining_interest +
                    "</p><small class='text-danger fs-12' >** Express the interest will cost 1 from your remaining express interest **</small>"
                );
                $("#confirm_button").html("Confirm").attr("onclick", "do_express_interest(" + id + ")");
                $('#expressFirstModal').modal('hide');
            }
        }


        function do_express_interest(id) {
            $('.confirm_modal').modal('hide');
            $("#interest_a_id_" + id).removeAttr("onclick");
            $("#interest_id_" + id).html("Processing...");
            $.post('{{ route('express-interest.store') }}', {
                    _token: '{{ csrf_token() }}',
                    id: id
                },
                function(data) {
                    if (data == 1) {
                        $("#interest_id_" + id).html("Interest Expressed");
                        $("#interest_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
                        toastr.success('Interest Expressed Sucessfully.', 'Success');
                        setTimeout(function() {
                            location.reload();
                        }, 3000);
                    } else {
                        $("#interest_id_" + id).html("Interest");
                        toastr.error('Something went wrong', 'Error');
                    }
                }
            );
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
                        $("#shortlist_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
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
                        $("#shortlist_id_" + id).attr("class", "d-block fs-10 opacity-60 text-dark");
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







    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.like-icon').forEach(function(icon) {
                icon.addEventListener('click', function() {
                    const userId = this.dataset.userId;
                    const iconElement = this;

                    fetch("{{ route('profile.like') }}", {
                            method: "POST",
                            headers: {
                                "X-CSRF-TOKEN": document.querySelector(
                                    'meta[name="csrf-token"]').getAttribute('content'),
                                "Content-Type": "application/json",
                            },
                            body: JSON.stringify({
                                user_id: userId
                            }),
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'liked') {
                                iconElement.classList.remove('text-secondary');
                                iconElement.classList.add('text-danger');
                                toastr.success('Profile liked successfully!', 'Success');
                            } else {
                                iconElement.classList.remove('text-danger');
                                iconElement.classList.add('text-secondary');
                                toastr.success('Profile unliked!', 'Success');
                            }
                        });
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
    const showCheckbox = document.getElementById('show');
    const showWithPhotoCheckbox = document.getElementById('showWithPhoto'); // For filtering profiles with photos

    // Inject the viewed user IDs from the backend
    const viewedUserIds = @json($viewedUserIds); // Pass PHP array to JavaScript
    const profilesWithPhotos = []; // To store profiles with photos

    // Add event listeners for both checkboxes
    showCheckbox.addEventListener('change', function() {
        const showNotViewed = this.checked;
        const showWithPhoto = showWithPhotoCheckbox.checked; // Get the state of the "Show profiles with photos only" checkbox
        filterProfiles(showNotViewed, showWithPhoto, viewedUserIds);
    });

    showWithPhotoCheckbox.addEventListener('change', function() {
        const showNotViewed = showCheckbox.checked;
        const showWithPhoto = this.checked; // Get the state of the "Show profiles with photos only" checkbox
        filterProfiles(showNotViewed, showWithPhoto, viewedUserIds);
    });
});

function filterProfiles(showNotViewed, showWithPhoto, viewedUserIds) {
    console.log("Filter triggered. Show not viewed only:", showNotViewed);
    console.log("Show profiles with photos only:", showWithPhoto);
    console.log("Viewed user IDs:", viewedUserIds);

    const profiles = document.querySelectorAll('[id^="block_id_"]'); // Get all profile elements

    profiles.forEach(profile => {
        const profileId = profile.id.replace('block_id_', ''); // Extract profileId from the 'id' attribute
        const viewExists = viewedUserIds.includes(profileId); // Check if profile is in the viewed list

        const imgElement = profile.querySelector('img'); // Find the <img> element inside the profile
        const hasPhoto = imgElement && !isDefaultImage(imgElement.src); // Check if img exists and it's not a default image

        // Filtering logic
        if (showNotViewed && viewExists) {
            // If 'Show profiles I have not viewed' is checked and the profile has been viewed, hide it
            console.log("Hiding viewed profile:", profileId);
            profile.style.display = 'none';
        } else if (showWithPhoto && !hasPhoto) {
            // If 'Show profiles with photos only' is checked and the profile has no photo, hide it
            console.log("Hiding profile without photo:", profileId);
            profile.style.display = 'none';
        } else {
            // Show all profiles that match the conditions
            profile.style.display = 'block';
        }
    });
}

// Helper function to check if the image is the default image
function isDefaultImage(imageSrc) {
    return imageSrc.includes('default_images/female.png') || imageSrc.includes('default_images/male.png');
}

    </script>

@endsection
