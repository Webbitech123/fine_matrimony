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
    .otp-button-size{
        margin-right: 5px;
        width: 40px;
        height: 40px;
        border-radius: 7px;
        text-align: center;
        border: 1px solid #0b6063;
    }
</style>


<section class="login-page">
    <div class="container">
        <div class="row justify-content-center px-0 mx-0">
            <div class="col-md-7 px-0 mx-0">
                <div class="login-detail">
                    <div class="row gy-4 px-0 mx-0">
                        <div class="col-md-5 px-0 mx-0">
                            <div class="login-left">
                                <img src="data:image/png;base64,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">
                            </div>
                        </div>
                        <div class="col-md-7 px-0 mx-0">
                            <div class="login-right">
                                <h4 class="login-title text-center">OTP Verification</h4>
                                <hr>
                                
                                @if (session('success'))
                                <div id="successMessage" class="alert alert-success">{{ session('success') }}</div>
                                @endif @if (session('danger'))
                                <div id="dangerMessage" class="alert alert-danger">{{ session('danger') }}</div>
                                @endif

                                <script>
                                    setTimeout(function() {
                                        $('#successMessage').fadeOut('slow');
                                    }, 5000);

                                    setTimeout(function() {
                                        $('#dangerMessage').fadeOut('slow');
                                    }, 5000);
                                </script>
                                
                                <form class="row gy-4" action="{{ route('verification_code') }}" method="POST">
                                    @csrf
                                    <input type="hidden" class="form-input" name="user_id" value="{{ $user->id }}" placeholder="Enter Email">
                                    <div class="col-md-12 text-center" style="padding: 20px;">
                                        <input type="text" class="otp-button-size" id="otp1" name="otp[]" maxlength="1" size="1" autofocus>
                                        <input type="text" class="otp-button-size" id="otp2" name="otp[]" maxlength="1" size="1">
                                        <input type="text" class="otp-button-size" id="otp3" name="otp[]" maxlength="1" size="1">
                                        <input type="text" class="otp-button-size" id="otp4" name="otp[]" maxlength="1" size="1">
                                    </div>

                                    <div class="col-12">
                                        <p class="text-center">
                                            <button type="submit" class="btn common-btn">Verify <i class="bi bi-arrow-right"></i></button>
                                        </p>
                                    </div>
                                </form>
                                <div class="text-left mt-4 text-center">
                                    <p>Resend OTP? <a href="#" id="resendOtpLink" data-user-id="{{ $user->id }}" class="register">click</a></p>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<script>
    // JavaScript to move focus to the next input field after one character is entered
    document.getElementById('otp1').addEventListener('input', function() {
        if (this.value.length === 1) {
            document.getElementById('otp2').focus();
        }
    });

    document.getElementById('otp2').addEventListener('input', function() {
        if (this.value.length === 1) {
            document.getElementById('otp3').focus();
        }
    });

    document.getElementById('otp3').addEventListener('input', function() {
        if (this.value.length === 1) {
            document.getElementById('otp4').focus();
        }
    });
</script>

<script>
    $(document).ready(function () {
        $('#resendOtpLink').click(function (e) {
            e.preventDefault();
            var userId = $(this).data('user-id');
            $.ajax({
                url: '{{ url("login-resend-otp") }}/' + userId,
                type: 'GET',
                success: function (response) {
                    alert(response.success);
                },
                error: function (xhr, status, error) {
                    alert(xhr.responseText);
                }
            });
        });
    });
</script>

        
<script>
    // JavaScript to move focus to the next input field after one character is entered
    document.getElementById('otp1').addEventListener('input', function() {
        if (this.value.length === 1) {
            document.getElementById('otp2').focus();
        }
    });

    document.getElementById('otp2').addEventListener('input', function() {
        if (this.value.length === 1) {
            document.getElementById('otp3').focus();
        }
    });

    document.getElementById('otp3').addEventListener('input', function() {
        if (this.value.length === 1) {
            document.getElementById('otp4').focus();
        }
    });
</script>


@endsection