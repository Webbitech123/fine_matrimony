<?php

namespace App\Http\Resources\PublicProfile;


use Illuminate\Http\Resources\Json\JsonResource;

class AddressInformation extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id'           =>$this->id ?? '',
            'user_id'      =>$this->user_id ?? '',
            'country'      =>$this->country->name ?? '',
            'state'        =>$this->state->name ?? '',
            'city'         =>$this->city->name ?? '',
            'location'     =>$this->location->name ?? '',
            'pincode'      =>$this->pincode ?? '',
        ];
    }
}
