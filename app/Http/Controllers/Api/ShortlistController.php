<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\User;
use App\Models\Shortlist;
use Illuminate\Http\Request;
use App\Http\Resources\ShortlistResource;

class ShortlistController extends Controller
{
    
    public function my_shortlists(Request $request)
    {
        $shortlists = Shortlist::where('shortlisted_by', $request->auth_user_id)
            ->whereNotIn("user_id", function ($query) use ($request) {
                $query->select('user_id')
                    ->from('ignored_users')
                    ->where('ignored_by', $request->auth_user_id)
                    ->orWhere('user_id', $request->auth_user_id);
            })
            ->whereNotIn("user_id", function ($query) use ($request) {
                $query->select('ignored_by')
                    ->from('ignored_users')
                    ->where('ignored_by', $request->auth_user_id)
                    ->orWhere('user_id', $request->auth_user_id);
            })
            ->latest()
            ->get();
    
        return ShortlistResource::collection($shortlists)->additional([
            'result' => true,
        ]);
    }


    public function add_to_shortlist(Request $request)
    {
        if(User::find($request->user_id)){
            if (!Shortlist::where('user_id',$request->user_id)->where('shortlisted_by',$request->auth_user_id)->first()) {
                Shortlist::create($request->only('user_id') + [
                    'shortlisted_by' => $request->auth_user_id
                ]);
                return response()->json(['status'  => true, 'message' => 'You Have Shortlisted This Member']);
            }
            return response()->json(['status'  => true, 'message' => 'You Have already added This Member']);
        }
        return response()->json(['status'  => false, 'message' => 'Invalid Member to Shortlist.']);
    }
    
    
    public function remove_from_shortlist(Request $request)
    {
        $shortlist = Shortlist::where('user_id', $request->user_id)->where('shortlisted_by', $request->auth_user_id)->first();
        if($shortlist){
            Shortlist::destroy($shortlist->id);
            return response()->json(['status'  => true, 'message' => 'You Have Removed This Member From Your Shortlist.']);
        }
        else
        {
            return response()->json(['status'  => false, 'message' => 'Invalid Information.']);
        }

    }
    
}
