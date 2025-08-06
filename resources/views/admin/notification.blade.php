@extends('admin.layout.app')
@section('content')

<!--start page wrapper -->
<div class="page-wrapper">
	<div class="page-content">
		<!--breadcrumb-->
		<div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
			<div class="breadcrumb-title pe-3" style="border-right: unset;">All Notification</div>
		</div>
		<!--end breadcrumb-->
		<style>
		    .msg-avatar {
                width: 45px;
                height: 45px;
                border-radius: 50%;
                margin-right: 15px;
            }
		</style>
		<div class="row g-3">
			
			<div class="col">
				<div class="align-items-center theme-icons shadow-sm p-2 cursor-pointer rounded">
					
					@if(auth()->id() != 1)
                    @php
                        $notification = App\Models\Notification::where('user_type', 'staff')
                            ->where('info_id', auth()->id())
                            ->latest()->get();
                    @endphp
                    
                    @if($notification)
                        @foreach($notification as $key=>$value)
                            
                            @php 
                                $member = App\Models\User::where('id', $value->notifiable_by)->first();
                                $base_url = config('app.url'); 
                            
                                if ($member && $member->member && $member->member->gender == '2') {
                                    $default_photo = $base_url . '/default_images/female.png';
                                } else {
                                    $default_photo = $base_url . '/default_images/male.png';
                                }
                            
                                $profile_photo = $member && $member->photo 
                                    ? $base_url . '/profile_images/' . $member->photo 
                                    : $default_photo;
                            @endphp

                            
                            <div class="d-flex  align-items-center" style="border-bottom: 1px solid #f2f2f2;padding: 10px 20px;">
                                <div class="user-online">
                                    <img src="{{ $profile_photo }}" class="msg-avatar" alt="user">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="msg-name">{{ $value->type }}<span class="msg-time float-end">{{ $value->created_at->diffForHumans() }}</span></h6>
                                    <p class="msg-info" style="text-wrap: auto;">{{ $value->message }}</p>
                                </div>
                            </div>

                        @endforeach
                    @endif
                    
                @endif
                
                @if(auth()->id() == 1)
                    @php
                        $admin_notification = App\Models\Notification::where('user_type', 'staff')
                            ->where('is_admin', 1)
                            ->latest()->get();
                    @endphp
                    
                    @if($admin_notification)
                        @foreach($admin_notification as $key=>$value)
                        
                            @php 
                                $member = App\Models\User::where('id', $value->notifiable_by)->first();
                                $base_url = config('app.url'); 
                            
                                if ($member && $member->member && $member->member->gender == '2') {
                                    $default_photo = $base_url . '/default_images/female.png';
                                } else {
                                    $default_photo = $base_url . '/default_images/male.png';
                                }
                            
                                $profile_photo = ($member && $member->photo) 
                                    ? $base_url . '/profile_images/' . $member->photo 
                                    : $default_photo;
                            @endphp

                            
                            <div class="d-flex align-items-center" style="border-bottom: 1px solid #f2f2f2;padding: 10px 20px;">
                                <div class="user-online">
                                    <img src="{{ $profile_photo }}" class="msg-avatar" alt="user">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="msg-name">{{ $value->type }}<span class="msg-time float-end">{{ $value->created_at->diffForHumans() }}</span></h6>
                                    <p class="msg-info" style="text-wrap: auto;">{{ $value->message }}</p>
                                </div>
                            </div>

                        @endforeach
                    @endif
                    
                @endif
					
				</div>
			</div>
			
		</div>
		<!--end row-->
	</div>
</div>
<!--end page wrapper -->


@endsection