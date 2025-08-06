<?php

namespace App\Http\Resources\PublicProfile;

use App\Http\Resources\Profile\profileForResource;
use App\Models\ProfileFor;
use App\Models\Shortlist;
use App\Models\ExpressInterest;
use App\Models\ReportedUser;
use Illuminate\Http\Resources\Json\JsonResource;
use Carbon\Carbon;



class BasicInformation extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        $age               = Carbon::parse($this->member->birthday)->age;
        $profile_for       = ProfileFor::where('id',$this->member->on_behalves_id)->first();
        $shortlist         = Shortlist::where('user_id', $this->id)->where('shortlisted_by', $request->auth_user_id)->first();
        $do_interest       = ExpressInterest::where('user_id', $this->id)->where('interested_by', $request->auth_user_id)->first();
        $received_interest = ExpressInterest::where('user_id', $request->auth_user_id)->where('interested_by', $this->id)->first();
        $profile_reported  = ReportedUser::where('user_id', $this->id)->where('reported_by', $request->auth_user_id)->first();
        
        return [
            'name'                 => $this->name ?? '',
            'age'                  => $age,
            'date_of_birth'        => $this->member->birthday,
            'profile_for'          => $profile_for->name ?? '',
            'gender'               => $this->member->gender == 1 ? "Male" : "Female",
            'phone'                => $this->phone ?? "",
            'email'                => $this->email ?? "",
            'alt_phone'            => $this->alt_phone ?? "",
            'maritial_status'      =>  ($this->member->marital_status !== null) ? $this->member->marital_status->name : '',
            'photo'                => $this->photo ? url('profile_images/' . $this->photo) : '',
            'interest_status'      => ($do_interest && $do_interest->status == 1) || 
                                      ($received_interest && $received_interest->status == 1) 
                                      ? 'Accepted' 
                                      : ($do_interest ? 'Sent Interest' : ($received_interest ? 'Received Interest' : 'No Interest')),
            'shortlist_status'     => $shortlist ? 1 : 0,
            'report_status'        => $profile_reported ? true : false,

        ];
    }
}
