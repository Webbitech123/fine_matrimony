<?php

namespace App\Http\Resources\PublicProfile;

use App\Models\Occupation;
use App\Models\Sector;

use Illuminate\Http\Resources\Json\JsonResource;

class CareerInformation extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $occupation = Occupation::where('occupation_id',$this->occupation)->first();
        $sector     = Sector::where('id',$this->sector_id)->first();
        
        return [
            'occupation'           =>$occupation->occupation ?? '',
            'sector'               =>$sector->name ?? '',
            'company_department'   =>$this->company_department ?? '',
            'designation'          =>$this->designation ?? '',
            'monthly_income'       =>$this->monthly_income ?? '',
            'transferable_job'     =>$this->transferable_job ?? '',
        ];
    }
}
