@extends('admin.layout.app')
@section('content')

@php

if (Auth::check() && Auth::user()->user_type === 'admin') {

    $AllusersCount = App\Models\User::where('user_type', 'user')->count();
        
    $FreeUsersCount = App\Models\User::where('user_type', 'user')
                      ->where('membership', '1')
                      ->count();
                      
    $premiumUsersCount = App\Models\User::where('user_type', 'user')
                      ->where('membership', '2')
                      ->count();
} else {
    $user_address = App\Models\Address::where('user_id', Auth::id())
                           ->where('type', 'permanent')
                           ->first();

    if ($user_address) {
    
        $AllusersCount = App\Models\User::where('user_type', 'user')
                          ->whereIn('id', function ($query) use ($user_address) {
                              $query->select('user_id')
                                    ->from('addresses')
                                    ->where('type', 'permanent')
                                    ->where('country_id', $user_address->country_id)
                                    ->where('state_id', $user_address->state_id)
                                    ->where('city_id', $user_address->city_id)
                                    ->where('location_id', $user_address->location_id); 
                          })
                          ->count();
        
        $FreeUsersCount = App\Models\User::where('user_type', 'user')
                              ->where('membership', '1')
                              ->whereIn('id', function ($query) use ($user_address) {
                                  $query->select('user_id')
                                        ->from('addresses')
                                        ->where('type', 'permanent')
                                        ->where('country_id', $user_address->country_id)
                                        ->where('state_id', $user_address->state_id)
                                        ->where('city_id', $user_address->city_id)
                                        ->where('location_id', $user_address->location_id); 
                              })
                              ->count();
    
        $premiumUsersCount = App\Models\User::where('user_type', 'user')
                              ->where('membership', '2')
                              ->whereIn('id', function ($query) use ($user_address) {
                                  $query->select('user_id')
                                        ->from('addresses')
                                        ->where('type', 'permanent')
                                        ->where('country_id', $user_address->country_id)
                                        ->where('state_id', $user_address->state_id)
                                        ->where('city_id', $user_address->city_id)
                                        ->where('location_id', $user_address->location_id); 
                              })
                              ->count();
    } else {
        $FreeUsersCount = 0;
        $premiumUsersCount = 0;
        $AllusersCount = 0;
    }
}

@endphp



    <!--start page wrapper -->
		<div class="page-wrapper">
			<div class="page-content">
				<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3">
                   <div class="col">
					 <div class="card radius-10 border-start border-0 border-4 border-info">
						<div class="card-body">
							<div class="d-flex align-items-center">
								<div>
									<p class="mb-0 text-secondary">Total Members</p>
									<h4 class="my-1 text-info">{{ $AllusersCount ?? '0'}}</h4>
								</div>
								<div class="widgets-icons-2 rounded-circle bg-gradient-blues text-white ms-auto"><i class='bx bxs-bar-chart-alt-2'></i>
								</div>
							</div>
						</div>
					 </div>
				   </div>
				   <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-danger">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Free Members</p>
								   <h4 class="my-1 text-danger">{{ $FreeUsersCount ?? '0'}}</h4>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-burning text-white ms-auto"><i class='bx bxs-bar-chart-alt-2'></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				  <div class="col">
					<div class="card radius-10 border-start border-0 border-4 border-success">
					   <div class="card-body">
						   <div class="d-flex align-items-center">
							   <div>
								   <p class="mb-0 text-secondary">Premium Members</p>
								   <h4 class="my-1 text-success">{{ $premiumUsersCount ?? '0'}}</h4>
							   </div>
							   <div class="widgets-icons-2 rounded-circle bg-gradient-ohhappiness text-white ms-auto"><i class='bx bxs-bar-chart-alt-2' ></i>
							   </div>
						   </div>
					   </div>
					</div>
				  </div>
				</div><!--end row-->

	
			</div>
		</div>
		<!--end page wrapper -->
@endsection