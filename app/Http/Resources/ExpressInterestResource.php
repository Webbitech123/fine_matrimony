<?php

namespace App\Http\Resources;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class ExpressInterestResource extends JsonResource
{
    public function toArray($request)
    {
        $interested_by = User::find($this->interested_by);
        if ($interested_by != null) {
            
            $base_url = config('app.url'); 
            
            $default_photo = ($interested_by->member && $interested_by->member->gender == '2') 
                ? $base_url . '/default_images/female.png' 
                : $base_url . '/default_images/male.png';
        
            $photo_path = $interested_by->photo 
                ? $base_url . '/profile_images/' . $interested_by->photo 
                : $default_photo;
            
            return [
                'id'                   => $this->id,
                'user_id'              => $this->interested_by,
                'photo'                => $photo_path,
                'user_unique_id'       => $interested_by->user_unique_id,
                'name'                 => $interested_by->name,
                'age'                  => Carbon::parse($interested_by->member->birthday)->age,
                'status'               => $this->status == 1 ? 'Approved' : 'Pending'
            ];
        }
    }
}
