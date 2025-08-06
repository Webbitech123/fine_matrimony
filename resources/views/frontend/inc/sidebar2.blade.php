
@php
    $profileCompletion = app('App\Http\Controllers\frontend\MemberController')->calculateProfileCompletion(Auth::id());
@endphp

<div class="side-off dis-tab-n">
    <div class="side-off-1">
        <h3>{{ $profileCompletion }} <span>%</span></h3>
        <h5>{{ $profileCompletion < 100 ? 'Need to Complete' : 'Profile Completed' }}</h5>
        <p>Enhance Your Chances Of Getting Feedback To Your Profile.</p>
        @if($profileCompletion < 100)
            <div class="marg-btm-20">
                <a href="{{ route('user.dashboard') }}">Complete Now</a>
            </div>
        @endif
    </div>
</div>



<style>
    .badge-img{
        text-align: center;
        margin-bottom: 20px;
    }
    .badge-img img{
       width: 150px;
    }
    .exper-title{
        font-weight: 600;
    font-family: "DM Sans", sans-serif !important;
    color: #000;
    margin-bottom: 5px;
    }
    .exper-text{
    color: #29abe2;
    font-size: 14px;
    margin-bottom: 10px;
    font-family: "DM Sans", sans-serif !important;
}
</style>

@php 
    $current_package = App\Models\Member::where('user_id',auth()->user()->id)->first(); 
    $package = App\Models\Package::where('id',$current_package->current_package_id)->first(); 
@endphp

<div class="preminum-benefits">
    <div class="header">
        Current Package
    </div>
    <div class="preminum-set">
        <div class="badge-img">
            <img src="{{ url('package_image/'.$package->image) }}" alt="">
        </div>
        <h3>{{ $package->name }}</h3>
        <ul class="preminum-set-list marg-btm-20">
            
            <li>{{ $package->contact_view }} Contact View</li>
            
            <li>{{ $package->daily_contact_view }} Daily Contact View</li>
            
            <li>{{ $package->express_interest }} Express Interest</li>
            
            <li>{{ $package->horoscope_view }} Horoscope View</li>
            
            <li>{{ $package->gallery_image_view }} Gallery Image View</li>
            
            <li>{{ $package->validity }} Validity Days</li>
            
            @if($package->auto_profile_match == 1)
            <li class="check">Show Auto Profile Match</li>
            @else
            <li class="uncheck">Show Auto Profile Match</li>
            @endif
            
            
        </ul>

        <h6 class="exper-title">Package expiry date: </h6>
        <p class="exper-text marg-btm-20">{{ \Carbon\Carbon::parse($current_package->package_validity)->format('d F Y') ?? '' }}</p>
        <div class="text-center marg-btm-20">
            <a href="{{ route('packages') }}">Upgrade Now </a>
        </div>
    </div>
</div>
</div>
</div>