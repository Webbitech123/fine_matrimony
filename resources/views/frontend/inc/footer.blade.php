<footer class="main-footer">
    <div class="container">
        <div class="footer-top">
            <div class="widget-section">
                <div class="row">
                    <div class="col-lg-5 col-md-7 col-sm-12 footer-column">
                        <div class="about-widget footer-widget">
                            <figure class="footer-logo"><a href="{{ route('home') }}"><img class="w-80" src="<?php echo url(''); ?>/frontend/images/webimages/profile/fine-logo.png" alt=""></a></figure>
                            <div class="text mt-4">We are the most trusted matrimonial service for Indians, offering a wide range of matchmaking services.</div>
                            <div class="download-btnss">
                                <a href="#" class="app-store-btn">
                                    <img src="<?php echo url(''); ?>/frontend/images/webimages/app-store.png" alt="">
                                </a>
                                <a href="#" class="google-play-btn">
                                    <img src="<?php echo url(''); ?>/frontend/images/webimages/google-play.png" alt="">
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-5 col-sm-12 footer-column">
                        <div class="links-widget footer-widget">
                            <h4 class="widget-title">Menu</h4>
                            <div class="widget-content">
                                <ul class="list clearfix">
                                    <li><a href="{{ route('packages') }}">Packages</a></li>
                                    <li><a href="{{ route('about') }}">About</a></li>
                                    <li><a href="#">Success Story</a></li>
                                    <li><a href="{{ route('faq') }}">FAQ'S</a></li>
                                    <li><a href="{{ route('contact') }}">Contact us</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 col-sm-12 footer-column">
                        <div class="links-widget footer-widget">
                            <h4 class="widget-title">Privacy & You</h4>
                            <div class="widget-content">
                                <ul class="list clearfix">
                                    <li><a href="#">Terms of use</a></li>
                                    <li><a href="#">Privacy Policy</a></li>
                                    <li><a href="#">Be Safe Online</a></li>
                                    <li><a href="#">Report Misuse</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 footer-column">
                        <div class="links-widget footer-widget">
                            <h4 class="widget-title">Need Help ?</h4>
                            <div class="widget-content">
                                <ul class="list clearfix">
                                    <li><a href="#">Member Login</a></li>
                                    <li><a href="#">Sign Up</a></li>
                                    <li><a href="#">Partner Search</a></li>
                                    <li><a href="#">How to use</a></li>
                                    <li><a href="#">Customer Support</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="row gy-4">
                <div class="col-md-6">
                    <div class="copyright">&copy; 2024. All rights reserved</div>
                </div>
                <div class="col-md-6">
                    <div class="copyright text-right">Designed by <a href="webbitech.com">Webbitech</a></div>
                </div>
            </div>
        </div>
    </div>
</footer>

<button class="scroll-top scroll-to-target" data-target="html">
    <span class="fa fa-arrow-up"></span>
</button>

@if(Auth::check() && Auth::user()->member)
    <button class="open-chat">Open Chat</button>
@endif

@php
    $onlineMembers = collect();
    
    if (auth()->check() && auth()->user()->member) {
        $user = auth()->user();
        $userGender = $user->member->gender ?? null;
        
        if ($userGender) {
            $onlineMembers = App\Models\User::with('member')
                ->where('id', '!=', $user->id)
                ->whereHas('member', function($query) use ($userGender) {
                    $query->where('gender', '!=', $userGender);
                })
                ->get()
                ->filter(function ($user) {
                    return $user->isOnline() && $user->member;
                });
        }
    }
@endphp

<div class="chat-card" id="chatCard">
    <div class="card-content">
        <div class="row d-flex items-center justify-content-between px-3 pt-3 mb-4">
            <h4 class="ml-2">Online Members</h4>
            <button class="close-chat"><i class="bi bi-x close-chat"></i></button>
        </div>
        <div class="profile-list">
            @foreach($onlineMembers as $member)
                @php
                    if (!$member || !$member->member) {
                        continue;
                    }
                    
                    $auth_user = auth()->user();
                    if (!$auth_user || !$auth_user->member) {
                        continue;
                    }
                    
                    $marital_statuses = \App\Models\MaritalStatus::all();
                    $degree = \App\Models\Degree::all();
                    
                    $liked = App\Models\LikedProfile::where('user_id', $member->id)
                                ->where('liked_by', auth()->id())->exists();
                    
                    // Check interest status
                    $interest_class = 'text-primary';
                    $do_expressed_interest = \App\Models\ExpressInterest::where('user_id', $member->id)
                                            ->where('interested_by', Auth::id())
                                            ->first();
                    
                    $received_expressed_interest = \App\Models\ExpressInterest::where('user_id', Auth::id())
                                            ->where('interested_by', $member->id)
                                            ->first();
                    
                    if (empty($do_expressed_interest) && empty($received_expressed_interest)) {
                        $message_modal_type = 'express_first';
                        $interest_text = 'Interest';
                    }
                    elseif (!empty($received_expressed_interest)) {
                        if ($received_expressed_interest->status == 0) {
                            $message_modal_type = 'response_needed';
                            $interest_text = 'Response to Interest';
                        } else {
                            $message_modal_type = 'go_to_message';
                            $interest_text = 'You Accepted Interest';
                        }
                    }
                    else {
                        if ($do_expressed_interest->status == 0) {
                            $message_modal_type = 'waiting_response';
                            $interest_text = 'Interest Expressed';
                        } else {
                            $message_modal_type = 'go_to_message';
                            $interest_text = 'Interest Accepted';
                        }
                    }
                    
                    // Get member photo or default
                    $photo = $member->photo ? url('profile_images/'.$member->photo) : 
                            ($member->member->gender == '1' ? url('default_images/female.png') : url('default_images/male.png'));
                    
                    // Calculate age from birthday
                    $age = isset($member->member->birthday) ? \Carbon\Carbon::parse($member->member->birthday)->age : 'N/A';
                @endphp
                
                <div class="profile">
                    <div class="profile-icon">
                        <img src="{{ $photo }}" />
                        @if($member->isOnline())
                        <span class="online-status"></span>
                        @endif
                    </div>
                    <div class="contact-info">
                        <p>{{ $member->name }}</p>
                        <p>{{ $age }} Yrs</p>
                        <p>{{ $member->profile_id }}</p>
                        <p>
                            <a href="javascript:void(0)" id="interest_a_id_{{ $member->id }}" 
                               onclick="handleSendMessageonline('{{ $message_modal_type }}', {{ $member->id }})"
                               class="{{ $message_modal_type == 'go_to_message' ? 'text-success' : '' }}">
                                {{ $message_modal_type == 'go_to_message' ? 'Chat now' : $interest_text }}
                                <i class="bi bi-chat-text"></i>
                            </a>
                        </p>
                    </div>
                </div>
            @endforeach
        </div> 
    </div>
    
    <!-- Modals -->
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
                    <button type="button" class="btn btn-primary" id="expressInterestConfirmBtn">Express Interest</button>
                </div>
            </div>
        </div>
    </div>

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
    
    <style>
        .profile-icon {
            position: relative;
        }
        .online-status {
            position: absolute;
            bottom: 5px;
            right: 5px;
            width: 10px;
            height: 10px;
            background-color: #4CAF50;
            border-radius: 50%;
            border: 2px solid white;
        }
    </style>
</div>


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
    document.addEventListener("DOMContentLoaded", function() {
        const openBtn = document.querySelector('.open-chat');
        const chatCard = document.getElementById('chatCard');
        const closeBtn = document.querySelector('.close-chat');

        if (openBtn) {
            openBtn.addEventListener('click', () => {
                chatCard.classList.add('active');
            });
        }

        if (closeBtn) {
            closeBtn.addEventListener('click', () => {
                chatCard.classList.remove('active');
            });
        }
    });

    // Call functionality
    document.addEventListener('DOMContentLoaded', function () {
        let selectedPhone = '';
        let selectedMemberId = '';

        document.querySelectorAll('.btn-call-now[data-toggle="modal"]').forEach(button => {
            button.addEventListener('click', function () {
                selectedPhone = this.getAttribute('data-phone');
                selectedMemberId = this.getAttribute('data-member-id');
            });
        });

        if (document.getElementById('confirmCallBtn')) {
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
                      window.location.href = `tel:${selectedPhone}`;
                  });
            });
        }
    });

    // Message functionality
    let currentMemberId = null;
    
    function handleSendMessageonline(modalType, memberId) {
        currentMemberId = memberId;
        
        switch(modalType) {
            case 'express_first':
                $('#expressInterestConfirmBtn').off('click').on('click', function() {
                    express_interest_online(memberId, 
                        '{{ auth()->user()->member->package_validity ?? "" }}', 
                        {{ auth()->user()->member->remaining_interest ?? 0 }});
                });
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

    function express_interest_online(id, package_validity, remaining_interest) {
        let today = new Date();
        let validityDate = new Date(package_validity);
    
        if (validityDate < today || remaining_interest <= 0) {
            $('.package_update_alert_modal').modal('show');
        } else {
            $('#expressFirstModal').modal('hide');
            $('.confirm_modal').modal('show');
            $("#confirm_modal_title").html("Confirm Express Interest");
            $("#confirm_modal_content").html("<p class='fs-14'>Are you sure you want to express interest in this member?</p><p><b>Remaining Express Interest : </b>" + remaining_interest + "</p><small class='text-danger fs-12' >** Express the interest will cost 1 from your remaining express interest **</small>");
            $("#confirm_button").html("Confirm").attr("onclick", "do_express_interest_online_online(" + id + ")");
        }
    }
    
</script>


<script>
    function do_express_interest_online_online(id) {
        $('.confirm_modal').modal('hide');
        $("#interest_id_" + id).html("Processing...");
    
        let memberProfileBaseUrl = "{{ url('members/member-profile') }}";
    
        $.ajax({
            type: 'POST',
            url: "{{ route('express-interest.store') }}",
            data: {
                _token: '{{ csrf_token() }}',
                id: id
            },
            success: function(data) {
                if (data == 1) {
                    $("#interest_id_" + id).html("Interest Expressed");
                    $("#interest_id_" + id).attr("class", "d-block fs-10 opacity-60 text-primary");
    
                    toastr.success('Interest Expressed Successfully.', 'Success');
    
                    setTimeout(function () {
                        window.location.href = memberProfileBaseUrl + "/" + id;
                    }, 1500);
                } else {
                    $("#interest_id_" + id).html("Interest");
                    toastr.error('Something went wrong', 'Error');
                }
            },
            error: function(xhr) {
                $("#interest_id_" + id).html("Interest");
                toastr.error('Server error occurred', 'Error');
            }
        });
    }
    </script>
