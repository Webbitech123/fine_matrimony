<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\FamilyStatus;
use Redirect;
use Validator;

class familyStatusController extends Controller
{
    
    public function index(Request $request)
    {
        $family_status    = FamilyStatus::latest();
        $family_status = $family_status->get();
        return view('admin.FamilyStatus.index', compact('family_status'));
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
        $family_status             = new FamilyStatus;
        $family_status->name       = $request->family_status;
        $family_status->status     = $request->status;

        if($family_status->save()){
            return redirect()->route('familyStatuses.index')->with('success', 'Family Status has been added successfully');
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
        $family_status = FamilyStatus::findOrFail(decrypt($id));
        return view('admin.FamilyStatus.edit',compact('family_status'));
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
        $family_status             = FamilyStatus::findOrFail($id);
        $family_status->name       = $request->family_status;
        $family_status->status     = $request->status;
        if ($family_status->save()) {
            return redirect()->route('familyStatuses.index')->with('success', 'Family Status have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the Family Status details.');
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
        $subcaste = FamilyStatus::findOrFail($id);
    
        if ($subcaste->forceDelete()) {
            return redirect()
                ->route('familyStatuses.index')
                ->with('success', 'Family Status has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the Family Status. Please try again.');
    }



}
