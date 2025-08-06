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


<style>
.img-btn{
    background:#fff;
    padding:10px;
    border-radius:10px;
}
    .img-btn img {}

    .img-btn>input {
        display: none
    }

    .img-btn>img {
        cursor: pointer;
        width: 100%;
        margin-bottom: 20px;
    }

    .img-btn:has(input:checked){
        border: 1px solid #29abe2;
    }

    .padd-both-30 {
        padding: 30px 0;
    }

</style >


<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    <form id="package-payment-form" action="{{ route('package.payment') }}" role="form" method="POST">
        @csrf
        <input type="hidden" name="package_id" value="{{ $package->id }}">
        <input type="hidden" name="amount" value="{{ $package->price }}">
        <div class="container cont">
            <div class="row justify-content-center">
                <div class="col-lg-2">
                    <label class="img-btn">
                        <input type="radio" name="payment_option" id="razorpay" value="razorpay" checked><img src="{{ url('frontend/images/webimages/online-payment.jpg') }}">
                        <p class="text-center">Online Payment</p>
                    </label>
                </div>
                <div class="col-lg-2 d-none">
                    <label class="img-btn">
                        <input type="radio" name="payment_option" id="instamojo" value="instamojo"><img src="{{ url('frontend/images/webimages/online-payment.jpg') }}">
                        <p class="text-center">Online Payment</p>
                    </label>
                </div>
                <div class="col-lg-2 d-none">
                    <label class="img-btn">
                        <input type="radio" name="payment_option" id="cod" value="cod"><img src="{{ url('frontend/images/webimages/manual-payment.jpg') }}">
                        <p class="text-center">Manual Payment</p>
                    </label>
                </div>
            </div>
            <div class="btn-box text-center">
                <button class="btn common-btn" onclick="package_purchase(this)">Pay {{ $package->price }}</button>
            </div>
        </div>
    </form>
</section>

<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity:1 !important;
    }
</style>

<!-- Include jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<!-- Toastr CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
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
function package_purchase(el){
    var payment_type = $("#payment_type").val();
    $('#package-payment-form').submit();
}
</script>

@endsection