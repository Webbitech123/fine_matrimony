@extends('frontend.app.layout')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@9/swiper-bundle.min.css" />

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

    .team-matches .team-block-inner-one {
        margin-bottom: 15px;
        position: relative;
        overflow: hidden;
        z-index: 1;
        background: #fff;
        border-radius: 10px;
    }

    .team-matches .team-block-inner-one .image-box {
        width: 100%;
        height: 200px;
    }

    .team-matches .team-block-inner-one .image-box {
        width: 100%;
        height: 265px;
    }

    .team-matches .team-block-inner-one .image-box img {
        width: 100%;
        height: 135%;
        object-fit: cover;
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

    .team-matches .team-block-inner-one:hover .shape-small i {
        position: absolute;
        right: 10px;
        /* z-index: 99999; */
        bottom: 10px;
        font-size: 16px;
        color: #fff;
    }

    .team-block-inner-one .inner-box {
        position: relative;
        background: #fff;
        /*  padding: 25px;*/
        /*  text-align: center;*/
        border-top-right-radius: 200px;
        border-top-left-radius: 200px;
        border-bottom-left-radius: 15px;
        border-bottom-right-radius: 15px;
    }

    .team-block-inner-one .inner-box .image-box {
        position: relative;
        /*background: #4527a4;
  border-radius: 50%;*/
        overflow: hidden;
        object-position: top;
        aspect-ratio: 1;
        border-top-right-radius: 15px;
        border-top-left-radius: 15px;
    }

    .team-block-inner-one .inner-box .image-box img {
        width: 100%;
        /*  border-radius: 50%;*/
        transition: all 500ms ease;
    }

    .team-block-inner-one:hover .inner-box .image-box img {
        transform: scale(1.1);
    }

    .team-block-inner-one .inner-box .lower-content {
        position: relative;
        padding: 15px;

    }

    .team-block-inner-one .inner-box .lower-content h2 {
        position: relative;
        display: block;
        font-size: 20px;
        line-height: 20px;
        font-weight: 600;
        color: #222;
        /* text-transform: uppercase; */
        margin-bottom: 10px;

    }

    .team-block-inner-one .inner-box .lower-content ul {}

    .team-block-inner-one .inner-box .desc-list li {
        font-size: 13px;
        color: #000;
    }

    .desc-title {
        color: #29abe2;
        margin-right: 20px;
    }

    .team-block-inner-one .inner-box .lower-content h2 a span {
        font-size: 11px;
    }

    .team-block-inner-one .inner-box .lower-content h2 a {
        display: inline-block;
        color: #222;
    }

    .team-block-inner-one .inner-box .lower-content h2 small {
        font-size: 14px;
    }

    .team-block-inner-one .inner-box .lower-content h2 small span {
        color: #29abe2;
    }

    .team-block-inner-one .inner-box .lower-content h2 a:hover {
        color: #ed1e79;
    }

    .team-block-inner-one .inner-box .lower-content .designation {
        position: relative;
        font-size: 13px;
    }

    .team-block-inner-one .inner-box .lower-content .icon-1 {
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

    .team-block-inner-one .inner-box .lower-content .icon-2 {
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

    .mySwiper .swiper-wrapper img {
        border-radius: 10px;

    }
</style>

<section class="padd-both-50" style="background: rgba(243, 243, 243, 1);">
    
    @php
    
        $my_interests      = DB::table('express_interests')
                            ->orderBy('id', 'desc')
                            ->where('interested_by', Auth::user()->id)
                            ->where('status', '1')
                            ->join('users', 'express_interests.user_id', '=', 'users.id')
                            ->select('express_interests.id')
                            ->distinct()->count();
                            
        $pending_interests = DB::table('express_interests')
                            ->orderBy('id', 'desc')
                            ->where('interested_by', Auth::user()->id)
                            ->where('status', '0')
                            ->join('users', 'express_interests.user_id', '=', 'users.id')
                            ->select('express_interests.id')
                            ->distinct()->count();
                            
        $interests_request = App\Models\ExpressInterest::where('user_id', Auth::user()->id)->count();
        
        
        
        
        $my_shortlists     = App\Models\Shortlist::where('shortlisted_by', Auth::user()->id)
                                ->WhereNotIn("user_id", function ($query){
                                    $query->select('user_id')
                                        ->from('ignored_users')
                                        ->where('ignored_by',Auth::user()->id)->orWhere('user_id', Auth::user()->id);})
                                ->WhereNotIn("user_id", function ($query){
                                    $query->select('ignored_by')
                                        ->from('ignored_users')
                                        ->where('ignored_by',Auth::user()->id)->orWhere('user_id', Auth::user()->id);})
                                ->count();
                                  
        $other_shortlists  = App\Models\Shortlist::where('user_id', Auth::user()->id)
                                ->whereNotIn("shortlisted_by", function ($query) {
                                    $query->select('user_id')
                                        ->from('ignored_users')
                                        ->where('ignored_by', Auth::user()->id)
                                        ->orWhere('user_id', Auth::user()->id);
                                })
                                ->whereNotIn("shortlisted_by", function ($query) {
                                    $query->select('ignored_by')
                                        ->from('ignored_users')
                                        ->where('ignored_by', Auth::user()->id)
                                        ->orWhere('user_id', Auth::user()->id);
                                })
                                ->select(['shortlisted_by as user_id', 'user_id as shortlisted_by']) 
                                ->leftJoin('users', 'users.id', '=', 'shortlists.shortlisted_by')
                                ->where(function ($query) {
                                    $query->whereNull('users.deleted_at')
                                        ->orWhere('users.deleted_at', '');
                                })
                                ->count();
                                
                                
        $my_viewed_profiles      = DB::table('view_profiles')
                                    ->orderBy('id', 'desc')
                                    ->where('viewed_by', Auth::user()->id)
                                    ->join('users', 'view_profiles.user_id', '=', 'users.id')
                                    ->select('view_profiles.id')
                                    ->distinct()->count();
                            
        $others_viewed_profiles = App\Models\ViewProfile::where('user_id', Auth::user()->id)->count();
                         
                                
                             
                                
        $my_liked_profiles      = DB::table('liked_profiles')
                                    ->orderBy('id', 'desc')
                                    ->where('liked_by', Auth::user()->id)
                                    ->join('users', 'liked_profiles.user_id', '=', 'users.id')
                                    ->select('liked_profiles.id')
                                    ->distinct()->count();
                            
        $others_liked_profiles  = App\Models\LikedProfile::where('user_id', Auth::user()->id)->count();
                              
    
    @endphp

    <div class="container cont">  
        <div class="maintab">
            <!-- Tab headers --> 
            <div class="row"> 
            
                 <div class="col-lg-3">
                    <div class="activity-sidebar">
                        <div class="mb-4 act-sidebarmenu">
                            <h5>Interest</h5>
                            <ul>
                                <li><a href="{{ route('user.main.activities', ['interest', 'all']) }}">All <span>({{ $pending_interests + $my_interests + $interests_request }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['interest', 'pending']) }}">Pending<span>({{ $pending_interests }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['interest', 'by-me']) }}">By Me<span>({{ $my_interests }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['interest', 'by-others']) }}">By Others<span>({{ $interests_request }})</span></a></li>
                            </ul>
                        </div>
                        <div class="mb-4 act-sidebarmenu">
                            <h5>Shortlist</h5>
                            <ul>
                                <li><a href="{{ route('user.main.activities', ['shortlist', 'all']) }}">All <span>({{ $my_shortlists + $other_shortlists }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['shortlist', 'by-me']) }}">By Me<span>({{ $my_shortlists }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['shortlist', 'by-others']) }}">By Others<span>({{ $other_shortlists }})</span></a></li>
                            </ul>
                        </div> 
                        <div class="mb-4 act-sidebarmenu">
                            <h5>Profile View</h5>
                            <ul>
                                <li><a href="{{ route('user.main.activities', ['profile-view', 'all']) }}">All <span>({{ $my_viewed_profiles + $others_viewed_profiles }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['profile-view', 'by-me']) }}">By Me<span>({{ $my_viewed_profiles }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['profile-view', 'by-others']) }}">By Others<span>({{ $others_viewed_profiles }})</span></a></li>
                            </ul>
                        </div>
                        <div class="mb-4 act-sidebarmenu">
                            <h5>Liked Profiles</h5>
                            <ul>
                                <li><a href="{{ route('user.main.activities', ['liked-profiles', 'all']) }}">All <span>({{ $my_liked_profiles + $others_liked_profiles }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['liked-profiles', 'by-me']) }}">By Me<span>({{ $my_liked_profiles }})</span></a></li>
                                <li><a href="{{ route('user.main.activities', ['liked-profiles', 'by-others']) }}">By Others<span>({{ $others_liked_profiles }})</span></a></li>
                            </ul>
                        </div> 
                    </div> 
                </div>
                
                <div class="col-lg-9">
                        <div class="team-matches">
                            <div class="row ">
                                @if($data)
                                @foreach($data as $key=>$value)
                                    @php
                                        $member = \App\Models\User::find($value['id']);
                                        $auth_user = \App\Models\User::find(auth()->user()->id);
                                        $marital_statuses = \App\Models\MaritalStatus::all();
                                        $degree = \App\Models\Degree::all();
                                    @endphp
                                    
                                    @php
                                        $liked = App\Models\LikedProfile::where('user_id', $member->id)
                                                    ->where('liked_by', auth()->id())->exists();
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
                                                    <a href="{{ route('member_profile',$member->id) }}"><img src="{{ $value['photo'] }}" alt=""></a>
                                                </figure>
                                            </div>
                                            <div class="col-lg-8">
                                                <div class="inner-box">
                                                    <div class="lower-content">

                                                        <h2 class="fnt-dm"><a href="{{ route('member_profile',$member->id) }}">{{ $value['name'] }}</a> <small>(Member Id : <span>{{ $member->user_unique_id }}</span>)</small>@if($member->id_proof_status == 1)<span class="verify-member"><i class="bi bi-check2-circle"></i> Verified Member </span>@endif
                                                            <div class="detail-heart" style="position: absolute;right: 0; top:0;">
                                                                <i class="fa fa-heart like-icon" data-user-id="{{ $member->id }}" style="cursor: pointer; color:{{ $liked ? 'red' : '' }};"></i>
                                                                <p style="font-size:12px">Like</p>
                                                            </div>
                                                        </h2>
                                                        
                                                        
                                                        @if ($member->isOnline())
                                                            <span style="color:green;">● Online</span>
                                                        @else
                                                            @if($member->lastSeen()) <span>Last seen: {{ $member->lastSeen() }}</span> @endif
                                                        @endif

                                                        <br>
                                                        
                                                        
                                                        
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
                                                            
                                                                if (empty($do_expressed_interest) && empty($received_expressed_interest)) 
                                                                {
                                                                    $interest_onclick = 1;
                                                                    $interest_text = 'Interest';
                                                                    $interest_class = 'text-dark';
                                                                    $message_modal_type = 'express_first';
                                                                }
                                                                elseif (!empty($received_expressed_interest)) 
                                                                {
                                                                    $interest_onclick = 'do_response';
                                                                    if ($received_expressed_interest->status == 0) {
                                                                        $interest_text = 'Response to Interest';
                                                                        $message_modal_type = 'response_needed';
                                                                    } else {
                                                                        $interest_text = 'You Accepted Interest';
                                                                        $message_modal_type = 'go_to_message';
                                                                    }
                                                                }
                                                                else 
                                                                {
                                                                    $interest_onclick = 0;
                                                                    if ($do_expressed_interest->status == 0) {
                                                                        $interest_text = 'Interest Expressed';
                                                                        $message_modal_type = 'waiting_response';
                                                                    } else {
                                                                        $interest_text = 'Interest Accepted';
                                                                        $message_modal_type = 'go_to_message';
                                                                    }
                                                                }
                                                            @endphp


                                                            <li><span class="desc-title">location</span><span class="designation fnt-dm">{{ $permanent_city ? $permanent_city->name : '-' }} , {{ $permanent_state ? $permanent_state->name : '-' }} , {{ $permanent_country ? $permanent_country->name : '-' }}</span></li>
                                                        </ul>
                                                    </div>
                                                    <div class="user-icons mobile-view">
                                                        <ul id="v-pills-tab1" role="tablist">
                                                            <li> <a class="nav-link active" href="{{ route('member_profile',$member->id) }}">
                                                                    <div><i class="bi bi-person"></i> </div>
                                                                    <div>Full Profile</div>
                                                                </a></li>
                                                            <li>
                                                                <a class="nav-link {{ $interest_class }}" id="interest_a_id_{{ $member->id }}"
                                                                    @if ($interest_onclick==1) onclick="express_interest({{ $member->id }}, '{{ $auth_user->member->package_validity }}', {{ $auth_user->member->remaining_interest }})"
                                                                    @elseif($interest_onclick=='do_response' ) href="{{ route('interest_requests') }}"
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
                                                                    @if($shortlist_onclick==1)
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
                                                                    @if ($report_onclick==1)
                                                                    onclick="report_member({{ $member->id }})"
                                                                    @endif>
                                                                    <div><i class="bi bi-exclamation-circle"></i></div>
                                                                    <div>{{ $report_text }}</div>
                                                                </a>
                                                            </li>

                                                        </ul>
                                                    </div>
                                                    
                                                    
                                                    @php
                                                    
                                                        $viewExists = App\Models\ViewContact::where('viewed_by', auth()->id())
                                                                                  ->where('user_id', $member->id)
                                                                                  ->exists();
                                                    @endphp

                                                    
                                                    
                                                    <div class="contact-dev my-3 pl-4">
                                                        <div class="row ">
                                                            <a class="btn btn-send-msg" onclick="handleSendMessage('{{ $message_modal_type }}', {{ $member->id }})">
                                                                <i class="fa fa-comments mr-1"></i> Send Message
                                                            </a>
                                                            @if($viewExists)
                                                                <a href="javascript:void(0);"
                                                                   class="btn btn-call-now"
                                                                   data-toggle="modal"
                                                                   data-target="#callConfirmModal"
                                                                   data-phone="{{ $member->phone }}"
                                                                   data-member-id="{{ $member->id }}">
                                                                   <i class="fa fa-phone mr-1"></i>Call Now
                                                                </a>
                                                            @else
                                                                <a href="{{ route('member_profile', $member->id) }}" class="btn btn-call-now">
                                                                   <i class="fa fa-phone mr-1"></i>Call Now
                                                                </a>
                                                            @endif
                                                        </div>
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
                
            </div>
             
        </div>
    </div>

</section>
<!-- Fullscreen Popup -->



<div class="modal fade" id="callConfirmModal" tabindex="-1" role="dialog" aria-labelledby="callConfirmModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Call</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to call this member?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <a href="#" class="btn btn-primary" id="confirmCallBtn">Call Now</a>
      </div>
    </div>
  </div>
</div>





<!-- 1. When user needs to express interest first -->
<div class="modal fade" id="expressFirstModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Express Interest First</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>You haven't expressed interest in this user yet. Would you like to express interest now?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="express_interest({{ $member->id }}, '{{ $auth_user->member->package_validity }}', {{ $auth_user->member->remaining_interest }})">Express Interest</button>
            </div>
        </div>
    </div>
</div>

<!-- 2. When interest is expressed but waiting for response -->
<div class="modal fade" id="waitingResponseModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Waiting for Response</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>You've already expressed interest in this user. Please wait for their response.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<!-- 3. When response to interest is needed -->
<div class="modal fade" id="responseNeededModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Response Needed</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>This user has expressed interest in you. Please respond to their interest request before messaging.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Later</button>
                <a href="{{ route('interest_requests') }}" class="btn btn-primary">Respond to Interest</a>
            </div>
        </div>
    </div>
</div>

<!-- 4. When interest is accepted and can message -->
<div class="modal fade" id="goToMessageModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Start Messaging</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>You may now start a conversation with this user. Would you like to proceed?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <a href="{{ route('user.main.message') }}" class="btn btn-primary">Go to Messages</a>
            </div>
        </div>
    </div>
</div>


 
@include('frontend.modals.confirm_modal')
@include('frontend.modals.package_update_alert_modal')

<style>
    .toast.toast-success {
        background-color: #266f26 !important;
        opacity: 1 !important;
    }

    .toast.toast-error {
        background-color: #b50415 !important;
        opacity: 1 !important;
    }
</style>



<script>
       
       const items = document.querySelectorAll('.activity-sidebar ul li');

        // Make the first item active by default
        items[0].classList.add('active');       

        items.forEach((item) => {
          item.addEventListener('click', () => {
            // Remove 'active' class from all items
            items.forEach(i => i.classList.remove('active'));       

            // Add 'active' to the clicked item
            item.classList.add('active');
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
document.addEventListener('DOMContentLoaded', function () {
    let selectedPhone = '';
    let selectedMemberId = '';

    document.querySelectorAll('.btn-call-now[data-toggle="modal"]').forEach(button => {
        button.addEventListener('click', function () {
            selectedPhone = this.getAttribute('data-phone');
            selectedMemberId = this.getAttribute('data-member-id');
        });
    });

    document.getElementById('confirmCallBtn').addEventListener('click', function () {
        fetch("{{ route('store.contact.profile') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({
                member_id: selectedMemberId
            })
        }).then(response => response.json())
          .then(data => {
              // Optional: handle response
              window.location.href = `tel:${selectedPhone}`;
          });
    });
});
</script>




<script>
    function handleSendMessage(modalType, memberId) {
        switch(modalType) {
            case 'express_first':
                $('#expressFirstModal').modal('show');
                break;
            case 'waiting_response':
                $('#waitingResponseModal').modal('show');
                break;
            case 'response_needed':
                $('#responseNeededModal').modal('show');
                break;
            case 'go_to_message':
                $('#goToMessageModal').modal('show');
                break;
        }
    }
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



    
    
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.like-icon').forEach(function (icon) {
            icon.addEventListener('click', function () {
                const userId = this.dataset.userId;
                const iconElement = this;

                fetch("{{ route('profile.like') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({ user_id: userId }),
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'liked') {
                        iconElement.classList.remove('text-secondary');
                        iconElement.classList.add('text-danger');
                        toastr.success('Profile liked successfully!', 'Success');
                    } else {
                        iconElement.classList.remove('text-danger');
                        iconElement.classList.add('text-secondary');
                        toastr.success('Profile unliked!', 'Success');
                    }
                });
            });
        });
    });
</script>


@endsection