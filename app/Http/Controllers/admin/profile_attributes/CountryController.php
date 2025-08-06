<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Country;
use Redirect;
use Validator;

class CountryController extends Controller
{
    
    public function index(Request $request)
    {
        $country    = Country::latest();
        $country = $country->get();
        return view('admin.countries.index', compact('country'));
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
        $country             = new Country;
        $country->name       = $request->country;
        $country->status     = $request->status;

        if($country->save()){
            return redirect()->route('countries.index')->with('success', 'country has been added successfully');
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
        $country = Country::findOrFail(decrypt($id));
        return view('admin.countries.edit',compact('country'));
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
        $country         = Country::findOrFail($id);
        $country->name       = $request->country;
        $country->status     = $request->status;
        if ($country->save()) {
            return redirect()->route('countries.index')->with('success', 'country have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the country details.');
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
        $country = Country::findOrFail($id);
        
        DB::beginTransaction();  
        
            try {
                $country = Country::findOrFail($id);  
        
                foreach ($country->states as $state) {
                    
                    $state->cities()->forceDelete();  
                }
        
                $country->states()->forceDelete();
        
                $country->forceDelete();
        
                DB::commit();  
        
                return redirect()
                    ->route('countries.index')
                    ->with('success', 'The Country has been deleted successfully.');
            } 
            catch (\Exception $e) {
                DB::rollBack();  
        
                dd($e->getMessage());  
        
                return redirect()
                    ->back()
                    ->with('success', 'Failed to delete the Country. Please try again.');
            }
    }



}
