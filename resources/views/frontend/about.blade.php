@extends('frontend.app.layout')
@section('content')

<section class="page-title" style="background-image: url(<?php echo url(''); ?>/frontend/images/webimages/sub-banner.png);">

    <div class="container">
        <div class="content-box clearfix text-center">
            <div class="title-box">
                <h1>About us</h1>

            </div>
            
        </div>
    </div>
</section>


<section class="padd-both-50">
    <div class="auto-container">
        <div class="row align-items-center justify-content-center">
            <div class="col-lg-5">
                <div class="">
                    <p class="fnt-poppins bg-color-text-1 clr-head-para">Designed for developers</p>
                    <h1 class="fnt-dm clr-head marg-btm-2s0 ">Our Mission & Vision</h1></div>
                <div class="margin-le-150 dis-b text-center" style="display:none;">
                    <img src="images/webimages/about-page-1.png">
                </div>
                <p class="fnt-dm marg-btm-20 clr-000 txt-jus">Our primary aim is to build a large free Matrimony web portal and provide a pleasant, satisfying, and superior matchmaking experience for all Keralite youths. Clearly we place high priority on user privacy. We also give our customers complete
                    control over their profile through easy to use interfaces and features that can help them identify, filter and get in touch with potential partners.</p>


                <div class="">
                    <a class="btn-welcome" href="">Read More</a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="margin-le-150 dis-n" style="display:block;">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/about-page-1.png">
                </div>
            </div>


        </div>
    </div>
    <div class="container">
        <div class="row marg-tp-20">
            <div class="col-lg-3 col-md-6">
                <div class="icon-seg-four">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/about-icon-1.png">
                    <h3>Best Matches</h3>
                    <p>5,00,000 plus manually verified profiles to choose from.</p>
                    <a href="">See libraries <i class="fas fa-long-arrow-alt-right"></i> </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="icon-seg-four">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/about-icon-2.png">
                    <h3>100% Privacy</h3>
                    <p>matrimony provides you a 100% secure platform to meet your life partner.</p>
                    <a href="">Explore Partners <i class="fas fa-long-arrow-alt-right"></i> </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="icon-seg-four">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/about-icon-2.png">
                    <h3>Verified Profiles</h3>
                    <p>Profiles are manually screened by our expert team before publishing.</p>
                    <a href="">Explore Partners <i class="fas fa-long-arrow-alt-right"></i> </a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="icon-seg-four">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/about-icon-2.png">
                    <h3>Statewide Branches</h3>
                    <p>More than 15 branches spread across cities in Kerala.</p>
                    <a href="">Explore Partners <i class="fas fa-long-arrow-alt-right"></i> </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="padd-tp-50" style="background:linear-gradient(111.43deg, #29abe2 -1.4%, #00425E 91.89%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="text-center">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/available-app-1.png">
                </div>
            </div>
            <div class="col-lg-5">
                <div class="">
                    <h3 class="fnt-dm clr-fff fnt-45 fnt-we-700 marg-btm-30 mb-center">Available now Matrimony
App</h3>
                    <p class="clr-fff fnt-dm marg-btm-30 mb-center">We just launched our Matrimony app!</p>

                    <div class="download-btnss-1 marg-btm-30 mb-center">

                        <a href="#" class="google-play-btn">
                            <i class="fab fa-google-play"></i>
                            <span>Get on it</span> Google Play
                        </a>
                        <a href="#" class="app-store-btn">
                            <i class="fab fa-apple"></i>
                            <span>Download on the</span> App Store
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="padd-both-50">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class="external-mail-style">
                    <h3>Keep in Touch <span> with us </span></h3>
                    <p>Let us deliver every information regarding our latest
                        <br> events and news straight to your inbox.</p>
                </div>
            </div>
            <div class="col-lg-6">
                <form class="specl">
                    <div class="form-group text-center">

                        <input type="email" name="email" placeholder="Enter Your email to subscribe" required>
                    </div>
                </form>
            </div>
        </div>
    </div>
    </div>
</section>

@endsection