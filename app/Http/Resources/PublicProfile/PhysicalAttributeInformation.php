<?php

namespace App\Http\Resources\PublicProfile;

use Illuminate\Http\Resources\Json\JsonResource;

class PhysicalAttributeInformation extends JsonResource
{
    public function toArray($request)
    {
        return [
            'height'          =>$this->height ?? '',
            'weight'          =>$this->weight ?? '',
            'complexion'      =>$this->complexion ?? '',
            'blood_group'     =>$this->blood_group ?? '',
            'body_type'       =>$this->body_type ?? '',
            'physical_status' =>$this->physical_status ?? '',
            'disability'      =>$this->disability ?? '',
        ];
    }
}
