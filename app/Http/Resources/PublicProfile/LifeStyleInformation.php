<?php

namespace App\Http\Resources\PublicProfile;

use App\Models\Degree;

use Illuminate\Http\Resources\Json\JsonResource;

class LifeStyleInformation extends JsonResource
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
            'diet'       =>$this->diet ?? '',
            'drink'      =>$this->drink ?? '',
            'smoke'      =>$this->smoke ?? '',
        ];
    }
}
