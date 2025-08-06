@extends('frontend.app.layout')
@section('content')


@php
$profileCompletion = app('App\Http\Controllers\frontend\MemberController')->calculateProfileCompletion(Auth::id());
@endphp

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

    .remain-box {
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        text-align: center;
        margin-bottom: 15px;
    }

    .remain-box .icon img {
        width: 50px;
        margin-bottom: 15px;
    }

    .remain-box .box-title {
        font-weight: 600;
        font-size: 40px;
        font-family: "DM Sans", sans-serif !important;
        margin-bottom: 10px;
        line-height: 30px;
        color: #29abe2;
    }

    .remain-box .box-text {
        text-transform: capitalize;
        font-size: 14px;
        margin-bottom: 10px;
        font-family: "DM Sans", sans-serif !important;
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

<section class="my-4 success">
    <div class="container">

        <div class="tabs">
            <button class="tab-link active" data-tab="tab1">Success Stories</button>
            <button class="tab-link" data-tab="tab2">Post Your Story</button>
        </div>

        <div class="tab-content active" id="tab1">
            <p>Here we showcase the success stories that inspire our members. Meet our happy couples who found their soulmates through Fine Matrimony. We wish the newlyweds a joyful and blessed married life. </p>
            <div class="filter-content row my-3">
                <div class="col-md-6 col-12 text-start">
                    <label for="name">Our Success Gallery</label>
                    <select>
                        <option value="2025">2025</option>
                        <option value="2024">2024</option>
                        <option value="2023">2023</option>
                        <option value="2022">2022</option>
                        <option value="2021">2021</option>
                    </select>
                </div>
                <div class="col-md-6 col-12 text-end">
                    <div class="pagination">
                        <p class="page-info">Showing Page 1 of 4</p>
                        <ul class="page-numbers">
                            <li><a href="#" class="active">1</a></li>
                            <li><a href="#">2</a></li>
                            <li><a href="#">3</a></li>
                            <li><a href="#">4</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="contact-review">
                <div class="bride-groom">
                    <p><strong>Bride : </strong> Kishor</p>
                    <i class="fa fa-window-minimize" aria-hidden="true"></i>
                    <p><strong>Groom : </strong> Manon</p>
                </div>

                <div class="engagement">
                    <p class="mb-2">Engagement / Marriage Date : <b>15-01-2025</b> </p>
                </div>

                <div>
                    <p>We came across each other’s profiles on Fine Matrimony and expressed interest. As we started talking, we quickly realized that we shared a great connection and had similar values. What began as a simple conversation soon turned into something meaningful. With God's grace and the support of our families, everything fell into place beautifully. Our parents met, and everything aligned perfectly. Now, we are happily engaged and excited to begin our journey together as husband and wife.
                    </p>
                </div>
            </div>
            <div class="contact-review">
                <div class="bride-groom">
                    <p><strong>Bride : </strong> Kishor</p>
                    <i class="fa fa-window-minimize" aria-hidden="true"></i>
                    <p><strong>Groom : </strong> Manon</p>
                </div>

                <div class="engagement">
                    <p class="mb-2">Engagement / Marriage Date : <b>15-01-2025</b> </p>
                </div>

                <div>
                    <p>We came across each other’s profiles on Fine Matrimony and expressed interest. As we started talking, we quickly realized that we shared a great connection and had similar values. What began as a simple conversation soon turned into something meaningful. With God's grace and the support of our families, everything fell into place beautifully. Our parents met, and everything aligned perfectly. Now, we are happily engaged and excited to begin our journey together as husband and wife.
                    </p>
                </div>
            </div>
            <div class="contact-review">
                <div class="bride-groom">
                    <p><strong>Bride : </strong> Kishor</p>
                    <i class="fa fa-window-minimize" aria-hidden="true"></i>
                    <p><strong>Groom : </strong> Manon</p>
                </div>

                <div class="engagement">
                    <p class="mb-2">Engagement / Marriage Date : <b>15-01-2025</b> </p>
                </div>

                <div>
                    <p>We came across each other’s profiles on Fine Matrimony and expressed interest. As we started talking, we quickly realized that we shared a great connection and had similar values. What began as a simple conversation soon turned into something meaningful. With God's grace and the support of our families, everything fell into place beautifully. Our parents met, and everything aligned perfectly. Now, we are happily engaged and excited to begin our journey together as husband and wife.
                    </p>
                </div>
            </div>
            <div class="contact-review">
                <div class="bride-groom">
                    <p><strong>Bride : </strong> Kishor</p>
                    <i class="fa fa-window-minimize" aria-hidden="true"></i>
                    <p><strong>Groom : </strong> Manon</p>
                </div>

                <div class="engagement">
                    <p class="mb-2">Engagement / Marriage Date : <b>15-01-2025</b> </p>
                </div>

                <div>
                    <p>We came across each other’s profiles on Fine Matrimony and expressed interest. As we started talking, we quickly realized that we shared a great connection and had similar values. What began as a simple conversation soon turned into something meaningful. With God's grace and the support of our families, everything fell into place beautifully. Our parents met, and everything aligned perfectly. Now, we are happily engaged and excited to begin our journey together as husband and wife.
                    </p>
                </div>
            </div>
            <div class="contact-review">
                <div class="bride-groom">
                    <p><strong>Bride : </strong> Kishor</p>
                    <i class="fa fa-window-minimize" aria-hidden="true"></i>
                    <p><strong>Groom : </strong> Manon</p>
                </div>

                <div class="engagement">
                    <p class="mb-2">Engagement / Marriage Date : <b>15-01-2025</b> </p>
                </div>

                <div>
                    <p>We came across each other’s profiles on Fine Matrimony and expressed interest. As we started talking, we quickly realized that we shared a great connection and had similar values. What began as a simple conversation soon turned into something meaningful. With God's grace and the support of our families, everything fell into place beautifully. Our parents met, and everything aligned perfectly. Now, we are happily engaged and excited to begin our journey together as husband and wife.
                    </p>
                </div>
            </div>
        </div>

        <div class="tab-content " id="tab2">
            <h3 class="post-title">Post Your Success Story</h3>
            <form class="row">
                <div class="col-md-6 col-12 mb-3">
                    <label for="brideName">Bride Name</label><br />
                    <input type="text" id="brideName" name="brideName" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="groomName">Groom Name</label><br />
                    <input type="text" id="groomName" name="groomName" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="matrimonyId">Matrimony ID</label><br />
                    <input type="text" id="matrimonyId" name="matrimonyId" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="email">Email <span style="color: red">*</span></label><br />
                    <input type="email" id="email" name="email" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="date">Engagement / Marriage Date</label><br />
                    <input type="date" id="date" name="date" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="photo">Attach Photo</label><br />
                    <input type="file" id="photo" name="photo" accept="image/*" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="address">Address</label><br />
                    <textarea id="address" name="address" rows="2" required></textarea><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="telephone">Telephone</label><br />
                    <input type="tel" id="telephone" name="telephone" required><br>
                </div>
                <div class="col-md-6 col-12 mb-3">
                    <label for="story">Success Story</label><br />
                    <textarea id="story" name="story" rows="3" required></textarea><br>
                </div>
                <div class="col-12 text-center">
                    <button type="submit">Submit</button>
                </div>
            </form>

        </div>

    </div>
</section>


<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity: 1 !important;
    }
</style>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tabLinks = document.querySelectorAll(".tab-link");
        const tabContents = document.querySelectorAll(".tab-content");

        tabLinks.forEach(link => {
            link.addEventListener("click", function() {
                // Remove active from all
                tabLinks.forEach(btn => btn.classList.remove("active"));
                tabContents.forEach(content => content.classList.remove("active"));

                // Add active to clicked
                this.classList.add("active");
                document.getElementById(this.dataset.tab).classList.add("active");
            });
        });
    });
</script>


<!-- Include jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

@endsection