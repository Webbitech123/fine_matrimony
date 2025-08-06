@extends('frontend.app.layout')
@section('content')

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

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
  color: #ed1e79;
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
.mySwiper .swiper-wrapper img{
    border-radius: 10px;

}
</style>

<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    <div class="container cont">
        <div class="row"> 
            <div class="col-12 mx-auto mb-4">
                <div class="swiper mySwiper mt-3">
                    <div class="swiper-wrapper">
                                <!-- Slide 1 -->
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/profile-1.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/Shiny.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/sangeetha.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/jeny.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/Shiny.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/Pretha.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/Sherly.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="swiper-slide">
                                    <div class="profile text-start">
                                        <img class="mb-3" src="<?php echo url(''); ?>/frontend/images/webimages/profile/Shiny.webp" />
                                        <div class="pl-2 py-0">
                                            <h6 class="text-dark"><b>Dr. Melfa Dolly</b></h6>
                                            <p>26 Yrs, 5.2"</p>
                                        </div>
                                        <div class="save-btn">
                                            <i class="fa fa-heart" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <!-- Add more swiper-slide blocks as needed -->
                            </div>

                  <!-- Navigation buttons -->
                  <div class="swiper-button-next"></div>
                  <div class="swiper-button-prev"></div>
                </div> 
            </div>
            
             

            <div class="col-lg-9">
                 
            </div>   

        </div>
    </div>
</section>


<!-- Ignore Modal -->
<div class="modal fade ignore_member_modal" id="modal-zoom">
    <div class="modal-dialog modal-dialog-centered modal-dialog-zoom">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">Ignore Member!</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure that you want to ignore this member?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" id="ignore_button">Ignore</button>
            </div>
        </div>
    </div>
</div>

<!-- Report Profile -->
<div class="modal fade report_modal" id="modal-zoom">
    <div class="modal-dialog modal-dialog-centered modal-dialog-zoom">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title h6">Report Member!</h5>
                <button type="button" class="close" data-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('reportusers.store') }}" id="report-modal-form" method="POST">
                    @csrf
                    <input type="hidden" name="member_id" id="member_id" value="">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label">Report Reason<span
                                class="text-danger">*</span></label>
                        <div class="col-md-9">
                            <textarea name="reason" rows="4" class="form-control" placeholder="Report Reason"
                                required></textarea>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary"
                    onclick="submitReport()">Report</button>
            </div>
        </div>
    </div>
</div>


@include('frontend.modals.confirm_modal')
@include('frontend.modals.package_update_alert_modal')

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


<script>
    document.addEventListener("DOMContentLoaded", function () {
        var swiper = new Swiper(".mySwiper", {
            slidesPerView: 3,
            spaceBetween: 20,
            autoplay: true,
            loop: true,
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            breakpoints: {
                768: {
                    slidesPerView: 3
                },
                1024: {
                    slidesPerView: 6
                }
            }
        });
    });
</script>



<script src="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.js"></script>></script>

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

// interest
/*function express_interest(id)
{
    $('.confirm_modal').modal('show');
    $("#confirm_modal_title").html("Confirm Express Interest");
    $("#confirm_modal_content").html("<p class='fs-14'>Are you sure confirm to interest this member?</p>");
    $("#confirm_button").attr("onclick","do_express_interest("+id+")");
}*/

function express_interest(id, package_validity, remaining_interest) {
    let today = new Date();
    let validityDate = new Date(package_validity);

    if (validityDate < today || remaining_interest <= 0) {
        $('.package_update_alert_modal').modal('show');
    } else {
        $('.confirm_modal').modal('show');
        $("#confirm_modal_title").html("Confirm Express Interest");
        $("#confirm_modal_content").html("<p class='fs-14'>Are you sure you want to express interest in this member?</p><p><b>Remaining Express Interest : </b>" + remaining_interest + "</p><small class='text-danger fs-12' >** Express the interest will cost 1 from your remaining express interest **</small>");
        $("#confirm_button").html("Confirm").attr("onclick", "do_express_interest(" + id + ")");
    }
}


function do_express_interest(id){
  $('.confirm_modal').modal('hide');
  $("#interest_a_id_" + id).removeAttr("onclick");
    $("#interest_id_" + id).html("Processing...");
    $.post('{{ route('express-interest.store') }}', {
            _token: '{{ csrf_token() }}',
            id: id
        },
        function(data) {
            if (data == 1) {
                $("#interest_id_" + id).html("Interest Expressed");
                $("#interest_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
                toastr.success('Interest Expressed Sucessfully.', 'Success');
                setTimeout(function() {  
                    location.reload();  
                }, 3000);
            } else {
                $("#interest_id_" + id).html("Interest");
                toastr.error('Something went wrong', 'Error');
            }
        }
    );
}


// Shortlist
function do_shortlist(id) {
    $("#shortlist_a_id_" + id).removeAttr("onclick");
    $("#shortlist_id_" + id).html("Shortlisting...");
    $.post('{{ route('member.add_to_shortlist') }}', {
            _token: '{{ csrf_token() }}',
            id: id
        },
        function(data) {
            if (data == 1) {
                $("#shortlist_id_" + id).html("Shortlisted");
                $("#shortlist_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
                $("#shortlist_a_id_" + id).attr("onclick", "remove_shortlist(" + id + ")");
                toastr.success('You Have Shortlisted This Member.', 'Success');
                
            } else {
                $("#shortlist_id_" + id).html("Shortlist");
                toastr.error('Something went wrong', 'Error');
            }
        }
    );
}

function remove_shortlist(id) {
    $("#shortlist_a_id_" + id).removeAttr("onclick");
    $("#shortlist_id_" + id).html("Removing..");
    $.post('{{ route('member.remove_from_shortlist') }}', {
            _token: '{{ csrf_token() }}',
            id: id
        },
        function(data) {
            if (data == 1) {
                $("#shortlist_id_" + id).html("Shortlist");
                $("#shortlist_id_" + id).attr("class", "d-block fs-10 opacity-60 text-dark");
                $("#shortlist_a_id_" + id).attr("onclick", "do_shortlist(" + id + ")");
                toastr.success('You Have Removed This Member From Your Shortlist.', 'Success');
                
            } else {
                toastr.error('Something went wrong', 'Error');
            }
        }
    );
}


// Ignore
function ignore_member(id) {
    $('.ignore_member_modal').modal('show');
    $("#ignore_button").attr("onclick", "do_ignore(" + id + ")");
}

function do_ignore(id) {
    // Prevent multiple request sending
    $("#ignore_button").removeAttr("onclick");
    $('.ignore_member_modal').modal('hide');

    $.post('{{ route('member.add_to_ignore_list') }}', {
            _token: '{{ csrf_token() }}',
            id: id
        },
        function(data) {
            if (data == 1) {
                $("#block_id_" + id).hide();
                toastr.success('You Have Ignored This Member.', 'Success');
            } else {
                toastr.error('Something went wrong', 'Error');
            }
        }
    );

}



//report member
function report_member(id) {
    $('.report_modal').modal('show');
    $('#member_id').val(id);
}

function submitReport() {
    $('#report-modal-form').submit();
}
</script>


@endsection