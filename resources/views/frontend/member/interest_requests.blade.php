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
    height:240px;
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

</style>


<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    <div class="container cont">
        <div class="row">

            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar')

            </div>
            <div class="col-lg-9">
                <div class="profile_detail">
                    <div class="interest-detail">
                        <div class="header">
                            Interest Request
                        </div>
                        <div class="body">
                            <div style="overflow: auto;">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Image</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Age</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($interests as $key => $interest) 
                                        @php $interested_by = \App\Models\User::where('id',$interest->interested_by)->first(); @endphp
                                        @if ($interested_by != null)
                                        
                                        @php
                                            $base_url = config('app.url'); 
                                            $default_photo = ($interested_by->member && $interested_by->member->gender == '2') 
                                            ? $base_url . '/default_images/female.png' 
                                            : $base_url . '/default_images/male.png';
                                            
                                            $profile_photo = $interested_by && $interested_by->photo 
                                                            ? $base_url . '/profile_images/' . $interested_by->photo 
                                                            : $default_photo;
                                        @endphp
                                        
                                            <tr>
                                                <th scope="row">{{ $key + 1 }}</th>
                                                <td>
                                                    <div class="table-img-box ">
                                                        <img src="{{ $profile_photo }}" alt="">
                                                    </div>
                                                </td>
                                                <td>{{ $interested_by->name }}</td>
                                                <td>{{ \Carbon\Carbon::parse($interested_by->member->birthday)->age }}</td>
                                                <td>
                                                    <div class="btn-group">
                                                        @if ($interest->status != 1)
                                                            <a class="btn success-btn mr-2" href="javascript:void(0);" onclick="accept_interest({{ $interest->id }})"
                                                                title="Accept">
                                                                <i class="bi bi-check2"></i>
                                                            </a>
                                                            <a class="btn close-btn confirm-delete" href="javascript:void(0);" onclick="reject_interest({{ $interest->id }})"
                                                                title="Reject">
                                                                <i class="bi bi-trash"></i>
                                                            </a>
                                                        @else
                                                            <span class="badge badge-inline badge-success">Accepted</span>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



{{-- Interest Accept modal --}}
<div class="modal fade interest_accept_modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">Interest Accept!</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body text-center">
                <form class="form-horizontal member-block" action="{{ route('accept_interest') }}" method="POST">
                    @csrf
                    <input type="hidden" name="interest_id" id="interest_accept_id" value="">
                    <p class="mt-1">Are you sure you want to accept this interest?</p>
                    <button type="button" class="action-btn btn btn-danger mt-2"
                        data-dismiss="modal">Cancel</button>
                    <button type="submit" class="action-btn btn btn-info mt-2">Confirm</a>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Interest Reject Modal --}}
<div class="modal fade interest_reject_modal">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title h6">Interest Reject !</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body text-center">
                <form class="form-horizontal member-block" action="{{ route('reject_interest') }}" method="POST">
                    @csrf
                    <input type="hidden" name="interest_id" id="interest_reject_id" value="">
                    <p class="mt-1">Are you sure you want to reject this interest?</p>
                    <button type="button" class="btn btn-danger mt-2"
                        data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info mt-2 action-btn">Confirm</a>
                </form>
            </div>
        </div>
    </div>
</div>


<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity:1 !important;
    }
    .toast.toast-error {
        background-color: #b50415 !important;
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



<script type="text/javascript">
    function accept_interest(id) {
        $('.interest_accept_modal').modal('show');
        $('#interest_accept_id').val(id);
    }

    function reject_interest(id) {
        $('.interest_reject_modal').modal('show');
        $('#interest_reject_id').val(id);
    }
    // Prevent submitting multiple button
    $('form').bind('submit', function(e) {
        if ($(".action-btn").attr('attempted') == 'true') {
            //stop submitting the form and disable the submit button.
            e.preventDefault();
            $(".action-btn").attr("disable", true);
        } else {
            $(".action-btn").attr("attempted", 'true');
        }
    });
</script>


@endsection