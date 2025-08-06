<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use App\Models\ExpressInterest;
use App\Models\User;
use Illuminate\Http\Resources\Json\JsonResource;

class MyInterestResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $interest = ExpressInterest::find($this->id);
        $user = User::find($interest->user_id);
        if ($user != null && $user->member) {
            
            $base_url = config('app.url'); 
            
            $default_photo = ($user->member && $user->member->gender == '2') 
                ? $base_url . '/default_images/female.png' 
                : $base_url . '/default_images/male.png';
        
            $photo_path = $user->photo 
                ? $base_url . '/profile_images/' . $user->photo 
                : $default_photo;

            return [
                'user_id'              => $interest->user_id,
                'photo'                => $photo_path,
                'name'                 => $interest->user->name,
                'user_unique_id'       => $interest->user->user_unique_id,
                'age'                  => Carbon::parse($interest->user->member->birthday)->age,
                'status'               => $interest->status == 1 ? 'Approved' : 'Pending',
            ];
        }
    }
}
