@extends('frontend.app.layout')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">


@php
    $profileCompletion = app('App\Http\Controllers\frontend\MemberController')->calculateProfileCompletion(Auth::id());
@endphp

<style>
    .login-page {
        padding: 60px 0px;
        background:#efefef;
    }

    .login-page .login-detail {
        box-shadow: 0px 5px 16px 0px #080F340F;
        border-radius: 15px;
        background:white;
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
    .remain-box{
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 15px;
    }
    .remain-box .icon img{
        width: 50px;
        margin-bottom: 15px;
    }
    .remain-box .box-title{
        font-weight: 600;
        font-size: 40px;
    font-family: "DM Sans", sans-serif !important;
    margin-bottom: 10px;
    line-height: 30px;
    color: #29abe2;
    }
    .remain-box .box-text{
    text-transform: capitalize;
    font-size: 14px;
    margin-bottom: 10px;
    font-family: "DM Sans", sans-serif !important;
}
</style>

<style type="text/css">
    .main-menu .navigation > li > a{
        text-transform: unset !important;
        color: #000;
    }
    .main-header .outer-container{
        position: unset;
    }
    .main-header.home-1 .menu-area .mobile-nav-toggler .icon-bar{
        background: #000;
    }
    @media only screen and (min-width: 1200px) and (max-width: 1300px) {
    .main-menu .navigation > li {
        margin: 0px 10px;
    }
    .header-dashboard{
        padding: 35px 0px 0px 18px;
    }
        .sticky-header .main-menu .navigation > li > a {
        padding: 30px 9px !important;
    }
    .header-dashboard .header-account .box-avatar{
        margin-right: 10px;
    }
}
    @media only screen and (min-width: 1301px) and (max-width: 1400px) {

 .main-menu .navigation > li {
        margin: 0px 16px;
    }
        .sticky-header .main-menu .navigation > li > a {
        padding: 30px 16px !important;
    }
    .header-dashboard{
        padding: 35px 0px 0px 18px;
    }
}

    .profile img
    {
        height: 203px;
        width: 100%;
    }
</style>


<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
        <div class="container">
            <div class="row">
                @php $member = \App\Models\User::find(Auth::user()->id); @endphp

                <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar')

                </div>

                <div class="col-lg-9 matching-profile">

                    @php

                        $user_id = auth()->user()->id;

                        $user = App\Models\User::where('id', $user_id)
                                ->where('deleted', 0)
                                ->first();

                        $member = $user->member;

                        $daily_matches_member_list = App\Models\User::with(['member:id,user_id,birthday,gender'])
                            ->where('deleted', 0)
                            ->whereHas('member', function ($query) use ($member) {
                                $query->where('gender', '!=', $member->gender);
                            })
                            ->inRandomOrder() // This will randomize the order in SQL itself
                            ->limit(10)        // Limit to 10 results
                            ->get();
                        $daily_matches_count       = $daily_matches_member_list->count();

                        $verified_member_list = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                    ->where('deleted', 0)
                                                    ->where('id_proof_status', 1)
                                                    ->orderBy('created_at', 'desc')
                                                    ->get();
                        $verified_count       = $verified_member_list->count();



                        $all_matches_member_list = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                    ->where('deleted', 0)
                                                    ->whereHas('member', function ($query) use ($member) {
                                                        $query->where('gender', '!=', $member->gender);
                                                    })
                                                    ->orderBy('created_at', 'desc')
                                                    ->get();
                        $all_matches_count       = $all_matches_member_list->count();


                        $recently_joined_members = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                    ->where('deleted', 0)
                                                    ->where('created_at', '>=', Illuminate\Support\Carbon::now()->subDays(30))
                                                    ->orderBy('created_at', 'desc')
                                                    ->get();

                        $recently_joined_count = $recently_joined_members->count();


                        $premium_members = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                    ->where('deleted', 0)
                                                    ->whereHas('member', function ($query) use ($member) {
                                                        $query->where('gender', '!=', $member->gender)
                                                        ->where('current_package_id', '!=', '1');
                                                    })
                                                    ->orderBy('created_at', 'desc')
                                                    ->get();

                        $premium_count   = $premium_members->count();


                        $near_by_members = App\Models\User::with(['member:id,user_id,birthday,gender', 'address' => function ($q) {
                                                    $q->where('type', 'permanent');
                                                }])
                                                ->where('deleted', 0)
                                                ->whereHas('member', function ($query) use ($member) {
                                                    $query->where('gender', '!=', $member->gender);
                                                })
                                                ->whereHas('address', function ($q) use ($member) {
                                                    $q->where('type', 'permanent')
                                                      ->where('city_id', optional($member->user->address)->city_id);
                                                })
                                                ->orderBy('created_at', 'desc')
                                                ->get();

                        $near_by_count = $near_by_members->count();


                        $verified_members = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                    ->where('deleted', 0)
                                                    ->where('id_proof_status', 1)
                                                    ->whereHas('member', function ($query) use ($member) {
                                                        $query->where('gender', '!=', $member->gender);
                                                    })
                                                    ->orderBy('created_at', 'desc')
                                                    ->get();


                        $same_hobbies_members = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                ->where('deleted', 0)
                                                ->whereHas('member', function ($query) use ($member) {
                                                    $query->where('gender', '!=', $member->gender);
                                                })
                                                ->whereHas('life_style', function ($q) use ($member) {
                                                    $lifeStyle = optional($member->user->life_style);

                                                    if ($lifeStyle) {
                                                        $q->where('diet', $lifeStyle->diet)
                                                          ->where('drink', $lifeStyle->drink)
                                                          ->where('smoke', $lifeStyle->smoke);
                                                    }
                                                })
                                                ->orderBy('created_at', 'desc')
                                                ->get();


                        $activities_done_me_profiles = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                        ->where('deleted', 0)
                                                        ->whereHas('member', function ($query) use ($member) {
                                                            $query->where('gender', '!=', $member->gender);
                                                        })
                                                        ->whereHas('viewed_by_profiles', function ($q) use ($member) {
                                                            $q->where('viewed_by', $member->user_id);
                                                        })
                                                        ->orderBy('created_at', 'desc')
                                                        ->get();

                        $activities_done_others_profiles = App\Models\User::with(['member:id,user_id,birthday,gender'])
                                                        ->where('deleted', 0)
                                                        ->whereHas('member', function ($query) use ($member) {
                                                            $query->where('gender', '!=', $member->gender);
                                                        })
                                                        ->whereHas('view_profiles', function ($q) use ($member) {
                                                            $q->where('user_id', $member->user_id);
                                                        })
                                                        ->orderBy('created_at', 'desc')
                                                        ->get();


                    @endphp


                @if ($settings->display_daily_matches)
                    <div class="bb-brand">
                        <h4 class="text-brand"><b>Daily Matches <span>({{ $daily_matches_count }})</span></b></h4>
                        <p class="content">Members who match your partner preferences</p>
                        <!-- Swiper -->
                        <div class="swiper mySwiper mt-3">
                            <div class="swiper-wrapper">

                                @if($daily_matches_member_list->isNotEmpty())
                                        @foreach($daily_matches_member_list as $user)
                                            @php
                                                $photo = $user->photo
                                                    ? url('profile_images/' . $user->photo)
                                                    : ($user->member && $user->member->gender == '2'
                                                        ? url('default_images/female.png')
                                                        : url('default_images/male.png'));

                                                $age = $user->member && $user->member->birthday
                                                    ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                    : 'N/A';
                                            @endphp


                                            @php
                                                $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                            ->where('liked_by', auth()->id())->exists();
                                            @endphp


                                            <div class="swiper-slide">
                                                <div class="profile text-start">
                                                    <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                    <div class="pl-2 py-0">
                                                        <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                        <p>{{ $age }} Yrs</p>
                                                    </div>
                                                    <div class="save-btn">
                                                        <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                @else
                                    <p>No daily matches found.</p>
                                @endif


                            </div>
                            <!-- Optional navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="my-4 text-center">
                            <a href="{{ route('dashboard.matches','dm_matches') }}" class="theme-btn-three w-max">See All</a>
                        </div>
                    </div>
                @endif
                    <div class="bb-brand mt-4">
                        <h4 class="text-brand"><b>All Matches <span>({{ $all_matches_count }})</span></b></h4>
                        <p class="content">Members who match your partner preferences</p>
                        <!-- Swiper -->
                        <div class="swiper mySwiper mt-3">
                            <div class="swiper-wrapper">

                                @if($all_matches_member_list->isNotEmpty())
                                        @foreach($all_matches_member_list as $user)
                                            @php
                                                $photo = $user->photo
                                                    ? url('profile_images/' . $user->photo)
                                                    : ($user->member && $user->member->gender == '2'
                                                        ? url('default_images/female.png')
                                                        : url('default_images/male.png'));

                                                $age = $user->member && $user->member->birthday
                                                    ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                    : 'N/A';
                                            @endphp

                                            @php
                                                $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                            ->where('liked_by', auth()->id())->exists();
                                            @endphp


                                            <div class="swiper-slide">
                                                <div class="profile text-start">
                                                    <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                    <div class="pl-2 py-0">
                                                        <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                        <p>{{ $age }} Yrs</p>
                                                    </div>
                                                    <div class="save-btn">
                                                        <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                @else
                                    <p>No all matches found.</p>
                                @endif

                            </div>
                            <!-- Optional navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="my-4 text-center">
                            <a href="{{ route('dashboard.matches','all_matches') }}" class="theme-btn-three w-max">See All</a>
                        </div>
                    </div>

                    <div class="bb-brand mt-4">
                        <h4 class="text-brand"><b>Verified Profile <span>({{ $verified_count }})</span></b></h4>
                        <!-- Swiper -->
                        <div class="swiper mySwiper mt-3">
                            <div class="swiper-wrapper">

                                @if($verified_member_list->isNotEmpty())
                                        @foreach($verified_member_list as $user)
                                            @php
                                                $photo = $user->photo
                                                    ? url('profile_images/' . $user->photo)
                                                    : ($user->member && $user->member->gender == '2'
                                                        ? url('default_images/female.png')
                                                        : url('default_images/male.png'));

                                                $age = $user->member && $user->member->birthday
                                                    ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                    : 'N/A';
                                            @endphp

                                            @php
                                                $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                            ->where('liked_by', auth()->id())->exists();
                                            @endphp


                                            <div class="swiper-slide">
                                                <div class="profile text-start">
                                                    <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                    <div class="pl-2 py-0">
                                                        <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                        <p>{{ $age }} Yrs</p>
                                                    </div>
                                                    <div class="save-btn">
                                                        <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                @else
                                    <p>No all matches found.</p>
                                @endif

                            </div>
                            <!-- Optional navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        {{-- <div class="my-4 text-center">
                            <a href="{{ route('dashboard.matches','rj_matches') }}" class="theme-btn-three w-max">See All</a>
                        </div> --}}
                    </div>

                    <div class="bb-brand mt-4">
                        <h4 class="text-brand"><b>Recently Joined <span>({{ $recently_joined_count }})</span></b></h4>
                        <p class="content">Members who match your preferences and have joined in the last 30 days</p>
                        <!-- Swiper -->
                        <div class="swiper mySwiper mt-3">
                            <div class="swiper-wrapper">

                                @if($recently_joined_members->isNotEmpty())
                                        @foreach($recently_joined_members as $user)
                                            @php
                                                $photo = $user->photo
                                                    ? url('profile_images/' . $user->photo)
                                                    : ($user->member && $user->member->gender == '2'
                                                        ? url('default_images/female.png')
                                                        : url('default_images/male.png'));

                                                $age = $user->member && $user->member->birthday
                                                    ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                    : 'N/A';
                                            @endphp

                                            @php
                                                $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                            ->where('liked_by', auth()->id())->exists();
                                            @endphp


                                            <div class="swiper-slide">
                                                <div class="profile text-start">
                                                    <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                    <div class="pl-2 py-0">
                                                        <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                        <p>{{ $age }} Yrs</p>
                                                    </div>
                                                    <div class="save-btn">
                                                        <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                @else
                                    <p>No all matches found.</p>
                                @endif

                            </div>
                            <!-- Optional navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="my-4 text-center">
                            <a href="{{ route('dashboard.matches','rj_matches') }}" class="theme-btn-three w-max">See All</a>
                        </div>
                    </div>

                    <div class="mt-4">
                        <h4 class="text-brand"><b>Discover Matches</b></h4>
                        <p class="content">Explore profiles matching your preferences</p>

                        <div class="my-4">
                            <div class="btn-group" id="filterButtons_1">
                                <a class="btn-four active" data-tab="education">Activities done by me</a>
                                <a class="btn-four" data-tab="profession">Activities done by others</a>
                            </div>
                            <!-- Tab Content -->
                            <div class="tab-content">
                                <div class="tab-pane active" id="education">
                                    <div class="swiper mySwiper mt-3">
                                        <div class="swiper-wrapper">

                                            @if($activities_done_me_profiles->isNotEmpty())
                                                @foreach($activities_done_me_profiles as $user)
                                                    @php
                                                        $photo = $user->photo
                                                            ? url('profile_images/' . $user->photo)
                                                            : ($user->member && $user->member->gender == '2'
                                                                ? url('default_images/female.png')
                                                                : url('default_images/male.png'));

                                                        $age = $user->member && $user->member->birthday
                                                            ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                            : 'N/A';
                                                    @endphp

                                                    @php
                                                        $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                                    ->where('liked_by', auth()->id())->exists();
                                                    @endphp


                                                    <div class="swiper-slide">
                                                        <div class="profile text-start">
                                                            <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                            <div class="pl-2 py-0">
                                                                <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                                <p>{{ $age }} Yrs</p>
                                                            </div>
                                                            <div class="save-btn">
                                                                <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                        @else
                                            <p>No all matches found.</p>
                                        @endif

                                        </div>
                                        <!-- Optional navigation buttons -->
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                    <div class="my-4 text-center">
                                        <a href="{{ route('dashboard.matches','adm_matches') }}" class="theme-btn-three w-max">See All</a>
                                    </div>
                                </div>
                                <div class="tab-pane" id="profession">
                                    <div class="swiper mySwiper mt-3">
                                        <div class="swiper-wrapper">

                                            @if($activities_done_others_profiles->isNotEmpty())
                                                @foreach($activities_done_others_profiles as $user)
                                                    @php
                                                        $photo = $user->photo
                                                            ? url('profile_images/' . $user->photo)
                                                            : ($user->member && $user->member->gender == '2'
                                                                ? url('default_images/female.png')
                                                                : url('default_images/male.png'));

                                                        $age = $user->member && $user->member->birthday
                                                            ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                            : 'N/A';
                                                    @endphp

                                                    @php
                                                        $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                                    ->where('liked_by', auth()->id())->exists();
                                                    @endphp


                                                    <div class="swiper-slide">
                                                        <div class="profile text-start">
                                                            <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                            <div class="pl-2 py-0">
                                                                <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                                <p>{{ $age }} Yrs</p>
                                                            </div>
                                                            <div class="save-btn">
                                                                <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                        @else
                                            <p>No all matches found.</p>
                                        @endif

                                        </div>
                                        <!-- Optional navigation buttons -->
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                    <div class="my-4 text-center">
                                        <a href="{{ route('dashboard.matches','ado_matches') }}" class="theme-btn-three w-max">See All</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bb-brand bb-background p-4">
                        <h4 class="text-white"><b>Premium Matches <span>({{ $premium_count }})</span></b></h4>
                        <p class="text-white">Discover your ideal matches</p>
                        <!-- Swiper -->
                        <div class="swiper mySwiper mt-3">
                            <div class="swiper-wrapper">

                                @if($premium_members->isNotEmpty())
                                        @foreach($premium_members as $user)
                                            @php
                                                $photo = $user->photo
                                                    ? url('profile_images/' . $user->photo)
                                                    : ($user->member && $user->member->gender == '2'
                                                        ? url('default_images/female.png')
                                                        : url('default_images/male.png'));

                                                $age = $user->member && $user->member->birthday
                                                    ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                    : 'N/A';
                                            @endphp

                                            @php
                                                $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                            ->where('liked_by', auth()->id())->exists();
                                            @endphp


                                            <div class="swiper-slide">
                                                <div class="profile text-start">
                                                    <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                    <div class="pl-2 py-0">
                                                        <h6 class="text-light"><b>{{ $user->name }}</b></h6>
                                                        <p class="text-light">{{ $age }} Yrs</p>
                                                    </div>
                                                    <div class="save-btn">
                                                        <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach

                                @else
                                    <p>No all matches found.</p>
                                @endif

                            </div>
                            <!-- Optional navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="my-4 text-center">
                            <a href="{{ route('dashboard.matches','prm_matches') }}" class="theme-btn-three w-max bg-white">See All</a>
                        </div>
                    </div>

                    <div class="bb-brand mt-4">
                        <h4 class="text-brand"><b>Nearby Matches <span>({{ $near_by_count }})</span></b></h4>
                        <p class="content">Connect with local matches near you. Quality connections, just around the corner.</p>
                        <!-- Swiper -->
                        <div class="swiper mySwiper mt-3">
                            <div class="swiper-wrapper">

                                @if($near_by_members->isNotEmpty())
                                        @foreach($near_by_members as $user)
                                            @php
                                                $photo = $user->photo
                                                    ? url('profile_images/' . $user->photo)
                                                    : ($user->member && $user->member->gender == '2'
                                                        ? url('default_images/female.png')
                                                        : url('default_images/male.png'));

                                                $age = $user->member && $user->member->birthday
                                                    ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                    : 'N/A';
                                            @endphp

                                            @php
                                                $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                            ->where('liked_by', auth()->id())->exists();
                                            @endphp


                                            <div class="swiper-slide">
                                                <div class="profile text-start">
                                                    <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                    <div class="pl-2 py-0">
                                                        <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                        <p>{{ $age }} Yrs</p>
                                                    </div>
                                                    <div class="save-btn">
                                                        <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                @else
                                    <p>No daily matches found.</p>
                                @endif



                            </div>
                            <!-- Optional navigation buttons -->
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                        <div class="my-4 text-center">
                            <div class="my-4 text-center">
                                <a href="{{ route('dashboard.matches','near_matches') }}" class="theme-btn-three w-max">See All</a>
                            </div>
                        </div>
                    </div>

                    <div class="bb-brand mt-4">
                        <h4 class="text-brand"><b>plan your Wedding with </b></h4>
                        <p class="content">sakyatrimatrimony.com from sakyatrimatrimony.com group is India's largest wedding services
                            marketplace with 2 lakh+ trusted vendors!</p>
                        <div class="my-4">
                            <div class="btn-group" id="filterButtons_2">
                                <!--<a class="btn-four" data-tab="pet_lover">Pet Lover</a>-->
                                <a class="btn-four active" data-tab="verified_profiles">Verified Profiles</a>
                                <a class="btn-four" data-tab="similar_hobbies">Similar Hobbies</a>
                            </div>
                            <!-- Tab Content -->
                            <div class="tab-content">
                                <!--<div class="tab-pane active" id="pet_lover">
                                    <div class="swiper mySwiper mt-3">
                                        <div class="swiper-wrapper">

                                            @if($verified_members->isNotEmpty())
                                                @foreach($verified_members as $user)
                                                    @php
                                                        $photo = $user->photo
                                                            ? url('profile_images/' . $user->photo)
                                                            : ($user->member && $user->member->gender == '2'
                                                                ? url('default_images/female.png')
                                                                : url('default_images/male.png'));

                                                        $age = $user->member && $user->member->birthday
                                                            ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                            : 'N/A';
                                                    @endphp

                                                    <div class="swiper-slide">
                                                        <div class="profile text-start">
                                                            <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                            <div class="pl-2 py-0">
                                                                <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                                <p>{{ $age }} Yrs</p>
                                                            </div>
                                                            <div class="save-btn">
                                                                <i class="fa fa-heart" aria-hidden="true"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                        @else
                                            <p>No matches found.</p>
                                        @endif

                                        </div>

                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                </div>-->
                                <div class="tab-pane active" id="verified_profiles">
                                    <div class="swiper mySwiper mt-3">
                                        <div class="swiper-wrapper">

                                            @if($verified_members->isNotEmpty())
                                                @foreach($verified_members as $user)
                                                    @php
                                                        $photo = $user->photo
                                                            ? url('profile_images/' . $user->photo)
                                                            : ($user->member && $user->member->gender == '2'
                                                                ? url('default_images/female.png')
                                                                : url('default_images/male.png'));

                                                        $age = $user->member && $user->member->birthday
                                                            ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                            : 'N/A';
                                                    @endphp

                                                    @php
                                                        $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                                    ->where('liked_by', auth()->id())->exists();
                                                    @endphp


                                                    <div class="swiper-slide">
                                                        <div class="profile text-start">
                                                            <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                            <div class="pl-2 py-0">
                                                                <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                                <p>{{ $age }} Yrs</p>
                                                            </div>
                                                            <div class="save-btn">
                                                                <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                        @else
                                            <p>No matches found.</p>
                                        @endif


                                        </div>
                                        <!-- Optional navigation buttons -->
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="similar_hobbies">
                                    <div class="swiper mySwiper mt-3">
                                        <div class="swiper-wrapper">
                                            @if($same_hobbies_members->isNotEmpty())
                                                @foreach($same_hobbies_members as $user)
                                                    @php
                                                        $photo = $user->photo
                                                            ? url('profile_images/' . $user->photo)
                                                            : ($user->member && $user->member->gender == '2'
                                                                ? url('default_images/female.png')
                                                                : url('default_images/male.png'));

                                                        $age = $user->member && $user->member->birthday
                                                            ? \Carbon\Carbon::parse($user->member->birthday)->age
                                                            : 'N/A';
                                                    @endphp

                                                    @php
                                                        $liked = App\Models\LikedProfile::where('user_id', $user->id)
                                                                    ->where('liked_by', auth()->id())->exists();
                                                    @endphp


                                                    <div class="swiper-slide">
                                                        <div class="profile text-start">
                                                            <a href="{{ route('member_profile',$user->id) }}"><img class="mb-3" src="{{ $photo }}" alt="Profile Image" /></a>
                                                            <div class="pl-2 py-0">
                                                                <h6 class="text-dark"><b>{{ $user->name }}</b></h6>
                                                                <p>{{ $age }} Yrs</p>
                                                            </div>
                                                            <div class="save-btn">
                                                                <i class="fa fa-heart like-icon" data-user-id="{{ $user->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                        @else
                                            <p>No matches found.</p>
                                        @endif

                                        </div>
                                        <!-- Optional navigation buttons -->
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    @php
                        $profileCompletion = app('App\Http\Controllers\frontend\MemberController')->calculateProfileCompletion(Auth::id());
                    @endphp


                    <div class="mt-4">
                        <h4 class="text-brand"><b>Profile completeness score</b></h4>
                        <p>Your profile completeness score reflects how much of your information is filled in. A more
                            complete profile increases your visibility, builds trust with other members, and improves
                            your chances of making meaningful connections. Complete missing sections to unlock the full
                            potential of your profile.</p>

                        <div class="completeness-card mt-3">
                            <h4 class="card-title">Profile Completeness</h4>
                            <p class="card-subtitle">Your profile is {{ $profileCompletion }}% complete</p>

                            <div class="progress-container">
                                <div class="progress-bar" style="width: {{ $profileCompletion }}%;"></div>
                            </div>

                            {{-- New section added below --}}
                            <div class="text-center mt-4">
                                <h3>{{ $profileCompletion }} <span>%</span></h3>
                                <h5>{{ $profileCompletion < 100 ? 'Need to Complete' : 'Profile Completed' }}</h5>
                                <p>Enhance Your Chances Of Getting Feedback To Your Profile.</p>
                                @if($profileCompletion < 100)
                                    <div class="marg-btm-20 mt-2">
                                        <a href="{{ route('user.dashboard') }}" class="theme-btn-three">Complete Now</a>
                                    </div>
                                @endif
                            </div>

                            <!-- Optional old section (commented out)
                            <ul class="completion-tips">
                                <li><i class="fa fa-check-circle"></i> Basic Info Added</li>
                                <li><i class="fa fa-check-circle"></i> Education Details Completed</li>
                                <li><i class="fa fa-circle-notch"></i> Upload Profile Photo</li>
                                <li><i class="fa fa-circle-notch"></i> Add Professional Experience</li>
                            </ul>
                            -->

                        </div>
                    </div>



                </div>
            </div>
    </section>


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


<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>


<script>
        document.addEventListener("DOMContentLoaded", function () {
            const buttons = document.querySelectorAll(".btn-four");
            const panes = document.querySelectorAll(".tab-pane");

            buttons.forEach(button => {
                button.addEventListener("click", function () {
                    // Remove active class from buttons
                    buttons.forEach(btn => btn.classList.remove("active"));
                    this.classList.add("active");

                    // Hide all tab panes
                    panes.forEach(pane => pane.classList.remove("active"));

                    // Show selected tab pane
                    const tabId = this.getAttribute("data-tab");
                    document.getElementById(tabId).classList.add("active");
                });
            });
        });

        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 3,
            spaceBetween: 10,
            autoplay: true,
            loop: true, // <== not working?
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            breakpoints: {
                768: {
                    slidesPerView: 3
                },
                1024: {
                    slidesPerView: 5
                }
            }
        });

    </script>






<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.like-icon').forEach(function (icon) {
            icon.addEventListener('click', function () {
                const userId = this.dataset.userId;
                const iconElement = this;

                fetch("{{ route('profile.like') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({ user_id: userId }),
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


@endsection
