<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FamilyValue;
use Redirect;
use Validator;

class familyValueController extends Controller
{
    
    public function index(Request $request)
    {
        $family_values    = FamilyValue::latest();
        $family_values = $family_values->get();
        return view('admin.FamilyValue.index', compact('family_values'));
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
        $family_values             = new FamilyValue;
        $family_values->name       = $request->family_values;
        $family_values->status     = $request->status;

        if($family_values->save()){
            return redirect()->route('familyValues.index')->with('success', 'Family Values has been added successfully');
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
        $family_values = FamilyValue::findOrFail(decrypt($id));
        return view('admin.FamilyValue.edit',compact('family_values'));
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
        $family_values             = FamilyValue::findOrFail($id);
        $family_values->name       = $request->family_values;
        $family_values->status     = $request->status;
        if ($family_values->save()) {
            return redirect()->route('familyValues.index')->with('success', 'Family Values have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the Family Values details.');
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
        $subcaste = FamilyValue::findOrFail($id);
    
        if ($subcaste->forceDelete()) {
            return redirect()
                ->route('familyValues.index')
                ->with('success', 'Family Values has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the Family Values. Please try again.');
    }



}
