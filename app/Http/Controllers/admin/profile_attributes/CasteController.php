<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Religion;
use App\Models\Caste;
use Redirect;
use Validator;

class CasteController extends Controller
{
    
    public function index(Request $request)
    {
        $caste    = Caste::latest()->get();
        $religion = Religion::where('status',1)->latest()->get();
        
        return view('admin.castes.index', compact('caste','religion'));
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
        $caste             = new Caste;
        $caste->religion_id = $request->religion;
        $caste->name       = $request->caste;
        $caste->status     = $request->status;

        if($caste->save()){
            return redirect()->route('castes.index')->with('success', 'Caste has been added successfully');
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
        $caste = Caste::findOrFail(decrypt($id));
        return view('admin.castes.edit',compact('caste'));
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
        $caste             = Caste::findOrFail($id);
        $caste->religion_id = $request->religion;
        $caste->name       = $request->caste;
        $caste->status     = $request->status;
    
        if ($caste->save()) {
            return redirect()->route('castes.index')->with('success', 'Caste has been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the caste details.');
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
        $caste = Caste::findOrFail($id);
    
        $caste->subCastes()->delete();
    
        if ($caste->delete()) {
            return redirect()
                ->route('castes.index')
                ->with('success', 'Caste has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the Caste. Please try again.');
    }



}
