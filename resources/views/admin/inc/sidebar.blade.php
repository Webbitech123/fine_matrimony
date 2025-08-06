<!--sidebar wrapper -->
<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <img src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" class="logo-icon" alt="logo icon" style="width: 170px !important;margin-left: 5%;">
        </div>
     </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">

        @php
            use Illuminate\Support\Facades\DB;

            $staff = DB::table('staff')->where('user_id', auth()->user()->id)->first();

            if ($staff) {
                $role_permissions = DB::table('role_has_permissions')
                    ->where('role_id', $staff->role_id)
                    ->pluck('permission_id')
                    ->toArray();

                $permissions = DB::table('permissions')
                    ->whereIn('id', $role_permissions)
                    ->pluck('name')
                    ->toArray();
            } else {
                $permissions = [];
            }
        @endphp


        @if(in_array('admin_dashboard', $permissions))
        <li>
            <a href="{{ route('admin.dashboard') }}">
                <div class="parent-icon"><i class="bx bx-home-alt"></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        @endif



        @if(in_array('show_members', $permissions))
            <li>
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><i class='fadeIn animated bx bx-user-circle'></i></div>
                    <div class="menu-title">Users</div>
                </a>
                <ul>
                    <li><a href="{{ route('member.index', 0) }}"><i class='bx bx-radio-circle'></i>All Members</a></li>
                    <li><a href="{{ route('member.index', 1) }}"><i class='bx bx-radio-circle'></i>Free Members</a></li>
                    <li><a href="{{ route('member.index', 2) }}"><i class='bx bx-radio-circle'></i>Premium Members</a></li>
                    <li><a href="{{ route('member_bulk_add.index') }}"><i class='bx bx-radio-circle'></i>Bulk Member Add</a></li>
                    <!--<li><a href="{{ route('member.index', 2) }}"><i class='bx bx-radio-circle'></i>Deleted Members</a></li>-->
                    <li><a href="{{ route('reported_members', 'all') }}"><i class='bx bx-radio-circle'></i>Reported Members</a></li>
                </ul>
            </li>
        @endif




        <li>
            <a href="{{ route('unverified_members', 'all') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-user-x"></i>
                </div>
                <div class="menu-title">Unverified Profiles</div>
            </a>
        </li>


        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='fadeIn animated bx bx-list-plus'></i>
                </div>
                <div class="menu-title">Profile Attributes</div>
            </a>
            <ul>

                @if(in_array('show_countries', $permissions))
                <li> <a href="{{ route('countries.index') }}"><i class='bx bx-radio-circle'></i>Country</a>
                </li>
                @endif

                @if(in_array('show_states', $permissions))
                <li> <a href="{{ route('states.index') }}"><i class='bx bx-radio-circle'></i>State</a>
                </li>
                @endif

                @if(in_array('show_cities', $permissions))
                <li> <a href="{{ route('cities.index') }}"><i class='bx bx-radio-circle'></i>City</a>
                </li>
                @endif

                @if(in_array('show_cities', $permissions))
                <li> <a href="{{ route('locations.index') }}"><i class='bx bx-radio-circle'></i>Location</a>
                </li>
                @endif

                @if(in_array('show_religions', $permissions))
                <li> <a href="{{ route('religions.index') }}"><i class='bx bx-radio-circle'></i>Religion</a>
                </li>
                @endif

                @if(in_array('show_castes', $permissions))
                <li> <a href="{{ route('castes.index') }}"><i class='bx bx-radio-circle'></i>Caste</a>
                </li>
                @endif

                @if(in_array('show_sub_castes', $permissions))
                <li> <a href="{{ route('subcastes.index') }}"><i class='bx bx-radio-circle'></i>Sub-Caste</a>
                </li>
                @endif

                <!--@if(in_array('show_member_languages', $permissions))
                <li> <a href="{{ route('memberLanguages.index') }}"><i class='bx bx-radio-circle'></i>Member Language</a>
                </li>
                @endif-->

                @if(in_array('show_family_values', $permissions))
                <li> <a href="{{ route('familyValues.index') }}"><i class='bx bx-radio-circle'></i>Family Value</a>
                </li>
                @endif

                @if(in_array('show_family_status', $permissions))
                <li> <a href="{{ route('familyStatuses.index') }}"><i class='bx bx-radio-circle'></i>Family Status</a>
                </li>
                @endif

                @if(in_array('show_family_status', $permissions))
                <li> <a href="{{ route('familyTypes.index') }}"><i class='bx bx-radio-circle'></i>Family Type</a>
                </li>
                @endif

                <!--@if(in_array('show_marital_status', $permissions))
                <li> <a><i class='bx bx-radio-circle'></i>Marital Status</a>
                </li>
                @endif-->

            </ul>
        </li>


        @if(in_array('show_packages', $permissions))
        <li>
            <a href="{{ route('packages.index') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-shield-quarter"></i>
                </div>
                <div class="menu-title">Packages</div>
            </a>
        </li>
        @endif

        @if(in_array('show_package_payments', $permissions))
        <li>
            <a href="{{ route('package-payments.index') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-rupee"></i>
                </div>
                <div class="menu-title">Package Payments</div>
            </a>
        </li>
        @endif

        @if(in_array('show_happy_stories', $permissions))
        <li>
            <a href="{{ route('happy-stories.index') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-smile"></i>
                </div>
                <div class="menu-title">Happy Stories</div>
            </a>
        </li>
        @endif

        @if(in_array('show_contact_us_queries', $permissions))
        <li>
            <a href="{{ route('contact_us_queries') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-question-mark"></i>
                </div>
                <div class="menu-title">Contact Us Queries</div>
            </a>
        </li>
        @endif

        @if(in_array('show_staffs', $permissions))
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='fadeIn animated bx bx-user-pin'></i>
                </div>
                <div class="menu-title">Staffs</div>
            </a>
            <ul>
                <li> <a href="{{ route('staff.index') }}"><i class='bx bx-radio-circle'></i>All Staff</a>
                </li>
                <li> <a href="{{ route('add.staff') }}"><i class='bx bx-radio-circle'></i>Add Staff</a>
                </li>
                <li> <a href="{{ route('role.index') }}"><i class='bx bx-radio-circle'></i>Staff Role</a>
                </li>
            </ul>
        </li>
        @endif

        @if(in_array('show_staffs', $permissions))
        <li>
            <a href="{{ route('admin.report') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-file"></i>
                </div>
                <div class="menu-title">Report</div>
            </a>
        </li>
        @endif

        @if(in_array('header', $permissions))
        <li class="menu-label">Website</li>
        <li>
            <a href="{{ route('admin.header') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-home-smile"></i>
                </div>
                <div class="menu-title">Header</div>
            </a>
        </li>
        @endif

        @if(in_array('footer', $permissions))
        <li>
            <a href="{{ route('admin.footer') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-home-smile"></i>
                </div>
                <div class="menu-title">Footer</div>
            </a>
        </li>
        @endif

        {{-- @if(in_array('dashboard_settings', $permissions)) --}}
        <li>
            <a href="{{ route('dashboard_settings') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-home-smile"></i>
                </div>
                <div class="menu-title">Dashboard Settings</div>
            </a>
        </li>
        {{-- @endif --}}

        @if(in_array('show_all_pages', $permissions))
        <li>
            <a href="javascript:;" class="has-arrow">
                <div class="parent-icon"><i class='fadeIn animated bx bx-photo-album'></i>
                </div>
                <div class="menu-title">Pages</div>
            </a>
            <ul>
                <li> <a href="{{ route('admin.teams_conditions') }}"><i class='bx bx-radio-circle'></i>Terms And Conditions</a>
                </li>
                <li> <a href="{{ route('admin.privacy_policy') }}"><i class='bx bx-radio-circle'></i>Privacy Policy</a>
                </li>
            </ul>
        </li>
        @endif

        <li class="menu-label">General Settings</li>
        <li>
            <a href="{{ route('password.change') }}">
                <div class="parent-icon"><i class="fadeIn animated bx bx-comment-dots"></i>
                </div>
                <div class="menu-title">Change Password</div>
            </a>
        </li>

    </ul>
    <!--end navigation-->
</div>
<!--end sidebar wrapper -->
<!--start header -->
<header>
    <div class="topbar d-flex align-items-center">
        <nav class="navbar navbar-expand gap-3">
            <div class="mobile-toggle-menu"><i class='bx bx-menu'></i>
            </div>

              <!--<div class="search-bar d-lg-block d-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
                 <a href="avascript:;" class="btn d-flex align-items-center"><i class='bx bx-search'></i>Search</a>
              </div>-->

              <div class="top-menu ms-auto">
                <ul class="navbar-nav align-items-center gap-1">
                    <li class="nav-item mobile-search-icon d-flex d-lg-none" data-bs-toggle="modal" data-bs-target="#SearchModal">
                        <a class="nav-link" href="avascript:;"><i class='bx bx-search'></i>
                        </a>
                    </li>
                    {{-- <li class="nav-item dropdown dropdown-laungauge d-none d-sm-flex">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="avascript:;" data-bs-toggle="dropdown"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/02.png" width="22" alt="">
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/01.png" width="20" alt=""><span class="ms-2">English</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/02.png" width="20" alt=""><span class="ms-2">Catalan</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/03.png" width="20" alt=""><span class="ms-2">French</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/04.png" width="20" alt=""><span class="ms-2">Belize</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/05.png" width="20" alt=""><span class="ms-2">Colombia</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/06.png" width="20" alt=""><span class="ms-2">Spanish</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/07.png" width="20" alt=""><span class="ms-2">Georgian</span></a>
                            </li>
                            <li><a class="dropdown-item d-flex align-items-center py-2" href="javascript:;"><img src="<?php echo url(''); ?>/dashboard/assets/images/county/08.png" width="20" alt=""><span class="ms-2">Hindi</span></a>
                            </li>
                        </ul>
                    </li> --}}

                    <li class="nav-item dropdown dropdown-app d-none">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown" href="javascript:;"><i class='bx bx-grid-alt'></i></a>
                        <div class="dropdown-menu dropdown-menu-end p-0">
                            <div class="app-container p-2 my-2">
                              <div class="row gx-0 gy-2 row-cols-3 justify-content-center p-2">
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/slack.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Slack</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/behance.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Behance</p>
                                      </div>
                                      </div>
                                  </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                        <img src="<?php echo url(''); ?>/dashboard/assets/images/app/google-drive.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Dribble</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/outlook.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Outlook</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/github.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">GitHub</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/stack-overflow.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Stack</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/figma.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Stack</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/twitter.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Twitter</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/google-calendar.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Calendar</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/spotify.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Spotify</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/google-photos.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Photos</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/pinterest.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Photos</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/linkedin.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">linkedin</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/dribble.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Dribble</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/youtube.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">YouTube</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/google.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">News</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/envato.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Envato</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>
                                 <div class="col">
                                  <a href="javascript:;">
                                    <div class="app-box text-center">
                                      <div class="app-icon">
                                          <img src="<?php echo url(''); ?>/dashboard/assets/images/app/safari.png" width="30" alt="">
                                      </div>
                                      <div class="app-name">
                                          <p class="mb-0 mt-1">Safari</p>
                                      </div>
                                      </div>
                                    </a>
                                 </div>

                              </div><!--end row-->

                            </div>
                        </div>

                    </li>

                    @php

                    @endphp

                    <li class="nav-item dropdown dropdown-large">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative" href="#" data-bs-toggle="dropdown">
                            <span class="alert-count">
                            @if(auth()->id() != 1)
                                @php
                                    $notification_count = App\Models\Notification::where('user_type', 'staff')
                                        ->where('info_id', auth()->id())
                                        ->whereNull('read_at')
                                        ->count();
                                @endphp
                                {{ $notification_count ?? '0' }}
                            @endif

                            @if(auth()->id() == 1)
                                @php
                                    $admin_notification_count = App\Models\Notification::where('user_type', 'staff')
                                        ->where('is_admin', 1)
                                        ->whereNull('admin_read_at')
                                        ->where('is_admin', 1)
                                        ->count();
                                @endphp
                                {{ $admin_notification_count ?? '0' }}
                            @endif
                            </span>
                            <i class='bx bx-bell'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end @if((isset($admin_notification_count) && $admin_notification_count == 0) || (isset($notification_count) && $notification_count == 0)) d-none @endif">
                            <a href="javascript:;">
                                <div class="msg-header">
                                    <p class="msg-header-title">Notifications</p>
                                    <!--<p class="msg-header-badge">8 New</p>-->
                                </div>
                            </a>
                            <div class="header-notifications-list">
                                @if(auth()->id() != 1)
                                    @php
                                        $notification = App\Models\Notification::where('user_type', 'staff')
                                            ->where('info_id', auth()->id())
                                            ->whereNull('read_at')
                                            ->latest()->get();
                                    @endphp

                                    @if($notification)
                                        @foreach($notification as $key=>$value)

                                            @php
                                                $member = App\Models\User::where('id', $value->notifiable_by)->first();
                                                $base_url = config('app.url');

                                                if ($member) {
                                                    $default_photo = ($member->member && $member->member->gender == '2')
                                                        ? $base_url . '/default_images/female.png'
                                                        : $base_url . '/default_images/male.png';

                                                    $profile_photo = $member->photo
                                                        ? $base_url . '/profile_images/' . $member->photo
                                                        : $default_photo;
                                                } else {
                                                    $default_photo = $base_url . '/default_images/male.png';
                                                    $profile_photo = $default_photo;
                                                }
                                            @endphp


                                            <a class="dropdown-item">
                                                <div class="d-flex align-items-center">
                                                    <div class="user-online">
                                                        <img src="{{ $profile_photo }}" class="msg-avatar" alt="user">
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="msg-name">{{ $value->type }}<span class="msg-time float-end">{{ $value->created_at->diffForHumans() }}</span></h6>
                                                        <p class="msg-info" style="text-wrap: auto;">{{ $value->message }}</p>
                                                    </div>
                                                </div>
                                            </a>

                                        @endforeach
                                    @endif

                                @endif

                                @if(auth()->id() == 1)
                                    @php
                                        $admin_notification = App\Models\Notification::where('user_type', 'staff')
                                            ->whereNull('admin_read_at')
                                            ->where('is_admin', 1)
                                            ->latest()->get();
                                    @endphp

                                    @if($admin_notification)
                                        @foreach($admin_notification as $key=>$value)

                                            @php
                                                $member = App\Models\User::find($value->notifiable_by);
                                                $base_url = config('app.url');

                                                $isFemale = $member && $member->member && $member->member->gender == '2';

                                                $default_photo = $isFemale
                                                    ? $base_url . '/default_images/female.png'
                                                    : $base_url . '/default_images/male.png';

                                                $profile_photo = $member && $member->photo
                                                    ? $base_url . '/profile_images/' . $member->photo
                                                    : $default_photo;
                                            @endphp


                                            <a class="dropdown-item">
                                                <div class="d-flex align-items-center">
                                                    <div class="user-online">
                                                        <img src="{{ $profile_photo }}" class="msg-avatar" alt="user">
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <h6 class="msg-name">{{ $value->type }}<span class="msg-time float-end">{{ $value->created_at->diffForHumans() }}</span></h6>
                                                        <p class="msg-info" style="text-wrap: auto;">{{ $value->message }}</p>
                                                    </div>
                                                </div>
                                            </a>

                                        @endforeach
                                    @endif

                                @endif

                            </div>
                            <a href="{{ route('view.all.notification') }}">
                                <div class="text-center msg-footer">
                                    <button class="btn btn-primary w-100">View All Notifications</button>
                                </div>
                            </a>
                        </div>
                    </li>
                    <li class="nav-item dropdown dropdown-large">
                        <a class="nav-link dropdown-toggle dropdown-toggle-nocaret position-relative d-none" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"> <span class="alert-count">8</span>
                            <i class='bx bx-shopping-bag'></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end d-none">
                            <a href="javascript:;">
                                <div class="msg-header">
                                    <p class="msg-header-title">My Cart</p>
                                    <p class="msg-header-badge">10 Items</p>
                                </div>
                            </a>
                            <div class="header-message-list">
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/11.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/02.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/03.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/04.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/05.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/06.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/07.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/08.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                                <a class="dropdown-item" href="javascript:;">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="position-relative">
                                            <div class="cart-product rounded-circle bg-light">
                                                <img src="<?php echo url(''); ?>/dashboard/assets/images/products/09.png" class="" alt="product image">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="cart-product-title mb-0">Men White T-Shirt</h6>
                                            <p class="cart-product-price mb-0">1 X $29.00</p>
                                        </div>
                                        <div class="">
                                            <p class="cart-price mb-0">$250</p>
                                        </div>
                                        <div class="cart-product-cancel"><i class="bx bx-x"></i>
                                        </div>
                                    </div>
                                </a>
                            </div>
                            <a href="javascript:;">
                                <div class="text-center msg-footer">
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <h5 class="mb-0">Total</h5>
                                        <h5 class="mb-0 ms-auto">$489.00</h5>
                                    </div>
                                    <button class="btn btn-primary w-100">Checkout</button>
                                </div>
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="user-box dropdown px-3">
                <a class="d-flex align-items-center nav-link dropdown-toggle gap-3 dropdown-toggle-nocaret" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo url(''); ?>/frontend/images/webimages/profile/favicon.png" class="user-img" alt="user avatar">
                    <div class="user-info">
                        <p class="user-name mb-0">{{ Auth::user()->name }}</p>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <!--<li><a class="dropdown-item d-flex align-items-center" href="javascript:;"><i class="bx bx-user fs-5"></i><span>Profile</span></a>
                    </li>-->
                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.dashboard') }}"><i class="bx bx-home-circle fs-5"></i><span>Dashboard</span></a>
                    </li>
                    <li>
                        <div class="dropdown-divider mb-0"></div>
                    </li>
                    <li><a class="dropdown-item d-flex align-items-center" href="{{ route('admin.logout') }}"><i class="bx bx-log-out-circle"></i><span>Logout</span></a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>
<!--end header -->
