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
    height:100%;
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
        <div class="row">

            <div class="col-lg-3 sidebarss-stic">
                @include('frontend.inc.sidebar')
                
                
                @php
                    $marital_statuses   = \App\Models\MaritalStatus::all();
                    $degree             = \App\Models\Degree::all();
                @endphp

            </div>
            <div class="col-lg-6">
                <div class="team-matches">
                    <div class="row ">
                        @if($users)
                            @foreach($users as $key=>$value)
                            
                            @php 
                                $member = \App\Models\User::find($value->id); 
                            @endphp
                            
                            @php
                                $base_url = config('app.url'); 
                                $default_photo = ($member->member && $member->member->gender == '2') 
                                ? $base_url . '/default_images/female.png' 
                                : $base_url . '/default_images/male.png';
                                
                                $profile_photo = $member && $member->photo 
                                                ? $base_url . '/profile_images/' . $member->photo 
                                                : $default_photo;
                            @endphp
                            
                            <div class="col-lg-12 pl-1 pr-1" id="block_id_{{ $member->id }}">
                                <div class="team-block-inner-one">
                                    <div class="row">
                                        <div class="col-lg-4 p-0">
                                            
                                        <figure class="image-box">
                                            @if($member->member->marital_status_id != '' && $member->member->marital_status_id !=null)
                                                @if($member->member->marital_status_id != 1)
                                                    <div class="wrap">
                                                        <span class="ribbon6">{{ $marital_statuses->firstWhere('id', $member->member->marital_status_id)?->name ?? '-' }}</span>
                                                    </div>
                                                @endif
                                            @endif
                                            <a href="{{ route('member_profile',$member->id) }}"><img src="{{ $profile_photo }}" alt=""></a>
                                        </figure>
                                        </div>
                                        <div class="col-lg-8">
                                             <div class="inner-box">
                                        <div class="lower-content">
    
                                            <h2 class="fnt-dm"><a href="{{ route('member_profile',$member->id) }}">{{ $value->name }}</a> <small>(Member Id : <span>{{ $member->user_unique_id }}</span>)</small><span class="verify-member"><i class="bi bi-check2-circle"></i>Verified Member</span></h2>
                                            <ul class="desc-list">
                                                <li><span class="desc-title">Age</span><span class="designation fnt-dm">{{ \Carbon\Carbon::parse($member->member->birthday)->age }} years</span></li>
                                                <li><span class="desc-title">Marital Status</span><span class="designation fnt-dm">{{ $marital_statuses->firstWhere('id', $member->member->marital_status_id)?->name ?? '-' }}</span></li>
                                                <li><span class="desc-title">Education</span><span class="designation fnt-dm">{{ $degree->firstWhere('degree_id', optional($member->education)->degree)?->degree_name ?? '-' }}</span></li>
                                                
                                                
                                                @php
                                                    $permanent_address = \App\Models\Address::where('type', 'permanent')->where('user_id', $member->id)->first();
                                                    $permanent_country_id = $permanent_address->country_id ?? "";
                                                    $permanent_state_id = $permanent_address->state_id ?? "";
                                                    $permanent_city_id = $permanent_address->city_id ?? "";
                                                    $permanent_location_id = $permanent_address->location_id ?? "";
                                                    $permanent_pincode = $permanent_address->pincode ?? "";
                                                
                                                    $permanent_country = \App\Models\Country::find($permanent_country_id);
                                                    $permanent_state = \App\Models\State::find($permanent_state_id);
                                                    $permanent_city = \App\Models\City::find($permanent_city_id);
                                                    $permanent_location = \App\Models\Location::find($permanent_location_id);
                                                @endphp
                                                
                                                
                                                @php
                                                    $interest_class = 'text-primary';
                                                    $do_expressed_interest = \App\Models\ExpressInterest::where('user_id', $member->id)
                                                    ->where('interested_by', Auth::user()->id)
                                                    ->first();
                                                    
                                                    
                                                    $received_expressed_interest = \App\Models\ExpressInterest::where('user_id', Auth::user()->id)
                                                    ->where('interested_by', $member->id)
                                                    ->first();
                                                    
                                                    
                                                    if (empty($do_expressed_interest) && empty($received_expressed_interest)) {
                                                    $interest_onclick = 1;
                                                    $interest_text = 'Interest';
                                                    $interest_class = 'text-dark';
                                                    } 
                                                    elseif (!empty($received_expressed_interest)) 
                                                    {
                                                    $interest_onclick = 'do_response';
                                                    $interest_text = $received_expressed_interest->status == 0 ? 'Response to Interest' : 'You Accepted Interest';
                                                    } 
                                                    else 
                                                    {
                                                    $interest_onclick = 0;
                                                    $interest_text = $do_expressed_interest->status == 0 ? 'Interest Expressed' : 'Interest Accepted';
                                                    }
                                            @endphp
                                                
                                                
                                                <li><span class="desc-title">location</span><span class="designation fnt-dm">{{ $permanent_city ? $permanent_city->name : '-' }} , {{ $permanent_state ? $permanent_state->name : '-' }} , {{ $permanent_country ? $permanent_country->name : '-' }}</span></li>
                                            </ul>
                                        </div>
                                        <div class="user-icons mobile-view">
                                           <ul id="v-pills-tab1" role="tablist">
                                            <li> <a class="nav-link active" href="{{ route('member_profile',$member->id) }}"><div><i class="bi bi-person"></i> </div><div>Full Profile</div> </a></li>
                                            <li>
                                                <a class="nav-link {{ $interest_class }}" id="interest_a_id_{{ $member->id }}"
                                                    @if ($interest_onclick == 1) onclick="express_interest({{ $member->id }})" 
                                                    @elseif($interest_onclick == 'do_response') href="{{ route('interest_requests') }}" 
                                                    @endif>
                                                    <div>
                                                        <i class="bi bi-heart"></i>
                                                    </div>
                                                    <div id="interest_id_{{ $member->id }}">{{ $interest_text }}</div>
                                                </a>
                                            </li>
                                            
                                            @php
                                                $shortlist = \App\Models\Shortlist::where('user_id', $member->id)
                                                    ->where('shortlisted_by', Auth::user()->id)
                                                    ->first();
                                                if (empty($shortlist)) {
                                                    $shortlist_onclick = 1;
                                                    $shortlist_text = 'Shortlist';
                                                    $shortlist_class = 'text-dark';
                                                } else {
                                                    $shortlist_onclick = 0;
                                                    $shortlist_text = 'Shortlisted';
                                                    $shortlist_class = 'text-primary';
                                                }
                                            @endphp
                                            
                                            
                                            <li>
                                                <a id="shortlist_a_id_{{ $member->id }}"
                                                    @if($shortlist_onclick == 1) 
                                                        onclick="do_shortlist({{ $member->id }})"
                                                    @else
                                                        onclick="remove_shortlist({{ $member->id }})" @endif
                                                    class="nav-link {{ $shortlist_class }}">
                                                    <div><i class="bi bi-list-check"></i></div>
                                                    <div id="shortlist_id_{{ $member->id }}">{{ $shortlist_text }}</div>
                                                </a>
                                            </li>
                                            
                                            @php
                                                $profile_reported = \App\Models\ReportedUser::where('user_id', $member->id)
                                                    ->where('reported_by', Auth::user()->id)
                                                    ->first();
                                                if (empty($profile_reported)) {
                                                    $report_onclick = 1;
                                                    $report_text = 'Report';
                                                    $report_class = 'text-dark';
                                                } else {
                                                    $report_onclick = 0;
                                                    $report_text = 'Reported';
                                                    $report_class = 'text-primary';
                                                }
                                            @endphp
                                            
                                            <li>
                                                <a class="nav-link" onclick="ignore_member({{ $member->id }})">
                                                    <div><i class="bi bi-ban"></i></div>
                                                    <div>Ignore</div>
                                                </a>
                                            </li>
                                            
                                            <li> 
                                                <a class="nav-link {{ $report_class }}" id="report_a_id_{{ $member->id }}" 
                                                    @if ($report_onclick == 1) 
                                                        onclick="report_member({{ $member->id }})" 
                                                    @endif>
                                                   <div><i class="bi bi-exclamation-circle"></i></div>
                                                   <div>{{ $report_text }}</div>
                                                </a>
                                            </li>
                                            
                                           </ul>
                                        </div>
                                        
                                    </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @endforeach
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-3 sidebarss-stic">
                
                 <!--Advanced search start-->
                     <style>
                        .advanced-search .search-title{
                                font-size: 20px;
                        line-height: 30px;
                        font-weight: 500;
                        color: #000;
                        margin-bottom: 20px;
                        padding-bottom: 9px;
                        }
                        .advanced-search .search-title:after {
                        position: absolute;
                        content: '';
                        background: #f9f9f9;
                        width: 3px;
                        height: 2px;
                        left: 36px;
                        bottom: 0px;
                    }
                    .advanced-search .search-title:before {
                        position: absolute;
                        content: '';
                        background: linear-gradient(111.43deg, #29abe2 -1.4%, #00425E 91.89%);
                        width: 45px;
                        height: 2px;
                        left: 0px;
                        bottom: 0px;
                        -webkit-mask-image: linear-gradient(-75deg, rgba(244,55,55,0.6) 50%, #f43737 50%, rgba(0,0,0,1) 70%);
                        -webkit-mask-size: 200%;
                        animation: shine 2s infinite;
                    }
                    .form-select{
                    
                    }
                    </style>
                    
                    <div class="side-1s dis-n advanced-search">
                        <div class="side-boxe bg-clr-fff side-main-bxxx">
                            <h5 class="search-title">Search</h5>
                            <form action="{{ route('member.listing') }}" method="get" class="default-form"> 
                                <div class="row">                                      
                                    <div class="col-lg-6 col-md-12 col-sm-12 column">
                                        <div class="form-group">
                                            <label>Age From</label><br>
                                            <input type="number" name="age_from" value="{{ $age_from }}" class="form-control">
                                        </div>    
                                    </div>
                                     <div class="col-lg-6 col-md-12 col-sm-12 column">
                                        <div class="form-group">
                                            <label>to</label><br>
                                           <input type="number" name="age_to" value="{{ $age_to }}" class="form-control">
                                        </div>
                                    </div>
                                     <div class="col-lg-12 col-md-12 col-sm-12 column">
                                        <div class="form-group">
                                            <label>Member Id</label><br>
                                           <input type="text" name="member_code" value="{{ $member_code }}" class="form-control">
                                        </div>
                                    </div>
                                     <div class="col-lg-12 col-md-12 col-sm-12 column">
                                        <div class="form-group">
                                            <label>Maritial Status</label><br>
                                            <select name="marital_status" class="form-control" data-live-search="true">
                                                <option value="">Select One</option>
                                                @foreach ($marital_statuses as $marital_status)
                                                    <option value="{{$marital_status->id}}" @if($matital_status == $marital_status->id) selected @endif >{{$marital_status->name}}</option>
                                                @endforeach          
                                            </select>
                                            
                                        </div>
                                    </div>
                                    <div class="col-lg-9">
                                         <div class="text-right">
                                            <button type="submit" class="btn btn-welcome">Search</button>
                                         </div>
                                    </div>
                                    <div class="col-lg-10 mt-2">
                                         <div class="text-right">
                                            <a style="text-decoration: underline;color: #164f60;">Go to advanced search</a>
                                         </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                 <!--Advanced search end-->
                 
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


<script>

// interest
function express_interest(id)
{
    $('.confirm_modal').modal('show');
    $("#confirm_modal_title").html("Confirm Express Interest");
    $("#confirm_modal_content").html("<p class='fs-14'>Are you sure confirm to interest this member?</p>");
    $("#confirm_button").attr("onclick","do_express_interest("+id+")");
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