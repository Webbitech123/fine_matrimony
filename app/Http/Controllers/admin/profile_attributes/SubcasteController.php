<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Religion;
use App\Models\Caste;
use App\Models\SubCaste;
use Redirect;
use Validator;

class SubcasteController extends Controller
{
    
    public function index(Request $request)
    {
        $subcaste    = SubCaste::latest();
        $subcaste = $subcaste->get();
        return view('admin.subcastes.index', compact('subcaste'));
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
        $subcaste              = new SubCaste;
        $subcaste->religion_id = $request->religion;
        $subcaste->caste_id    = $request->caste;
        $subcaste->name        = $request->subcaste;
        $subcaste->status      = $request->status;
        

        if($subcaste->save()){
            return redirect()->route('subcastes.index')->with('success', 'SubCaste has been added successfully');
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
        $subcaste = SubCaste::findOrFail(decrypt($id));
        return view('admin.subcastes.edit',compact('subcaste'));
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
        $subcaste              = SubCaste::findOrFail($id);
        $subcaste->religion_id  = $request->religion;
        $subcaste->caste_id    = $request->caste;
        $subcaste->name        = $request->subcaste;
        $subcaste->status      = $request->status;
    
        if ($subcaste->save()) {
            return redirect()->route('subcastes.index')->with('success', 'SubCaste have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the subcaste details.');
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
        $subcaste = SubCaste::findOrFail($id);
    
        if ($subcaste->forceDelete()) {
            return redirect()
                ->route('subcastes.index')
                ->with('success', 'The SubCaste has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the SubCaste. Please try again.');
    }




    
    public function getCaste($religion)
    {
        $castes = Caste::where('religion_id', $religion)->where('status', 1)->get();
        return response()->json($castes);
    }
    

 
    


}
