<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

<header class="main-header home-1">
    <div class="outer-container">
        <div class="container container-small-mb">
            <div class="main-box clearfix">
                <div class="logo-box pull-left">
                    <figure class="logo">
                        <a href="{{ route('home') }}">
                            <img src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" style="auto;" alt="">
                        </a>
                    </figure>
                </div>
                <div class="menu-area pull-right row pt-2">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler">
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                    </div>
                    <nav class="main-menu navbar-expand-md navbar-light" style="margin-right: 25px;">
                        <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            <ul class="navigation clearfix">
                                @if(Auth::check())
                                    <li class="current"><a href="{{ route('user.main.dashboard') }}">Home</a></li>
                                    <li><a href="{{ route('user.matches') }}">Matches</a></li>
                                    <li><a href="{{ route('user.main.activities') }}">Activities</a></li>
                                    <li><a href="{{ route('user.main.message') }}">Message</a></li>
                                    <li><a href="{{ route('user.liked.profile') }}">Liked Profile</a></li>
                                    <li><a href="{{ route('member.search') }}">Search</a></li>
                                    <li><a href="{{ route('packages') }}"><span class="btn-danger rounded text-light p-2">Packages</span></a></li>
                                    <li><a href="{{ route('faq') }}">Notification</a></li>
                                @else
                                    <li class="current"><a href="{{ route('home') }}">Home</a></li>
                                    <li><a href="{{ route('packages') }}">Packages</a></li>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li><a href="{{ route('faq') }}">Faq</a></li>
                                @endif
                            </ul>
                        </div>
                    </nav>

                    @if(Auth::check())
                     @php
            $base_url = config('app.url');
            $member = \App\Models\User::find(Auth::user()->id);
            $default_photo =
                $member->member && $member->member->gender == '2'
                    ? $base_url . '/default_images/female.png'
                    : $base_url . '/default_images/male.png';

            $profile_photo =
                auth()->user() && auth()->user()->photo
                    ? $base_url . '/profile_images/' . auth()->user()->photo
                    : $default_photo;

        @endphp
                        <div class="profile-wrapper">
                            <a href="{{ route('home') }}">
                                <img src="{{ $profile_photo }}" alt="Profile" class="profile-img">
                                <i class="fa fa-angle-down"></i>
                            </a>
                            <div class="profile-card">
                                <div class="profile-card-body">
                                    <div class="card-top my-3">
                                        <h4>{{auth()->user()->name}}</h4>
                                        <p class="text-dark mb-0">{{auth()->user()->user_unique_id}}</p>
                                    </div>
                                    <div class="upgrade">
                                        <p>Upgrade membership to call/chat with matches</p>
                                        <a href="javascript:void(0)" class="pop-btn">Upgrade now</a>
                                    </div>
                                    <div class="pt-4 card-menu">
                                        <a href="{{ route('user.main.dashboard') }}" class="dropdown-item">My Dashboard</a>
                                        <a href="{{ route('user.dashboard') }}" class="dropdown-item">My Profile</a>
                                        <a href="{{ route('user.partner_preference') }}" class="dropdown-item">Partner Preference</a>
                                        <a href="{{ route('user.matches') }}" class="dropdown-item">Matched Profiles</a>
                                        <a href="{{ route('my_ignored_list') }}" class="dropdown-item">Ignore User List</a>
                                        <a href="{{ route('user.photo_an_horoscope') }}" class="dropdown-item">Photos & Horoscope</a>
                                        <a href="{{ route('user.verify_my_profile') }}" class="dropdown-item">Verify my Profile</a>
                                        <div class="dropdown">
                                            <a class="dropdown-toggle dropdown-item d-flex align-items-center justify-content-between" href="#" id="settingsDropdown" data-bs-toggle="dropdown" aria-expanded="false">Settings <span class="caret"></span></a>
                                            <ul class="dropdown-menu" aria-labelledby="settingsDropdown">
                                                <li><a class="dropdown-item" href="javascript:void(0)">Account Settings</a></li>
                                                <li><a class="dropdown-item" href="javascript:void(0)">Privacy</a></li>
                                            </ul>
                                        </div>
                                        <a href="{{ route('user.logout') }}" class="dropdown-item text-danger">Logout</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="btn-box"><a class="bg-login-clr" href="{{ route('user.login') }}">Login</a></div>
                        <div class="btn-box"><a href="{{ route('home') }}">Register</a></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Header -->
    <div class="sticky-header">
        <div class="container container-small-mb clearfix">
            <figure class="logo-box">
                <a href="{{ route('home') }}">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" style="height:auto;" alt="">
                </a>
            </figure>
            <div class="menu-area">
                <div class="mobile-nav-toggler">
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                </div>
                <nav class="main-menu clearfix">
                    <!-- Menu comes via JS -->
                </nav>
                @if(Auth::check())
                    <div class="profile-wrapper">
                        <a href="{{ route('home') }}">
                            <img src="{{ $profile_photo }}" alt="Profile" class="profile-img">
                            <i class="fa fa-angle-down"></i>
                        </a>
                        <div class="profile-card">
                            <div class="profile-card-body">
                                <div class="card-top my-3">
                                    <h4>{{auth()->user()->name}}</h4>
                                    <p class="text-dark mb-0">{{auth()->user()->user_unique_id}}</p>
                                </div>
                                <div class="upgrade">
                                    <p>Upgrade membership to call/chat with matches</p>
                                    <a href="javascript:void(0)" class="pop-btn">Upgrade now</a>
                                </div>
                                <div class="pt-4 card-menu">
                                    <a href="" class="dropdown-item">My Dashboard</a>
                                    <a href="" class="dropdown-item">My Profile</a>
                                    <a href="" class="dropdown-item">Partner Preference</a>
                                    <a href="" class="dropdown-item">Matched Profiles</a>
                                    <a href="" class="dropdown-item">Interest</a>
                                    <a href="" class="dropdown-item">Shortlist</a>
                                    <a href="" class="dropdown-item">Ignore User List</a>
                                    <a href="" class="dropdown-item">Photos & Horoscope</a>
                                    <a href="" class="dropdown-item">Verify my Profile</a>
                                    <a href="" class="dropdown-item text-danger">Logout</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="btn-box"><a class="bg-login-clr" href="{{ route('user.login') }}">Login</a></div>
                    <div class="btn-box"><a href="{{ route('home') }}">Register</a></div>
                @endif
            </div>
        </div>
    </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo">
            <a href="{{ route('home') }}">
                <img src="<?php echo url(''); ?>/frontend/images/webimages/logo.png" alt="" title="">
            </a>
        </div>
        <div class="menu-outer">
            <!-- Menu via JS -->
        </div>

        {{-- ✅ Mobile-specific login/register --}}
        @if(!Auth::check())
            <div class="mobile-login-register text-center mt-4">
                <a href="{{ route('user.login') }}" class="btn btn-primary mb-2 d-block">Login</a>
                <a href="{{ route('home') }}" class="btn btn-outline-primary d-block">Register</a>
            </div>
        @else
            <div class="mobile-loggedin-user text-center mt-4">
                <a href="{{ route('user.main.dashboard') }}" class="btn btn-success mb-2 d-block">Dashboard</a>
                <a href="{{ route('user.logout') }}" class="btn btn-danger d-block">Logout</a>
            </div>
        @endif

        <div class="contact-info">
            <h4>Contact Info</h4>
            <ul>
                <li>Chicago 12, Melborne City, USA</li>
                <li><a href="tel:+8801682648101">+88 01682648101</a></li>
                <li><a href="mailto:info@example.com">info@example.com</a></li>
            </ul>
        </div>
        <div class="social-links">
            <ul class="clearfix">
                <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                <li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
                <li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
                <li><a href="#"><span class="fab fa-instagram"></span></a></li>
                <li><a href="#"><span class="fab fa-youtube"></span></a></li>
            </ul>
        </div>
    </nav>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
