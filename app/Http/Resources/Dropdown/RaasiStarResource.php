<?php

namespace App\Http\Resources\Dropdown;

use App\Models\Star;
use Illuminate\Http\Resources\Json\JsonResource;

class RaasiStarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $star_id = $this->star_id;
         $star = Star::where('star_id',$star_id)->get();
       foreach($star as $user_star){
            // return parent::toArray($request);
        return [
            'id'=> $user_star->star_id,
            'name' => $user_star ? $user_star->star : null,
             
        ];
        
       }
       
    }
}
