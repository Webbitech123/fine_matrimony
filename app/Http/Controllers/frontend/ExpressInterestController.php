<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use App\Services\SmsService;
use Dompdf\Dompdf;
use Carbon\Carbon;
use Validator;
use Mail;
use PDF;

use Illuminate\Support\Facades\DB;

use App\Http\Resources\ExpressInterestResource;
use App\Http\Resources\MyInterestResource;

use App\Models\User;
use App\Models\Member;
use App\Models\TempUser;
use App\Models\ExpressInterest;
use App\Models\Notification;
use App\Models\Address;


class ExpressInterestController extends Controller
{
    
    public function index()
    {
        $interests = DB::table('express_interests')
            ->orderBy('id', 'desc')
            ->where('interested_by', Auth::user()->id)
            ->join('users', 'express_interests.user_id', '=', 'users.id')
            ->select('express_interests.id')
            ->distinct()
            ->paginate(10);

        return view('frontend.member.my_interests', compact('interests'));
    }
    
    public function express_interest(Request $request)
    {
        if (User::find($request->user_id)) {
            if (!ExpressInterest::where(['user_id' => $request->user_id, 'interested_by' => Auth::user()->id])->first() || ExpressInterest::where(['user_id' => Auth::user()->id, 'interested_by' => $request->user_id])->first()) {
                $interest                = new ExpressInterest();
                $interest->user_id       = $request->user_id;
                $interest->interested_by = Auth::user()->id;
                $interest->save();
                
                
                return response()->json(['status'  => true, 'message' => 'Interest Expressed Sucessfully']);
                
            }
            return response()->json(['status'  => true, 'message' => 'Alreary Expressed The Interest']);
        }
        return response()->json(['status'  => false, 'message' => 'Invalid Member to Express Interest.']);
    }
    
    
    public function interest_requests(Request $request)
    {
        $interests = ExpressInterest::where('user_id', Auth::user()->id)->latest()->paginate(10);
        return view('frontend.member.interest_requests', compact('interests'));
    }
    
    
    public function accept_interest(Request $request)
    {
        $interest             = ExpressInterest::find($request->interest_id);
        if ($interest) {
              $interest->status = 1;
              $interest->save(); 
              
              
              $auth_user = User::where('id', Auth::id())
                    ->where('user_type', 'user')
                    ->first();
                
                $user = User::where('id', $interest->interested_by)
                    ->where('user_type', 'user')
                    ->first();

                $user_address = Address::where('user_id', Auth::id())->first();
                
                // Retrieve staff members with relevant addresses in one query for efficiency
                $staff_with_addresses = User::where('user_type', 'staff')
                    ->whereIn('id', function ($query) use ($user_address) {
                        $query->select('user_id')
                            ->from('addresses')
                            ->where('country_id', $user_address->country_id)
                            ->where('state_id', $user_address->state_id)
                            ->where('city_id', $user_address->city_id)
                            ->where('location_id', $user_address->location_id);
                    })
                    ->get();
                
                foreach ($staff_with_addresses as $staffMember) {
                    $notification = new Notification();
                    $notification->type = 'Accept Interest';
                    $notification->user_type = 'staff';
                    $notification->notifiable_by = $user->id;
                    $notification->info_id = $staffMember->id;
                    $notification->message = "{$auth_user->name} (ID: {$auth_user->user_unique_id})  has accepted  {$user->name} (ID: {$user->user_unique_id}) interest - Fine Matrimony.";
                
                    $notification->data = json_encode([
                        'type'          => $notification->type,
                        'notifiable_by' => $notification->notifiable_by,
                        'info_id'       => $notification->info_id,
                        'message'       => $notification->message,
                    ]);
                
                    $notification->save();
                }
                
                
              
              session()->flash('success', 'Your interest request has been submitted successfully!');
              return redirect()->route('interest_requests');
        }
        else
        {
            session()->flash('error', 'Invalid Member.');
            return back();
        }

    }
    
    
    public function reject_interest(Request $request)
    {
        $interest = ExpressInterest::find($request->interest_id);
        
        if ($interest) {
            
              $interest->forceDelete();
              session()->flash('success', 'Interest has been rejected successfully.');
              return back();
        }
        else
        {
            session()->flash('error', 'Invalid Member.');
            return back();
        }

    }
    
    
    public function store(Request $request)
    {
        // dd($request->all());
        if (User::find($request->id)) {
            if (!ExpressInterest::where(['user_id' => $request->id, 'interested_by' => Auth::user()->id])->first() || ExpressInterest::where(['id' => Auth::user()->id, 'interested_by' => $request->id])->first()) {
                $interest                = new ExpressInterest();
                $interest->user_id       = $request->id;
                $interest->interested_by = Auth::user()->id;
                $interest->save();
                
                $member = Member::where('user_id', Auth::id())->first();
                
                if ($member) {
                    $member->remaining_interest -= 1;
                    $member->save(); 
                }
                
                $interested_by_user = User::where('id', Auth::id())
                    ->where('user_type', 'user')
                    ->first();
                
                $user = User::where('id', $request->id)
                    ->where('user_type', 'user')
                    ->first();

                $user_address = Address::where('user_id', Auth::id())->first();
                
                // Retrieve staff members with relevant addresses in one query for efficiency
                $staff_with_addresses = User::where('user_type', 'staff')
                    ->whereIn('id', function ($query) use ($user_address) {
                        $query->select('user_id')
                            ->from('addresses')
                            ->where('country_id', $user_address->country_id)
                            ->where('state_id', $user_address->state_id)
                            ->where('city_id', $user_address->city_id)
                            ->where('location_id', $user_address->location_id);
                    })
                    ->get();
                
                foreach ($staff_with_addresses as $staffMember) {
                    $notification = new Notification();
                    $notification->type = 'Express Interest';
                    $notification->user_type = 'staff';
                    $notification->notifiable_by = $interested_by_user->id;
                    $notification->info_id = $staffMember->id;
                    $notification->message = "{$interested_by_user->name} (ID: {$interested_by_user->user_unique_id}) has expressed interest in {$user->name} (ID: {$user->user_unique_id}) - Fine Matrimony.";
                
                    $notification->data = json_encode([
                        'type'          => $notification->type,
                        'notifiable_by' => $notification->notifiable_by,
                        'info_id'       => $notification->info_id,
                        'message'       => $notification->message,
                    ]);
                
                    $notification->save();
                }

                
                return 1;
                
            }
            return 0;
        }
        return 0;
    }
    
    


}