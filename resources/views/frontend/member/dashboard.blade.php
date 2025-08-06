@extends('frontend.app.layout')
@section('content')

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
</style>


<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    <div class="container cont">
        <div class="row">


             @php $member = \App\Models\User::find(Auth::user()->id); @endphp

            <div class="col-lg-3 sidebarss-stic">
               @include('frontend.inc.sidebar')

            </div>

            @php
                $base_url = config('app.url');
                $member = \App\Models\User::find(Auth::user()->id);
                $default_photo = ($member->member && $member->member->gender == '1')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

                $profile_photo = auth()->user() && auth()->user()->photo
                                ? $base_url . '/profile_images/' . auth()->user()->photo
                                : $default_photo;
            @endphp


            <div class="col-lg-6">

                <div class="main-profile d-none">
                    <div class="main-img-set">
                        <img src="{{ $profile_photo }}">
                        <div class="main-names">
                            <h3>{{ auth()->user()->name }}</h3>
                            <h5>ID : {{ auth()->user()->user_unique_id }}</h5>
                        </div>
                        <div class="main-images-upload">
                            <a href="{{ route('user.photo_an_horoscope') }}"><i class="fa fa-images"></i>Add Photos</a>
                        </div>
                    </div>
                </div>
                <div class="main-content-seg">

                    <div class="verify-se">
                        <svg class="iconedss" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 60">
                            <circle class="circleed" cx="30" cy="30" r="30" fill="none" />
                            <path class="checksss" fill="none" d="m12.5 28l10.0 13 24-22.2" />
                        </svg>

                        <p><span><a href="{{ route('user.verify_my_profile') }}" style="color:#29abe2;">Verify your profile </a></span> using Govt ID proofs and get a badge to look genuine.</p>
                    </div>


                    <!-- --basic detail start-- -->
                    @include('frontend.member.profile.basic_info')
                    <!-- --basic detail end-- -->

                    @include('frontend.member.profile.education')

                    @include('frontend.member.profile.career')

                    @include('frontend.member.profile.family_location')

                    @include('frontend.member.profile.work_location')

                    @include('frontend.member.profile.physical_attribute')

                    @include('frontend.member.profile.spiritual_background')

                    @include('frontend.member.profile.astrology')

                    @include('frontend.member.profile.life_style')

                    @include('frontend.member.profile.family')

                </div>
            </div>
            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar2')
            </div>
        </div>
</section>

<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity:1 !important;
    }
</style>



@endsection
