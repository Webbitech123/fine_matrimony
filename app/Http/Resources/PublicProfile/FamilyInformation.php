<?php

namespace App\Http\Resources\PublicProfile;

use Illuminate\Http\Resources\Json\JsonResource;

class FamilyInformation extends JsonResource
{
    public function toArray($request)
    {
        return [
            'family_status'         =>$this->familyStatus->name ?? '',
            'family_value'          =>$this->familyValue->name ?? '',
            'family_type'           =>$this->familyType->name ?? '',
            'poorvikam'             =>$this->poorvikam ?? '',
            'about_family'          =>$this->about_family ?? '',
            'father'                =>$this->father ?? '',
            'father_occ_details'    =>$this->father_occ_details ?? '',
            'mother'                =>$this->mother ?? '',
            'mother_occ_details'    =>$this->mother_occ_details ?? '',
            'no_of_sister'          =>$this->no_of_sister ?? '',
            'no_of_sister_married'  =>$this->no_of_sister_married ?? '',
            'no_of_brother'         =>$this->no_of_brother ?? '',
            'no_of_brother_married' =>$this->no_of_brother_married ?? '',
        ];
    }
}
