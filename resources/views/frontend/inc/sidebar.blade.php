<style>
    .offcanvas {
        position: fixed;
        top: 0;
        left: -350px;
        width: 350px;
        height: 100%;
        background: #fff;
        color: white;
        transition: left 0.3s ease-in-out;
        padding-top: 0px;
        z-index: 9999;
    }

    .offcanvas a {
        display: block;
        color: white;
        text-decoration: none;
    }

    .close-button {
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 25px;
        cursor: pointer;
        color: #000;
    }

    .submenu {
        display: none;
    }

    .submenu.show {
        display: block;
    }

    .profile-progress-center {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
}

.circle-progress {
    margin-bottom: 10px;
}

.circle-bg {
    fill: none;
    stroke: #e0e0e0;
    stroke-width: 8;
}

.circle-fg {
    fill: none;
    stroke: #4DB6AC;
    stroke-width: 8;
    stroke-linecap: round;
    transition: stroke-dashoffset 1s ease;
}

.profile-status {
    font-size: 14px;
    color: #333;
}
.avatar.round {
    border-radius: none; /* or just remove this line */
    overflow: visible;   /* or remove overflow property */
}

</style>

<div class="side-1s dis-n">
    <div class="side-boxe bg-clr-fff side-main-bxxx">

        @php
            $base_url = config('app.url');
            $member = \App\Models\User::find(Auth::user()->id);
            $default_photo =
                $member->member && $member->member->gender == '2'
                    ? $base_url . '/default_images/female.png'
                    : $base_url . '/default_images/male.png';

            $profile_photo =
                auth()->user() && auth()->user()->photo
                    ? $base_url . '/profile_images/' . auth()->user()->photo
                    : $default_photo;

            $completionPercent = app('App\Http\Controllers\frontend\MemberController')->calculateProfileCompletion(Auth::id());
            $radius = 40;
            $circumference = 2 * pi() * $radius;
            $offset = $circumference - ($completionPercent / 100) * $circumference;

        @endphp


        @php
            $current_package = App\Models\Member::where('user_id', auth()->user()->id)->first();
        @endphp

        <div class="box-avatar">
            <div class="avatar avt-100 round">
                {{-- <img src="{{ $profile_photo }}" alt="avatar"> --}}

<div class="profile-progress-center">
    <svg class="circle-progress" width="120" height="120">
        <!-- Background Circle -->
        <circle class="circle-bg" cx="60" cy="60" r="{{ $radius }}" />

        <!-- Foreground Circle -->
        <circle class="circle-fg" cx="60" cy="60" r="{{ $radius }}"
                stroke-dasharray="{{ $circumference }}"
                stroke-dashoffset="{{ $offset }}" />

        <!-- Profile Image Inside Circle -->
        <defs>
            <clipPath id="profileClip">
                <circle cx="60" cy="60" r="30" />
            </clipPath>
        </defs>
        <image href="{{ $profile_photo }}" x="30" y="30" height="60" width="60" clip-path="url(#profileClip)" />
    </svg>
    <div class="profile-status">{{ $completionPercent }}% Complete</div>
</div>
            </div>
            <div class="info" style="margin-top: 80px;">
                <div class="text-1ss name">Hi {{ auth()->user()->name }} !</div>
                <p> <span>ID </span>: {{ auth()->user()->user_unique_id }}</p>
                <P><a href="{{ route('member_profile', auth()->user()->id) }}"> View Profile </a></P>
            </div>
        </div>
        <hr>

        <div class="side-list-sty">
            <ul class="list-sss">
                <li>
                    <a class="{{ Route::currentRouteName() == 'user.main.dashboard' ? 'active-sidess-1' : '' }}"
                        href="{{ route('user.main.dashboard') }}">My Dashboard</a>
                </li>
                <li>
                    <a class="{{ Route::currentRouteName() == 'user.dashboard' ? 'active-sidess-1' : '' }}"
                        href="{{ route('user.dashboard') }}">My Profile</a>
                </li>
                <li>
                    <a class="{{ Route::currentRouteName() == 'user.partner_preference' ? 'active-sidess-1' : '' }}"
                        href="{{ route('user.partner_preference') }}">Partner Preference</a>
                </li>
                @if ($current_package->auto_profile_match == 1)
                    <li>
                        <a class="{{ Route::currentRouteName() == 'user.matches' ? 'active-sidess-1' : '' }}"
                            href="{{ route('user.matches') }}">Matched Profiles</a>
                    </li>
                @endif
                <li>
                    <a href="javascript:void(0)"
                        class="{{ in_array(Route::currentRouteName(), ['my_interests.index', 'interest_requests']) ? 'active-sidess-1' : '' }}"
                        onclick="toggleMenu()">
                        Interest
                    </a>
                    <ul id="submenu1"
                        class="submenu {{ in_array(Route::currentRouteName(), ['my_interests.index', 'interest_requests']) ? 'show' : '' }}">
                        <li>
                            <a href="{{ route('my_interests.index') }}"
                                class="{{ Route::currentRouteName() == 'my_interests.index' ? 'active-sidess-1' : '' }}">
                                Send Interest
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('interest_requests') }}"
                                class="{{ Route::currentRouteName() == 'interest_requests' ? 'active-sidess-1' : '' }}">
                                Receive Interest
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript:void(0)"
                        class="{{ in_array(Route::currentRouteName(), ['my_shortlists', 'other_shortlists']) ? 'active-sidess-1' : '' }}"
                        onclick="toggleMenu1()">
                        Shortlist
                    </a>
                    <ul id="submenu2"
                        class="submenu {{ in_array(Route::currentRouteName(), ['my_shortlists', 'other_shortlists']) ? 'show' : '' }}">
                        <li>
                            <a href="{{ route('my_shortlists') }}"
                                class="{{ Route::currentRouteName() == 'my_shortlists' ? 'active-sidess-1' : '' }}">
                                By me
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('other_shortlists') }}"
                                class="{{ Route::currentRouteName() == 'other_shortlists' ? 'active-sidess-1' : '' }}">
                                By others
                            </a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a class="{{ Route::currentRouteName() == 'my_ignored_list' ? 'active-sidess-1' : '' }}"
                        href="{{ route('my_ignored_list') }}">Ignore User List</a>
                </li>
                <li>
                    <a class="{{ Route::currentRouteName() == 'user.photo_an_horoscope' ? 'active-sidess-1' : '' }}"
                        href="{{ route('user.photo_an_horoscope') }}">Photos & Horoscope</a>
                </li>
                <li>
                    <a class="{{ Route::currentRouteName() == 'user.verify_my_profile' ? 'active-sidess-1' : '' }}"
                        href="{{ route('user.verify_my_profile') }}">Verify My Profile</a>
                </li>
                <li>
                    <a class="{{ Route::currentRouteName() == 'user.logout' ? 'active-sidess-1' : '' }}"
                        href="{{ route('user.logout') }}">Logout</a>
                </li>
            </ul>
        </div>


    </div>

</div>

@if (Auth::Check())



    <div class="user-mobile-icons fixed-bottom mobile-view d-lg-none">
        <ul>
            <li class="active">
                <a class="nav-link" href="profile.html"><i class="bi bi-house"></i> </a>
                <div>Home</div>
            </li>
            <li>
                <a class="nav-link" href="order-history.html"><i class="bi bi-bell"></i></a>
                <div>Notifications</div>
            </li>
            <li>
                <a class="nav-link" href="whislist.html"><i class="bi bi-heart"></i></a>
                <div>Home</div>
            </li>
            <li>
                <a class="nav-link" onclick="openNav()"><i class="bi bi-person"></i></a>
                <div>Account</div>
            </li>
        </ul>
    </div>



    <div id="myOffcanvas" class="offcanvas">
        <span class="close-button" onclick="closeNav()">&times;</span>

        <div class="side-1s">
            <div class="side-boxe bg-clr-fff side-main-bxxx">

                @php
                    $base_url = config('app.url');
                    $member = \App\Models\User::find(Auth::user()->id);
                    $default_photo =
                        $member->member && $member->member->gender == '2'
                            ? $base_url . '/default_images/female.png'
                            : $base_url . '/default_images/male.png';

                    $profile_photo =
                        auth()->user() && auth()->user()->photo
                            ? $base_url . '/profile_images/' . auth()->user()->photo
                            : $default_photo;
                @endphp

                <div class="box-avatar">
                    <div class="avatar avt-100 round">
                        <img src="{{ $profile_photo }}" alt="avatar">
                    </div>
                    <div class="info">
                        <div class="text-1ss name">Hi {{ auth()->user()->name }} !</div>
                        <p> <span>ID </span>: {{ auth()->user()->user_unique_id }}</p>
                        <P><a href="{{ route('member_profile', auth()->user()->id) }}"> View Profile </a></P>
                    </div>
                </div>
                <hr>

                <div class="side-list-sty">
                    <ul class="list-sss">
                        <li>
                            <a class="{{ Route::currentRouteName() == 'user.dashboard' ? 'active-sidess-1' : '' }}"
                                href="{{ route('user.dashboard') }}">My Profile</a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName() == 'user.partner_preference' ? 'active-sidess-1' : '' }}"
                                href="{{ route('user.partner_preference') }}">Partner Preference</a>
                        </li>
                        @if ($current_package->auto_profile_match == 1)
                            <li>
                                <a class="{{ Route::currentRouteName() == 'user.matches' ? 'active-sidess-1' : '' }}"
                                    href="{{ route('user.matches') }}">Matched Profiles</a>
                            </li>
                        @endif
                        <li>
                            <a href="javascript:void(0)"
                                class="{{ in_array(Route::currentRouteName(), ['my_interests.index', 'interest_requests']) ? 'active-sidess-1' : '' }}"
                                data-toggle="collapse" data-target="#submenu1">
                                Interest
                            </a>
                            <ul id="submenu1"
                                class="collapse {{ in_array(Route::currentRouteName(), ['my_interests.index', 'interest_requests']) ? 'show' : '' }}">
                                <li>
                                    <a href="{{ route('my_interests.index') }}"
                                        class="{{ Route::currentRouteName() == 'my_interests.index' ? 'active-sidess-1' : '' }}">
                                        Send Interest
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('interest_requests') }}"
                                        class="{{ Route::currentRouteName() == 'interest_requests' ? 'active-sidess-1' : '' }}">
                                        Receive Interest
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="javascript:void(0)"
                                class="{{ in_array(Route::currentRouteName(), ['my_shortlists', 'other_shortlists']) ? 'active-sidess-1' : '' }}"
                                data-toggle="collapse" data-target="#submenu2">
                                Shortlist
                            </a>
                            <ul id="submenu2"
                                class="collapse {{ in_array(Route::currentRouteName(), ['my_shortlists', 'other_shortlists']) ? 'show' : '' }}">
                                <li>
                                    <a href="{{ route('my_shortlists') }}"
                                        class="{{ Route::currentRouteName() == 'my_shortlists' ? 'active-sidess-1' : '' }}">
                                        By me
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('other_shortlists') }}"
                                        class="{{ Route::currentRouteName() == 'other_shortlists' ? 'active-sidess-1' : '' }}">
                                        By others
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName() == 'my_ignored_list' ? 'active-sidess-1' : '' }}"
                                href="{{ route('my_ignored_list') }}">Ignore User List</a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName() == 'user.photo_an_horoscope' ? 'active-sidess-1' : '' }}"
                                href="{{ route('user.photo_an_horoscope') }}">Photos & Horoscope</a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName() == 'user.verify_my_profile' ? 'active-sidess-1' : '' }}"
                                href="{{ route('user.verify_my_profile') }}">Verify My Profile</a>
                        </li>
                        <li>
                            <a class="{{ Route::currentRouteName() == 'user.logout' ? 'active-sidess-1' : '' }}"
                                href="{{ route('user.logout') }}">Logout</a>
                        </li>
                    </ul>
                </div>


            </div>

        </div>
    </div>

    <script>
        function openNav() {
            document.getElementById("myOffcanvas").style.left = "0";
        }

        function closeNav() {
            document.getElementById("myOffcanvas").style.left = "-350px";
        }
    </script>

    <script>
        function toggleMenu() {
            document.getElementById("submenu1").classList.toggle("show");
        }

        function toggleMenu1() {
            document.getElementById("submenu2").classList.toggle("show");
        }
    </script>


@endif
