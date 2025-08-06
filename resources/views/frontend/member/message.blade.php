@extends('frontend.app.layout')
@section('content')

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
        height: 100%;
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

    <div class="container cont message-sec">
        <div class="maintab">
            <!-- Tab headers -->
            <div class="row">
                <div class="col-lg-4 ">
                    <ul class="nav main-top-tab nav-tabs parent-tab" id="messageTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="received-tab" data-toggle="tab" href="#received" role="tab" aria-controls="received" aria-selected="true">
                                Received
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="awaiting-tab" data-toggle="tab" href="#awaiting" role="tab" aria-controls="awaiting" aria-selected="false">
                                Awaiting Response
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="calls-tab" data-toggle="tab" href="#calls" role="tab" aria-controls="calls" aria-selected="false">
                                Calls
                            </a>
                        </li>
                    </ul>

                    <!-- Tab content -->
                    <div class="tab-content" id="messageTabsContent">
                        <div class="tab-pane fade show active received-msg" id="received" role="tabpanel" aria-labelledby="received-tab">
                            <!-- Tab navigation -->
                            <h4 class="title-of-list">Total Conversation <span>(144)</span></h4>
                            <ul class="nav nav-tabs" id="customTabNav" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active " id="tab-received-custom" data-toggle="tab" href="#tab-pane-received" role="tab" aria-controls="tab-pane-received" aria-selected="true">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Preetha K</p>
                                                <p>Yesterday</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile premium">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <div class="contact-info">
                                                <p>Dhanu Priscilla</p>
                                                <p>25 May 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Sangeetha</p>
                                                <p>15 Apr 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Niroshlin A</p>
                                                <p>05 jun 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Aarthi Infant Mary</p>
                                                <p>11 May 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade received-msg" id="awaiting" role="tabpanel" aria-labelledby="awaiting-tab">
                            <h4 class="title-of-list">Total Response <span>(144)</span></h4>
                            <ul class="nav nav-tabs" id="customTabNav" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active " id="tab-received-custom" data-toggle="tab" href="#tab-pane-received" role="tab" aria-controls="tab-pane-received" aria-selected="true">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Preetha K</p>
                                                <p>Yesterday</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile premium">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                <i class="fa fa-star"></i>
                                            </div>
                                            <div class="contact-info">
                                                <p>Dhanu Priscilla</p>
                                                <p>25 May 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Sangeetha</p>
                                                <p>15 Apr 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Niroshlin A</p>
                                                <p>05 jun 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                        <div class="profile">
                                            <div class="profile-icon">
                                                <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                            </div>
                                            <div class="contact-info">
                                                <p>Aarthi Infant Mary</p>
                                                <p>11 May 2025</p>
                                                <p>FM02987</p>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <div class="tab-pane fade" id="calls" role="tabpanel" aria-labelledby="calls-tab">
                            <!-- Nav tabs -->
                            <ul class="nav nav-tabs call-option" id="messageTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="tab-received" data-toggle="tab" href="#pane-received" role="tab" aria-controls="pane-received" aria-selected="true"> Contacted you </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="tab-awaiting" data-toggle="tab" href="#pane-awaiting" role="tab" aria-controls="pane-awaiting" aria-selected="false"> Contacted by you </a>
                                </li>
                            </ul>
                            <!-- Tab content -->
                            <div class="tab-content mt-3 received-msg" id="messageTabsContent">
                                <div class="tab-pane fade p-0 show active" id="pane-received" role="tabpanel" aria-labelledby="tab-received">
                                    <ul class="nav nav-tabs" id="customTabNav" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="tab-user-preetha" data-toggle="tab" href="#pane-user-preetha" role="tab" aria-controls="pane-user-preetha" aria-selected="true">
                                                <div class="profile d-flex">
                                                    <div class="profile-icon mr-2">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg" class="rounded-circle" width="40" height="40" alt="Preetha K">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p class="mb-0 font-weight-bold">Preetha K</p>
                                                        <small class="text-muted">Yesterday</small><br>
                                                        <small class="text-muted">Viewed your number</small>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile premium">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                        <i class="fa fa-star"></i>
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Dhanu Priscilla</p>
                                                        <p>25 May 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Sangeetha</p>
                                                        <p>15 Apr 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Niroshlin A</p>
                                                        <p>05 jun 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Aarthi Infant Mary</p>
                                                        <p>11 May 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <div class="tab-pane fade p-0" id="pane-awaiting" role="tabpanel" aria-labelledby="tab-awaiting">
                                    <ul class="nav nav-tabs" id="customTabNav" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active " id="tab-received-custom" data-toggle="tab" href="#tab-pane-received" role="tab" aria-controls="tab-pane-received" aria-selected="true">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Preetha K</p>
                                                        <p>Yesterday</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile premium">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                        <i class="fa fa-star"></i>
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Dhanu Priscilla</p>
                                                        <p>25 May 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Sangeetha</p>
                                                        <p>15 Apr 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Niroshlin A</p>
                                                        <p>05 jun 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="tab-awaiting-custom" data-toggle="tab" href="#tab-pane-awaiting" role="tab" aria-controls="tab-pane-awaiting" aria-selected="false">
                                                <div class="profile">
                                                    <div class="profile-icon">
                                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg">
                                                    </div>
                                                    <div class="contact-info">
                                                        <p>Aarthi Infant Mary</p>
                                                        <p>11 May 2025</p>
                                                        <p>Viewed your number</p>
                                                    </div>
                                                </div>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="tab-content mt-3" id="customTabContent">
                        <div
                            class="tab-pane     fade show active"
                            id="tab-pane-received"
                            role="tabpanel"
                            aria-labelledby="tab-received-custom">
                            <div>
                                <div class="chat-container">
                                    <!-- Chat Header -->
                                    <div class="chat-header d-flex align-items-center justify-content-between p-2 bg-primary text-white">
                                        <!-- Left: User Info -->
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg" class="rounded-circle mr-2" width="40" height="40" alt="User">
                                            <div>
                                                <h5 class="mb-0">Preetha K</h5>
                                                <small class="text-light">Last seen: 10:45 AM</small>
                                            </div>
                                        </div>

                                        <!-- Right: Hamburger Dropdown -->
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle p-0 border-0 text-white" type="button" id="chatMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="chatMenuButton">
                                                <a class="dropdown-item" href="#">View Profile</a>
                                                <a class="dropdown-item" href="#">Block User</a>
                                                <a class="dropdown-item" href="#">Delete Chat</a>
                                            </div>
                                        </div>
                                    </div>



                                    <!-- Chat Body -->
                                    <div class="chat-body" id="chatBody">
                                        <div class="chat-message received">
                                            Hello! 👋
                                            <div class="text-muted small mt-1">10:43 AM</div>
                                        </div>

                                        <div class="chat-message sent">
                                            Hi Alice, how are you?
                                            <div class="text-muted small mt-1">
                                                <i class="fas fa-check-double text-primary"></i> 10:44 AM
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Chat Input -->
                                    <div class="chat-input">
                                        <input type="text" id="chatInput" placeholder="Type a message...">
                                        <button class="btn btn-primary" onclick="sendMessage()">Send</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="tab-pane fade"
                            id="tab-pane-awaiting"
                            role="tabpanel"
                            aria-labelledby="tab-awaiting-custom">
                            <div>
                                <div class="chat-container">
                                    <!-- Chat Header -->
                                    <div class="chat-header d-flex align-items-center justify-content-between p-2 bg-primary text-white">
                                        <!-- Left: User Info -->
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg" class="rounded-circle mr-2" width="40" height="40" alt="User">
                                            <div>
                                                <h5 class="mb-0">Dhanu Priscilla</h5>
                                                <small class="text-light">Last seen: 10:45 AM</small>
                                            </div>
                                        </div>

                                        <!-- Right: Hamburger Dropdown -->
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle p-0 border-0 text-white" type="button" id="chatMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="chatMenuButton">
                                                <a class="dropdown-item" href="#">View Profile</a>
                                                <a class="dropdown-item" href="#">Block User</a>
                                                <a class="dropdown-item" href="#">Delete Chat</a>
                                            </div>
                                        </div>
                                    </div>


                                    <!-- Chat Body -->
                                    <div class="chat-body" id="chatBody">
                                        <div class="chat-message received">
                                            Hello! 👋
                                            <div class="text-muted small mt-1">10:43 AM</div>
                                        </div>

                                        <div class="chat-message sent">
                                            Hi Alice, how are you?
                                            <div class="text-muted small mt-1">
                                                <i class="fas fa-check-double text-primary"></i> 10:44 AM
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Chat Input -->
                                    <div class="chat-input">
                                        <input type="text" id="chatInput" placeholder="Type a message...">
                                        <button class="btn btn-primary" onclick="sendMessage()">Send</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade show active call-history" id="pane-user-preetha" role="tabpanel" aria-labelledby="tab-user-preetha">
                            <!-- Chat Header -->
                            <div class="chat-header d-flex align-items-center justify-content-between p-2 bg-primary text-white">
                                <!-- Left: User Info -->
                                <div class="d-flex align-items-center">
                                    <div class="call-log">
                                        <img src="<?php echo url(''); ?>/profile_images/1739963095.jpg" class="rounded-circle mr-2" width="40" height="40" alt="User">
                                    </div>
                                    <div class="call-log-content ml-2">
                                        <h5 class="mb-0">Dhanu Priscilla</h5>
                                        <h4>FM46356 </h4>
                                        <p class="text-light">Viewed your number 2025</p>
                                        <a class="view-number" href="javascript:void(0)">View mobile number </a>
                                    </div>
                                </div>

                                <!-- Right: Hamburger Dropdown -->
                                <div class="dropdown">
                                    <button class="btn btn-primary dropdown-toggle p-0 border-0 text-white" type="button" id="chatMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="chatMenuButton">
                                        <a class="dropdown-item" href="#">Delete </a>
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
<!-- Fullscreen Popup -->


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
    function getCurrentTime() {
        const now = new Date();
        let hours = now.getHours();
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const ampm = hours >= 12 ? 'PM' : 'AM';
        hours = hours % 12 || 12;
        return `${hours}:${minutes} ${ampm}`;
    }
</script>

@endsection