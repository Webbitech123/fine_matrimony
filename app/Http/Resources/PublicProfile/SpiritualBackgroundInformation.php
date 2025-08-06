<?php

namespace App\Http\Resources\PublicProfile;

use Illuminate\Http\Resources\Json\JsonResource;

class SpiritualBackgroundInformation extends JsonResource
{
    public function toArray($request)
    {
        return [
            'religion'       =>$this->religion->name ?? '',
            'caste'          =>$this->caste->name ?? '',
            'sub_caste'      =>$this->subCaste->name ?? '',
        ];
    }
}
