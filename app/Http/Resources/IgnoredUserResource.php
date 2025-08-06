<?php

namespace App\Http\Resources;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;

class IgnoredUserResource extends JsonResource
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
            
        $base_url = config('app.url'); 
            
        $default_photo = ($user->member && $user->member->gender == '2') 
            ? $base_url . '/default_images/female.png' 
            : $base_url . '/default_images/male.png';
    
        $photo_path = $this->user->photo 
            ? $base_url . '/profile_images/' . $this->user->photo 
            : $default_photo;
                
        return [
            'user_id'        => $this->user_id,
            'photo'          => $photo_path,
            'name'           => $this->user->name,
            'user_unique_id' => $this->user->user_unique_id,
            'age'            => Carbon::parse($this->user->member->birthday)->age,
        ];
    }
    }
}
