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
                            My Shortlist
                        </div>
                        <div class="body">
                            <div style="overflow: auto;">
                                <table class="table fold-table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Image</th>
                                            <th>Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        
                                        @foreach ($shortlists as $key => $shortlist)
                                        @if($shortlist->user != null)
                                        
                                        @php
                                            $base_url = config('app.url'); 
                                            $default_photo = ($shortlist->user->member && $shortlist->user->member->gender == '2') 
                                            ? $base_url . '/default_images/female.png' 
                                            : $base_url . '/default_images/male.png';
                                            
                                            $profile_photo = $shortlist && $shortlist->user->photo 
                                                            ? $base_url . '/profile_images/' . $shortlist->user->photo 
                                                            : $default_photo;
                                        @endphp
                                        
                                        
                                        <tr class="view" id="shortlisted_member_{{ $shortlist->user_id }}">
                                            <td class="d-flex align-items-center pl-4"><span>{{ $key+1 }}</span></td>
                                            <td>
                                                <div class="table-img-box ">
                                                    <img src="{{ $profile_photo }}" alt="">
                                                </div>
                                            </td>
                                            <td>{{ $shortlist->user->name }}</td>
                                        </tr>
                                        <tr class="fold" id="shortlisted_member_view_{{ $shortlist->user_id }}">
                                            <td colspan="7" style="border-top: none;">
                                                <div class="fold-content">
                                                    <table class="w-100">
                                                        <tbody>
                                                            <tr>
                                                                <td>Age</td>
                                                                <td>{{ \Carbon\Carbon::parse($shortlist->user->member->birthday)->age }}</td>
                                                            </tr>
                                                            
                                                            @php
                                                                $spiritual_background = \App\Models\SpiritualBackground::where('user_id', $shortlist->user->id)->first();
                                                                $religion = $spiritual_background->religion_id ?? "";
                                                                $caste = $spiritual_background->caste_id ?? "";
                                                                $sub_caste = $spiritual_background->sub_caste_id ?? "";
                                                            
                                                                $religion_name = \App\Models\Religion::find($religion)->name ?? '-';
                                                                $caste_name = \App\Models\Caste::find($caste)->name ?? '-';
                                                                $sub_caste_name = \App\Models\SubCaste::find($sub_caste)->name ?? '-';
                                                            @endphp
                                                            
                                                            <tr>
                                                                <td>Religion</td>
                                                                <td>
                                                                    {{ $religion_name }}
                                                                </td>
                                                            </tr>
                                                            
                                                            @php
                                                                $permanent_address = \App\Models\Address::where('type', 'permanent')->where('user_id', $shortlist->user->id)->first();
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
                                                            
                                                            <tr>
                                                                <td>Location</td>
                                                                <td>
                                                                    {{ $permanent_city ? $permanent_city->name : '-' }} , {{ $permanent_state ? $permanent_state->name : '-' }} , {{ $permanent_country ? $permanent_country->name : '-' }}
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>Options</td>
                                                                <td>
                                                                    <div class="d-flex justify-content-end">
                                                                        <div class="btn-group text-right">
                                                                            
                                                                            @php
                                                                                $expressed_interest = \App\Models\ExpressInterest::where('user_id', $shortlist->user_id)->where('interested_by',Auth::user()->id)->first();
                                                                                $received_expressed_interest = \App\Models\ExpressInterest::where('user_id', Auth::user()->id)
                                                                                                                ->where('interested_by', $shortlist->user_id)
                                                                                                                ->first();
                                                                                
                                                                                $auth_user          = \App\Models\User::find(auth()->user()->id);
                                                                            @endphp
                                                                            
                                                                            @if(empty($expressed_interest) && empty($received_expressed_interest))
                                                                            <a onclick="express_interest({{ $shortlist->user_id }}, '{{ $auth_user->member->package_validity }}', {{ $auth_user->member->remaining_interest }})" id="interest_a_id_{{$shortlist->user_id}}" class="btn success-btn mr-2" title="Express Interest">
                                                                                <i class="bi bi-heart"></i>
                                                                            </a>
                                                                            @elseif($received_expressed_interest)
                                                                                @if($received_expressed_interest->status == 0)
                                                                                  <a href="{{ route('interest_requests') }}" class="btn success-btn mr-2" title="Response to Interest">
                                                                                    <i class="bi bi-heart"></i>
                                                                                  </a>
                                                                                @else
                                                                                  <a class="btn success-btn mr-2" title="You Accepted Interest of This Member">
                                                                                    <i class="bi bi-heart"></i>
                                                                                  </a>
                                                                                @endif
                                                                            @else
                                                                            <a class="btn success-btn mr-2" title="Interest Expressed">
                                                                                <i class="bi bi-heart"></i>
                                                                            </a>
                                                                            @endif
                                                                            
                                                                            <a onclick="remove_shortlist({{ $shortlist->user_id }})" class="btn close-btn" title="Remove">
                                                                                <i class="bi bi-trash"></i>
                                                                            </a>
                                                                            
                                                                        </div>
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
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
</section>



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

//shortlist
function remove_shortlist(id) {
  $.post('{{ route('member.remove_from_shortlist') }}',
    {
      _token: '{{ csrf_token() }}',
      id: id
    },
    function (data) {
      if (data == 1) {
        $("#shortlisted_member_"+id).hide();
        $("#shortlisted_member_view_"+id).hide();
        toastr.success('You Have Removed This Member From Shortlist.', 'Success');
      }
      else {
        toastr.error('Something went wrong', 'Error');
      }
    }
  );
}


//interest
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
  $("#interest_a_id_"+id).removeAttr("onclick");
  $.post('{{ route('express-interest.store') }}',
    {
      _token: '{{ csrf_token() }}',
      id: id
    },
    function (data) {
      if (data) {
        // $("#interest_a_id_"+id).attr("class","btn btn-soft-success btn-icon btn-circle btn-sm");
        $("#interest_a_id_"+id).attr("title","Interest Expressed");
        toastr.success('Interest Expressed Sucessfully.', 'Success');
      }
      else {
          toastr.error('Something went wrong', 'Error');
      }
    }
  );
}
</script>

<script>
    $(function(){
  $(".fold-table tr.view").on("click", function(){
    $(this).toggleClass("open").next(".fold").toggleClass("open");
  });
});
</script>


@endsection