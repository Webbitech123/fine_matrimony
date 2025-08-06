<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use App\Models\ExpressInterest;
use App\Models\ReportedUser;
use App\Models\Shortlist;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class ShortlistResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $user = User::find($this->user_id);
        if ($user != null) {
            
            $shortlist    = Shortlist::where('user_id', $this->user_id)->where('shortlisted_by', $request->auth_user_id)->first();
            
            $base_url = config('app.url'); 
            
            $default_photo = ($user->member && $user->member->gender == '2') 
                ? $base_url . '/default_images/female.png' 
                : $base_url . '/default_images/male.png';
        
            $photo_path = $this->user->photo 
                ? $base_url . '/profile_images/' . $this->user->photo 
                : $default_photo;

            return [
                'user_id'              => $this->user_id,
                'photo'                => $photo_path,
                'name'                 => $this->user->name,
                'user_unique_id'       => $this->user->user_unique_id,
                'age'                  => Carbon::parse($this->user->member->birthday)->age,
                'shortlist_status'     => $shortlist ? 1 : 0,
            ];
        }
    }
}
