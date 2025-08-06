<link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,100..1000;1,9..40,100..1000&display=swap"
    rel="stylesheet">
<link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
<header class="main-header home-1">
    <div class="outer-container">
        <div class="container container-small-mb">
            <div class="main-box clearfix">
                <div class="logo-box pull-left">
                    <figure class="logo"><a href="{{ route('home') }}"><img src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" style="auto;"
                                alt=""></a>
                    </figure>
                </div>
                <div class="menu-area pull-right">
                    <!--Mobile Navigation Toggler-->
                    <div class="mobile-nav-toggler">
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                        <i class="icon-bar"></i>
                    </div>
                    <nav class="main-menu navbar-expand-md navbar-light" style="margin-right: 25px;">
                        <div class=" collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                            <ul class="navigation clearfix">
                                <li class="current"><a href="{{ route('home') }}">Home</a></li>
                                @if(Auth::check())
                                <li class=""><a href="{{ route('member.search') }}">Search</a></li>
                                @endif
                                <li class=""><a href="{{ route('packages') }}">Packages</a></li>
                                <li class=""><a href="{{ route('active_members') }}">All Members</a></li>
                                <li class=""><a href="{{ route('about') }}">About</a></li>
                                <li class=""><a href="{{ route('faq') }}">Faq's</a></li>
                                <li class=""><a href="{{ route('contact') }}">Contact</a></li> 
                            </ul>
                        </div>
                    </nav>
                    @if(Auth::check())
                    <div class="btn-box"><a href="{{ route('user.main.dashboard') }}">My Account</a></div>
                    @else
                    <div class="btn-box"><a class="bg-login-clr" href="{{ route('user.login') }}">Login</a></div>
                    <div class="btn-box"><a href="{{ route('home') }}">Register</a></div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!--sticky Header-->
    <div class="sticky-header">
        <div class="container container-small-mb clearfix">
            <figure class="logo-box"><a href="{{ route('home') }}"><img src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" style="height:auto;"
                        alt=""></a></figure>
            <div class="menu-area">
                <div class="mobile-nav-toggler">
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                    <i class="icon-bar"></i>
                </div>
                <nav class="main-menu clearfix">
                    <!--Keep This Empty / Menu will come through Javascript-->
                </nav>
                @if(Auth::check())
                <div class="btn-box"><a href="{{ route('user.main.dashboard') }}">My Account</a></div>
                @else
                <div class="btn-box"><a class="bg-login-clr" href="{{ route('user.login') }}">Login</a></div>
                <div class="btn-box"><a href="{{ route('home') }}">Register</a></div>
                @endif
            </div>

        </div>
    </div>
</header>
<!-- main-header end -->

<!-- Mobile Menu  -->
<div class="mobile-menu">
    <div class="menu-backdrop"></div>
    <div class="close-btn"><i class="fas fa-times"></i></div>

    <nav class="menu-box">
        <div class="nav-logo"><a href="{{ route('home') }}"><img src="<?php echo url(''); ?>/frontend/images/webimages/logo.png" alt="" title=""></a></div>
        <div class="menu-outer">
            <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
        </div>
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
</div><!-- End Mobile Menu -->