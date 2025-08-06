<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

use Carbon\Carbon;

use App\Models\User;
use App\Models\Member;
use App\Models\TempUser;
use App\Models\Education;
use App\Models\Career;
use App\Models\SpiritualBackground;
use App\Models\IgnoredUser;
use App\Models\ReportedUser;
use App\Http\Resources\IgnoredUserResource;

class MemberController extends Controller
{
    
    public function matches(Request $request)
    {
        $user = User::where('id', $request->user_id)->first();
    
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }
    
        $spiritual_background = SpiritualBackground::where('user_id', $user->id)->first();
    
        if (!$spiritual_background) {
            return response()->json(['status' => false, 'message' => 'User spiritual background data not found.']);
        }
    
        $member = $user->member;
    
        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }
    
        // Fetch matching member list
        $member_list = SpiritualBackground::with([
            'religion:id,name',
            'caste:id,name',
            'subCaste:id,name',
            'user:id,name,approval_status,photo',
            'user.member:id,user_id,birthday'
        ])
            ->where('religion_id', $spiritual_background->religion_id)
            ->where('caste_id', $spiritual_background->caste_id)
            ->whereHas('user.member', function ($query) use ($member) {
                $query->where('gender', '!=', $member->gender);
            })
            ->orderBy('created_at', 'desc') 
            ->get();
    
        // Transform the data for the response
        $result = $member_list->map(function ($item) {
            
            $base_url = config('app.url'); 
            
            // Determine the default gender-based photo
            $default_photo = ($item->user->member && $item->user->member->gender == '1') 
                ? $base_url . '/default_images/female.png' 
                : $base_url . '/default_images/male.png';
        
            // Check if the user has a photo or use the default based on gender
            $photo_path = $item->user->photo 
                ? $base_url . '/profile_images/' . $item->user->photo 
                : $default_photo;
                        
            $birthday = $item->user->member ? $item->user->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;
                        
            return [
                'id' => $item->id,
                'user_id' => $item->user->id,
                'name' => $item->user->name ?? null,
                'approved_status' => $item->user->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
                'religion_name' => $item->religion->name ?? null,
                'caste_name' => $item->caste->name ?? null,
                'sub_caste_name' => $item->subCaste->name ?? null,
            ];
        });
    
        return response()->json(['status' => true, 'data' => $result]);
    }

    public function ignored_user_list(Request $request)
    {
        return IgnoredUserResource::collection(IgnoredUser::where('ignored_by', $request->auth_user_id)->latest()->get())->additional([
            'result' => true
        ]);
    }

    public function add_to_ignore_list(Request $request)
    {
        if (User::find($request->user_id)) {

            $alreadyIgnored = IgnoredUser::where('user_id', $request->user_id)
                ->where('ignored_by', $request->auth_user_id)
                ->exists();
    
            if ($alreadyIgnored) {
                return response()->json(['status' => false, 'message' => 'This member is already ignored.']);
            }
    
            try {
                IgnoredUser::create($request->only('user_id') + [
                    'ignored_by' => $request->auth_user_id
                ]);
                return response()->json(['status' => true, 'message' => 'You have ignored this member']);
            } catch (\Throwable $th) {
                return response()->json(['status' => false, 'message' => 'Something went wrong']);
            }
        }
    
        return response()->json(['status' => false, 'message' => 'Invalid Member to ignore.']);
    }


    public function remove_from_ignored_list(Request $request)
    {
        $ignored_user = IgnoredUser::where('user_id', $request->user_id)->where('ignored_by', $request->auth_user_id)->first();
        if ($ignored_user) {
            IgnoredUser::destroy($ignored_user->id);
            return response()->json(['status'  => true, 'message' => 'You have removed this member from your ignored list']);
        }
        return response()->json(['status'  => false, 'message' => 'Something went wrong']);
    }
    
    
    public function report_member(Request $request)
    { 
        if (User::find($request->user_id)) {
            ReportedUser::create($request->only('reason') + [
                'user_id' => $request->user_id,
                'reported_by' => $request->auth_user_id
            ]);
            return response()->json(['status'  => true, 'message' => 'Reported to this member successfully.']);
        }
        return response()->json(['status'  => false, 'message' => 'Invalid Member to Report']);
    }

    
    
    
    
    
    
}