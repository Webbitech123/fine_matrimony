<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

use App\Models\User;
use App\Models\Member;
use App\Models\ExpressInterest;
use App\Http\Resources\ExpressInterestResource;
use App\Http\Resources\MyInterestResource;

class InterestController extends Controller
{
    
    public function my_interests(Request $request)
    {
        $interests = ExpressInterest::orderBy('id', 'desc')
            ->where('interested_by', $request->auth_user_id)
            ->join('users', 'express_interests.user_id', '=', 'users.id')
            ->select('express_interests.id')
            ->distinct()
            ->get();

        return MyInterestResource::collection($interests)->additional([
            'result' => true
        ]);
    }
    
    public function express_interest(Request $request)
    {
        if (User::find($request->user_id)) {
            if (!ExpressInterest::where(['user_id' => $request->user_id, 'interested_by' => $request->auth_user_id])->first() || ExpressInterest::where(['user_id' => $request->auth_user_id, 'interested_by' => $request->user_id])->first()) {
                $interest                = new ExpressInterest();
                $interest->user_id       = $request->user_id;
                $interest->interested_by = $request->auth_user_id;
                $interest->save();
                
                return response()->json(['status'  => true, 'message' => 'Interest Expressed Sucessfully']);
                
            }
            return response()->json(['status'  => true, 'message' => 'Alreary Expressed The Interest']);
        }
        return response()->json(['status'  => false, 'message' => 'Invalid Member to Express Interest.']);
    }
    
    
    public function interest_requests(Request $request)
    {
        $interests = ExpressInterest::where('user_id', $request->auth_user_id)->latest()->get();
        return ExpressInterestResource::collection($interests)->additional([
            'result' => true
        ]);
    }
    
    
    public function accept_interest(Request $request)
    {
        $interest             = ExpressInterest::find($request->interest_id);
        if ($interest) {
              $interest->status = 1;
              $interest->save(); 
              
              return response()->json(['status'  => true, 'message' => 'Interest has been accepted successfully.']);
        }
        else
        {
            return response()->json(['status'  => false, 'message' => 'Invalid Member.']);
        }

    }
    
    
    public function reject_interest(Request $request)
    {
        $interest = ExpressInterest::find($request->interest_id);
        
        if ($interest) {
            
              $interest->forceDelete();
              
              return response()->json(['status'  => true, 'message' => 'Interest has been rejected successfully.']);
        }
        else
        {
            return response()->json(['status'  => false, 'message' => 'Invalid Member.']);
        }

    }
    
    
}