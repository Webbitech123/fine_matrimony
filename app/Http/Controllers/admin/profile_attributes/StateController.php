<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\State;
use Redirect;
use Validator;

class StateController extends Controller
{
    
    public function index(Request $request)
    {
        $state    = State::latest();
        $state = $state->get();
        return view('admin.states.index', compact('state'));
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
        $state             = new State;
        $state->country_id = $request->country;
        $state->name       = $request->state;
        $state->status     = $request->status;

        if($state->save()){
            return redirect()->route('states.index')->with('success', 'State has been added successfully');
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
        $state = State::findOrFail(decrypt($id));
        return view('admin.states.edit',compact('state'));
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
        $state             = State::findOrFail($id);
        $state->country_id = $request->country;
        $state->name       = $request->state;
        $state->status     = $request->status;
    
        if ($state->save()) {
            return redirect()->route('states.index')->with('success', 'State have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the state details.');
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
        $state = State::findOrFail($id);
    
        $state->cities()->delete();
    
        if ($state->delete()) {
            return redirect()
                ->route('states.index')
                ->with('success', 'Caste has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the Caste. Please try again.');
    }


}
