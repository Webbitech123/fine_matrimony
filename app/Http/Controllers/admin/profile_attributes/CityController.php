<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\City;
use App\Models\State;
use App\Models\Town;
use App\Models\Area;
use App\Models\Garbage;
use App\Models\Water;
use Redirect;
use Validator;

class CityController extends Controller
{
    
    public function index(Request $request)
    {
        $city    = City::latest();
        $city = $city->get();
        return view('admin.cities.index', compact('city'));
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
        $city              = new City;
        $city->country_id  = $request->country;
        $city->state_id    = $request->state;
        $city->name        = $request->city;
        $city->status      = $request->status;
        

        if($city->save()){
            return redirect()->route('cities.index')->with('success', 'city has been added successfully');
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
        $city = City::findOrFail(decrypt($id));
        return view('admin.cities.edit',compact('city'));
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
        $city              = City::findOrFail($id);
        $city->country_id  = $request->country;
        $city->state_id    = $request->state;
        $city->name        = $request->city;
        $city->status      = $request->status;
    
        if ($city->save()) {
            return redirect()->route('cities.index')->with('success', 'City have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the city details.');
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
        $city = City::findOrFail($id);
    
        if ($city->forceDelete()) {
            return redirect()
                ->route('cities.index')
                ->with('success', 'City has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the City. Please try again.');
    }

    
    public function getStates($country_id)
    {
        $states = State::where('country_id', $country_id)->where('status', 1)->get();
        return response()->json($states);
    }
    
    
    public function getcities($stateId)
    {
        $cities = City::where('state_id', $stateId)->where('status', 1)->get();
        return response()->json($cities);
    }
    
    
    


    


}
