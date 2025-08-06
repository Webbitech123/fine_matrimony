<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\Caste;
use App\Models\SubCaste;
use App\Models\State;
use App\Models\City;
use App\Models\Location;
use App\Models\Raasistar;
use App\Http\Resources\Dropdown\RaasiStarResource;

class DropdownController extends Controller
{
    public function getCastes(Request $request)
    {
        $castes = Caste::where('religion_id', $request->religion_id)->get();
        return response()->json($castes);
    }

    public function getSubCastes(Request $request)
    {
        $subCastes = SubCaste::where('caste_id', $request->caste_id)->get();
        return response()->json($subCastes);
    }
    
    public function getStates($countryId)
    {
        $states = State::where('country_id', $countryId)->get(['id', 'name']);
        return response()->json($states);
    }

    public function getCities($stateId)
    {
        $cities = City::where('state_id', $stateId)->get(['id', 'name']);
        return response()->json($cities);
    }
    
    public function getLocations($cityId)
    {
        $locations = Location::where('city_id', $cityId)->get();
        return response()->json($locations);
    }
    
    public function getLocationPincode($locationId)
    {
        $location = Location::find($locationId);
        return response()->json(['pincode' => $location->pincode ?? '']);
    }
    
    public function getMoonSign($sunSignId)
    {
        return RaasiStarResource::collection(Raasistar::where('raasi_id',$sunSignId)->get());
    }

}
