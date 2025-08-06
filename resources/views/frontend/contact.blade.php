@extends('frontend.app.layout')
@section('content')

<section class="page-title" style="background-image: url(<?php echo url(''); ?>/frontend/images/webimages/sub-banner.png);">

    <div class="container">
        <div class="content-box clearfix text-center">
            <div class="title-box">
                <h1>Contact us</h1>

            </div>
        </div>
    </div>
</section>


<section class="padd-both-50 contact-section" style="background: rgba(243, 243, 243, 1);">
    <div class="auto-container">
        <div class="row">
            <div class="col-lg-6">
                <div class="contact-list-check">
                    <h3 class="fnt-45 fnt-dm">Contact Information</h3>

                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vestibulum mollis nunc a molestie dictum. Mauris venenatis, felis scelerisque aliquet lacinia, nulla nisi venenatis odio, id blandit mauris ipsum id sapien.</p>


                    <div class="contatct-li">
                        <div class="contatc-common">
                            <div class="contatc-phone">
                                <i class="fa fa-phone"></i>
                            </div>
                            <div class="cont-detai">
                                <h3> call to us</h3>

                                <p><a href="">+91 123456 7890</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="contatct-li">
                        <div class="contatc-common">
                            <div class="contatc-phone">
                                <i class="fa fa-envelope"></i>
                            </div>
                            <div class="cont-detai">
                                <h3> Write to us</h3>

                                <p><a href="mailto:sofía.suárez@skansxka.net">sofía.suárez@skansxka.net</a></p>
                            </div>
                        </div>
                    </div>


                    <div class="contatct-li">
                        <div class="contatc-common">
                            <div class="contatc-phone">
                                <i class="fa fa-home"></i>
                            </div>
                            <div class="cont-detai">
                                <h3> Address</h3>

                                <p><a href="#">1700 W Blancke St, kiyev port south
USA, American</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="contact-form-area">
                    <div class="cnt-head">
                        <h2>Get in Touch With Us</h2></div>
                    <div class="form-inner">
                        <form method="post" action="#" id="contact-form" class="default-form">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                    <div class="form-group">

                                        <input type="text" name="username" placeholder="Name" required>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                    <div class="form-group">

                                        <input type="email" name="email" placeholder="Email" required>
                                    </div>
                                </div>

                                <div class="col-lg-6 col-md-12 col-sm-12 column">
                                    <div class="form-group">

                                        <input type="text" name="phone" placeholder="Phone" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                    <div class="form-group">

                                        <input type="text" name="subject" placeholder="Subject" required>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                    <div class="form-group">
                                        <textarea name="message" placeholder="Write here message"></textarea>
                                    </div>
                                </div>

                                <div class="col-lg-12 col-md-12 col-sm-12 column">
                                    <div class="form-group message-btn">
                                        <button type="submit" class="theme-btn-two btn-welcome" name="submit-form">Send Message</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
</div>
</div>
</section>

@endsection