<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Religion;
use Redirect;
use Validator;

class ReligionController extends Controller
{
    
    public function index(Request $request)
    {
        $religion    = Religion::latest();
        $religion = $religion->get();
        return view('admin.religions.index', compact('religion'));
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
        $religion             = new Religion;
        $religion->name       = $request->religion;
        $religion->status     = $request->status;

        if($religion->save()){
            return redirect()->route('religions.index')->with('success', 'Religion has been added successfully');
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
        $religion = Religion::findOrFail(decrypt($id));
        return view('admin.religions.edit',compact('religion'));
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
        $religion         = Religion::findOrFail($id);
        $religion->name       = $request->religion;
        $religion->status     = $request->status;
        if ($religion->save()) {
            return redirect()->route('religions.index')->with('success', 'Religion have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the religion details.');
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
        DB::beginTransaction();  
    
        try {
            $religion = Religion::findOrFail($id);  
    
            foreach ($religion->castes as $caste) {
                
                $caste->subCastes()->forceDelete();  
            }
    
            $religion->castes()->forceDelete();
    
            $religion->forceDelete();
    
            DB::commit();  
    
            return redirect()
                ->route('religions.index')
                ->with('success', 'The Religion has been deleted successfully.');
        } 
        catch (\Exception $e) {
            DB::rollBack();  
    
            dd($e->getMessage());  
    
            return redirect()
                ->back()
                ->with('success', 'Failed to delete the Religion. Please try again.');
        }
    }





}
