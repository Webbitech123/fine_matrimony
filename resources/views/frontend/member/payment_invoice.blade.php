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

.team-matches .team-block-inner-one{
  margin-bottom: 15px;
  position: relative;
  overflow: hidden;
  z-index: 1;
  background:#fff;
  border-radius:10px;
}
.team-matches .team-block-inner-one .image-box{
    width:100%;
    height:200px;
}
.team-matches .team-block-inner-one .image-box{
    width:100%;
    height:265px;
}
.team-matches .team-block-inner-one .image-box img{
    width:100%;
    height:100%;
    object-fit:cover;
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
.team-matches .team-block-inner-one:hover .shape-small i{
    position: absolute;
    right: 10px;
    /* z-index: 99999; */
    bottom: 10px;
    font-size: 16px;
    color: #fff;
  }

.team-block-inner-one .inner-box{
  position: relative;
   background: #fff;
/*  padding: 25px;*/
/*  text-align: center;*/
  border-top-right-radius: 200px;
  border-top-left-radius: 200px;
  border-bottom-left-radius: 15px;
  border-bottom-right-radius: 15px;
}

.team-block-inner-one .inner-box .image-box{
  position: relative;
  /*background: #4527a4;
  border-radius: 50%;*/
  overflow: hidden;
      object-position: top;
    aspect-ratio: 1;
        border-top-right-radius: 15px;
    border-top-left-radius: 15px;
}

.team-block-inner-one .inner-box .image-box img{
  width: 100%;
/*  border-radius: 50%;*/
  transition: all 500ms ease;
}

.team-block-inner-one:hover .inner-box .image-box img{
  transform: scale(1.1);
}

.team-block-inner-one .inner-box .lower-content{
  position: relative;
  padding: 15px;
 
}

.team-block-inner-one .inner-box .lower-content h2{
     position: relative;
    display: block;
    font-size: 20px;
    line-height: 20px;
    font-weight: 600;
    color: #222;
    /* text-transform: uppercase; */
    margin-bottom: 10px;

}
.team-block-inner-one .inner-box .lower-content ul{
   
}
.team-block-inner-one .inner-box  .desc-list li{
  font-size: 13px;
  color:#000;
}
.desc-title{
    color:#29abe2;
    margin-right:20px;
}
.team-block-inner-one .inner-box .lower-content h2 a span{
  font-size: 11px;
}
.team-block-inner-one .inner-box .lower-content h2 a{
  display: inline-block;
  color: #222;
}
.team-block-inner-one .inner-box .lower-content h2  small{
    font-size:14px;
}
.team-block-inner-one .inner-box .lower-content h2  small span{
    color:#29abe2;
}
.team-block-inner-one .inner-box .lower-content h2 a:hover{
  color: #4527a4;
}

.team-block-inner-one .inner-box .lower-content .designation{
  position: relative;
  font-size: 13px;
}

.team-block-inner-one .inner-box .lower-content .icon-1{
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

.team-block-inner-one .inner-box .lower-content .icon-2{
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

</style>


<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
<div class="container cont">
        
        <div class="print p-4" id="printableArea" style="background: #fff; border-radius:10px;">
            <div class="row">
                <div class="col-sm-12">
                    <div class="row gutters-5">
                        <div class="col text-center text-md-left">
                            <h2>Invoice</h2>
                        </div>
                        <div class="col-md-7 text-right">
                            <h3>Purchase Code : {{ $payment->payment_code }}</h3>
                        </div>
                    </div>
                    <hr>
                    <div class="col-sm-12">
                        <strong>Purchase Date:</strong> {{ $payment->created_at }}
                    </div>
                    <br>
                    <div class="col-sm-12">
                        <strong>Billed To,</strong><br>
                        <b>Name:</b> {{$payment->user->name}}
                        <br>
                        <b>Email:</b> {{$payment->user->email}}
                        <br>
                        <b>Phone:</b> {{$payment->user->phone}}
                    </div>
                    <br>
                    <div class="col-sm-6">
                    <strong>Payment Method: </strong>
                        @if($payment->payment_method == "manual_payment")
                        {{ $payment->custom_payment_name }}
                        @else
                        {{ ucwords($payment->payment_method) }}
                        @endif
                        <br>
                    <strong>Payment Status: </strong>{{ $payment->payment_status }} 
                    </div>
                    <br>
                </div>
            </div>
            <div class="row pt-5">
            	<div class="col-md-12">
                <h5><b>Purchase Summary</b></h5>
            		<div class="card">
            			<div class="card-body">
            				<div class="table-responsive">
                                <table class="table table-bordered">
                                <thead>
                                    <tr>
                                    <td><strong>Item</strong></td>
                                    <td class="text-center"><strong>Price</strong></td>
                                    </tr>
                                </thead>
                                <tbody>
                                <tr>
                                <td>Package Name: {{ $payment->package->name }}</td>
                                <td class="text-center">{{ number_format($payment->amount) }}</td>
                                </tr>
                                    <tr>
                                    <td class="text-right"><strong>Total</td>
                                    <td class="text-center">{{ number_format($payment->amount) }}</td>
                                    </tr>
                                </tbody>
            					</table>
            				</div>
            			</div>
            		</div>
            	</div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="text-center mt-5 mb-3">
                    <button type="button" class="btn btn-primary btn-sm" onclick="printDiv('printableArea')"><i class="las la-print"></i> Print</button>
                </div>
            </div>
        </div>
        
        
    </div>
</section>

    
    
<!-- Include jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
<script type="text/javascript">
    function printDiv(divName) {
     var printContents = document.getElementById(divName).innerHTML;
     var originalContents = document.body.innerHTML;
     document.body.innerHTML = printContents;
     window.print();
     document.body.innerHTML = originalContents;
    }
</script>

@endsection



