<?php

namespace App\Http\Resources\PublicProfile;

use App\Models\Occupation;
use App\Models\Sector;
use App\Models\MaritalStatus;
use App\Models\Degree;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\FamilyStatus;
use App\Models\FamilyType;

use Illuminate\Http\Resources\Json\JsonResource;

class PartnerPreferenceInformation extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $marital_status = MaritalStatus::where('id',$this->marital_status)->first();
        $degree         = Degree::where('degree_id',$this->degree)->first();
        $occupation     = Occupation::where('occupation_id',$this->occupation)->first();
        $sector         = Sector::where('id',$this->sector)->first();
        $country        = Country::where('id',$this->country)->first();
        $state          = State::where('id',$this->state)->first();
        $city           = City::where('id',$this->city)->first();
        $family_status  = FamilyStatus::where('id',$this->family_status)->first();
        $family_type    = FamilyType::where('id',$this->family_type)->first();
        
        return [
            'marital_status'       =>$marital_status->name ?? '',
            'degree'               =>$degree->degree_name ?? '',
            'occupation'           =>$occupation->occupation ?? '',
            'sector'               =>$sector->name ?? '',
            'country'              =>$country->name ?? '',
            'state'                =>$state->name ?? '',
            'city'                 =>$city->name ?? '',
            'body_type'            =>$this->body_type ?? '',
            'physical_status'      =>isset($this->physical_status) ? ($this->physical_status == 1 ? 'Normal' : 'Physically Challenged') : '',
            'complexion'           =>$this->complexion ?? '',
            'dosham'               =>isset($this->dosham) ? ($this->dosham == 0 ? 'No' : ($this->dosham == 1 ? 'Yes' : 'Doesn\'t Matter')) : '',
            'family_status'        =>$family_status->name ?? '',
            'family_type'          =>$family_type->name ?? '',
            'diet_habit'           =>$this->diet_habit ?? '',
            'smoking_habit'        =>$this->smoking_habit ?? '',
            'drinking_habit'       =>$this->drinking_habit ?? '',
        ];
    }
}
