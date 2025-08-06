<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Dropdown\CountryResource;
use App\Http\Resources\Dropdown\StateResource;
use App\Http\Resources\Dropdown\CityResource;
use App\Http\Resources\Dropdown\ReligionResource;
use App\Http\Resources\Dropdown\CasteResource;
use App\Http\Resources\Dropdown\SubcasteResource;
use App\Http\Resources\Dropdown\ProfileForResource;
use App\Http\Resources\Dropdown\MaritalStatusResource;
use App\Http\Resources\Dropdown\DoshamResource;
use App\Http\Resources\Dropdown\DegreeResource;
use App\Http\Resources\Dropdown\EmployedInResource;
use App\Http\Resources\Dropdown\OccupationResource;
use App\Http\Resources\Dropdown\SectorResource;
use App\Http\Resources\Dropdown\FamilyTypeResource;
use App\Http\Resources\Dropdown\FamilyValueResource;
use App\Http\Resources\Dropdown\FamilyStatusResource;
use App\Http\Resources\Dropdown\RaasiResource;
use App\Http\Resources\Dropdown\StarResource;
use App\Http\Resources\Dropdown\RaasiStarResource;
use App\Http\Resources\Dropdown\LagnamResource;
use App\Http\Resources\Dropdown\LocationResource;
use App\Models\Location;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use App\Models\Religion;
use App\Models\Caste;
use App\Models\SubCaste;
use App\Models\ProfileFor;
use App\Models\MaritalStatus;
use App\Models\Dosham;
use App\Models\Degree;
use App\Models\EmployedIn;
use App\Models\Occupation;
use App\Models\Sector;
use App\Models\FamilyType;
use App\Models\FamilyValue;
use App\Models\FamilyStatus;
use App\Models\Raasi;
use App\Models\Star;
use App\Models\Raasistar;
use App\Models\Lagnam;
use Illuminate\Http\Request;

class DropdownController extends Controller
{
    public function region_dropdown(){
        $data['country_list']         = CountryResource::collection(Country::get());
        $data['state_list']           = StateResource::collection(State::get());
        $data['city_list']            = CityResource::collection(City::get());
        $data['location_list']        = LocationResource::collection(Location::get());
        
        $data['religion_list']        = ReligionResource::collection(Region::get());
        $data['caste_list']           = CasteResource::collection(Caste::get());
        $data['subcaste_list']        = SubcasteResource::collection(SubCaste::get());
        
        $data['profile_for']          = ProfileForResource::collection(ProfileFor::get());
        $data['marital_status']       = MaritalStatusResource::collection(MaritalStatus::get());
        $data['dosham_list']          = DoshamResource::collection(Dosham::get());
        $data['degree_list']          = DegreeResource::collection(Degree::get());
        $data['employed_in_list']     = EmployedInResource::collection(EmployedIn::get());
        $data['occupation_list']      = OccupationResource::collection(Occupation::get());
        $data['sector_list']          = SectorResource::collection(Sector::get());
        $data['family_type']          = FamilyTypeResource::collection(FamilyType::get());
        $data['family_value']         = FamilyValueResource::collection(FamilyValue::get());
        $data['family_status']        = FamilyStatusResource::collection(FamilyStatus::get());
        $data['raasi_list']           = RaasiResource::collection(Raasi::all());
        $data['lagnam_list']          = LagnamResource::collection(Lagnam::all());
        
        return $this->response_data($data);
    }
    
    //region
    
    public function country_list(){
        return CountryResource::collection(Country::get());
    }
    public function state_list($id){
        return StateResource::collection(State::where('country_id',$id)->get());
    }
    public function city_list($id){
        return CityResource::collection(City::where('state_id',$id)->get());
    }
    public function location_list($id){
        return LocationResource::collection(Location::where('city_id',$id)->get());
    }
    
    
    
    //spritual background
    
    public function religion_list(){
        return ReligionResource::collection(Religion::get());
    }
    public function caste_list($id){
        return CasteResource::collection(Caste::where('religion_id',$id)->get());
    }
    public function subcaste_list($id){
        return SubcasteResource::collection(SubCaste::where('caste_id',$id)->get());
    }
    
    
    //others
    
    public function profile_for(){
        return ProfileForResource::collection(ProfileFor::get());
    }
    public function marital_status(){
        return MaritalStatusResource::collection(MaritalStatus::get());
    }
    public function dosham_list(){
        return DoshamResource::collection(Dosham::get());
    }
    public function degree_list(){
        return DegreeResource::collection(Degree::get());
    }
    public function employed_in_list(){
        return EmployedInResource::collection(EmployedIn::get());
    }
    public function occupation_list(){
        return OccupationResource::collection(Occupation::get());
    }
    public function sector_list(){
        return SectorResource::collection(Sector::get());
    }
    public function family_status(){
        return FamilyStatusResource::collection(FamilyStatus::get());
    }
    public function family_value(){
        return FamilyValueResource::collection(FamilyValue::get());
    }
    public function family_type(){
        return FamilyTypeResource::collection(FamilyType::get());
    }
    public function raasi_list(){
        return RaasiResource::collection(Raasi::all());
    }
    public function star_list($id){
        return RaasiStarResource::collection(Raasistar::where('raasi_id',$id)->get());
    }
    public function lagnam_list(){
        return LagnamResource::collection(Lagnam::all());
    }

    
}
