<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Location;
use App\Models\State;
use App\Models\City;
use Redirect;
use Validator;

class LocationController extends Controller
{
    
    public function index(Request $request)
    {
        $location    = Location::latest();
        $location = $location->get();
        return view('admin.locations.index', compact('location'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // print_r($request->all()); exit();
        $location              = new Location;
        $location->country_id  = $request->country;
        $location->state_id    = $request->state;
        $location->city_id     = $request->city;
        $location->name        = $request->name;
        $location->pincode     = $request->pincode;
        

        if($location->save()){
            return redirect()->route('locations.index')->with('success', 'Location has been added successfully');
        } else {
            return back();
        }

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $location = Location::findOrFail(decrypt($id));
        return view('admin.locations.edit',compact('location'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        // print_r($request->all()); exit();
        $location              = Location::findOrFail($id);
        $location->country_id  = $request->country;
        $location->state_id    = $request->state;
        $location->city_id     = $request->city;
        $location->name        = $request->name;
        $location->pincode     = $request->pincode;
    
        if ($location->save()) {
            return redirect()->route('locations.index')->with('success', 'Location have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the location details.');
        }
    }


    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
    
        if ($location->forceDelete()) {
            return redirect()
                ->route('locations.index')
                ->with('success', 'Location has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the Location. Please try again.');
    }

    
    public function getStates($countryId)
    {
        $states = State::where('country_id', $countryId)->get();
        return response()->json($states);
    }

    public function getCities($stateId)
    {
        $cities = City::where('state_id', $stateId)->get();
        return response()->json($cities);
    }
    
    
    


    


}
