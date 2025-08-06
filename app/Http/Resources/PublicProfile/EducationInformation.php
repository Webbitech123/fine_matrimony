<?php

namespace App\Http\Resources\PublicProfile;

use App\Models\Degree;

use Illuminate\Http\Resources\Json\JsonResource;

class EducationInformation extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $degree = Degree::where('degree_id',$this->degree)->first();
        
        return [
            'degree'           =>$degree->degree_name ?? '',
            'institution'      =>$this->institution ?? '',
            'education_details'=>$this->education_details ?? '',
        ];
    }
}
