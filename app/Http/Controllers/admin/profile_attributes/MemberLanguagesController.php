<?php

namespace App\Http\Controllers\admin\profile_attributes;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\MemberLanguage;
use Redirect;
use Validator;

class MemberLanguagesController extends Controller
{
    
    public function index(Request $request)
    {
        $member_language    = MemberLanguage::latest();
        $member_language = $member_language->get();
        return view('admin.MemberLanguage.index', compact('member_language'));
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
        $member_language             = new MemberLanguage;
        $member_language->name       = $request->member_language;
        $member_language->status     = $request->status;

        if($member_language->save()){
            return redirect()->route('memberLanguages.index')->with('success', 'Member Language has been added successfully');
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
        $member_language = MemberLanguage::findOrFail(decrypt($id));
        return view('admin.MemberLanguage.edit',compact('member_language'));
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
        $member_language             = MemberLanguage::findOrFail($id);
        $member_language->name       = $request->member_language;
        $member_language->status     = $request->status;
        if ($member_language->save()) {
            return redirect()->route('memberLanguages.index')->with('success', 'Member Language have been updated successfully.');
        } else {
            return back()->with('error', 'Failed to update the Member Language details.');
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
        $subcaste = MemberLanguage::findOrFail($id);
    
        if ($subcaste->forceDelete()) {
            return redirect()
                ->route('memberLanguages.index')
                ->with('success', 'Member Language has been deleted successfully.');
        }
    
        return redirect()
            ->back()
            ->with('error', 'Failed to delete the Member Language. Please try again.');
    }



}
