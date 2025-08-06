<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FamilyType;
use Redirect;
use Validator;

class familyTypeController extends Controller
{
    
    public function index(Request $request)
    {
        $family_types    = FamilyType::latest();
        $family_types = $family_types->get();
        return view('admin.FamilyType.index', compact('family_types'));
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
        $family_types             = new FamilyType;
        $family_types->name       = $request->family_types;
        $family_types->status     = $request->status;

        if($family_types->save()){
            return redirect()->route('familyTypes.index')->with('success', 'family Type has been added successfully');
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
        $family_types = FamilyType::findOrFail(decrypt($id));
        return view('admin.FamilyType.edit',compact('family_types'));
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
        $family_types             = FamilyType::findOrFail($id);
        $family_types->name       = $request->family_types;
        $family_types->status     = $request->status;
        if ($family_types->save()) {
            return redirect()->route('familyTypes.index')->with('success', 'family Type have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the family Type details.');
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
        $subcaste = FamilyType::findOrFail($id);
    
        if ($subcaste->forceDelete()) {
            return redirect()
                ->route('familyTypes.index')
                ->with('success', 'family Type has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the family Type. Please try again.');
    }



}
