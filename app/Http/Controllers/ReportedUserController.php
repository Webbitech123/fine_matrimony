<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use App\Services\SmsService;
use Dompdf\Dompdf;
use Carbon\Carbon;
use Validator;
use Mail;
use PDF;

use App\Models\User;
use App\Models\Member;
use App\Models\TempUser;
use App\Models\ReportedUser;
use App\Models\Address;


class ReportedUserController extends Controller
{
    
    public function index()
    {
        //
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
        $report_member             = new ReportedUser;
        $report_member->user_id    = $request->member_id;
        $report_member->reported_by= Auth::user()->id;
        $report_member->reason     = $request->reason;
        if($report_member->save()){
            
          session()->flash('success', 'Reported to this member successfully');
          return back();
        }
        else {
          session()->flash('error', 'Sorry! Something went wrong');
          return back();
        }
    }

    /*public function reported_members($id)
    {
      $reports       = ReportedUser::latest();
      if($id != 'all')
      {
        $reports  = $reports->where('user_id',$id);
      }
      $reports       = $reports->get();
      return view('admin.members.reported_members', compact('reports'));
    }*/
    
    
    public function reported_members($id)
    {
        $reports = ReportedUser::latest();
    
        if ($id != 'all') {
            $reports = $reports->where('user_id', $id);
        }
    
        // Get the authenticated user's permanent address
        $user_address = Address::where('user_id', Auth::id())
                               ->where('type', 'permanent')
                               ->first();
    
        if ($user_address) {
            // Filter reports by users with the same address
            $reports = $reports->whereIn('user_id', function ($query) use ($user_address) {
                $query->select('user_id')
                      ->from('addresses')
                       ->where('type', 'permanent')
                       ->where('country_id', $user_address->country_id)
                       ->where('state_id', $user_address->state_id)
                       ->where('city_id', $user_address->city_id)
                       ->where('location_id', $user_address->location_id); 
            });
        }
    
        $reports = $reports->get();
        return view('admin.members.reported_members', compact('reports'));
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
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
      if(ReportedUser::destroy($id)){
          session()->flash('success', 'Report deleted successfully');
          return redirect()->route('reported_members','all');
      }
      else {
          session()->flash('success', 'Sorry! Something went wrong.');
          return back();
      }
    }


}