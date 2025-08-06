<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackagePayment;
use App\Models\MembersImport;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use App\Models\ProfileFor;
use Auth;
use Session;
use Mail;
use PDF;
use Excel;

class MemberBulkAddController extends Controller
{

    public function index()
    {
        return view('admin.members.bulk_member.index');
    }

    public function pdf_download_profile_for()
    {
        $profile_for_all = ProfileFor::all();

        return PDF::loadView('admin.members.bulk_member.profile_for_download',[
            'profile_for_all' => $profile_for_all,
        ])->download('Profile-for.pdf');
    }
    
    public function pdf_download_free_member()
    {
        $on_behalves = User::leftJoin('members', 'users.id', '=', 'members.user_id')
        ->leftJoin('packages', 'members.current_package_id', '=', 'packages.id')
             ->select('users.*', 'members.*', 'packages.name as package_name', 'packages.price as package_price')
             ->where('users.membership', 1)
             ->where('users.id', '!=', 1)
             ->get();
             
             $count = $on_behalves->count();

        return PDF::loadView('admin.members.bulk_member.free_member_download',[
            'on_behalves' => $on_behalves,
            'count' => $count
        ], [], [])->download('Free-member.pdf');
    }  
   
    
    public function pdf_download_premium_member()
    {
        $on_behalves = User::leftJoin('members', 'users.id', '=', 'members.user_id')
        ->leftJoin('packages', 'members.current_package_id', '=', 'packages.id')
             ->select('users.*', 'members.*', 'packages.name as package_name', 'packages.price as package_price')
             ->where('users.membership', 2)
             ->where('users.id', '!=', 1)
             ->get();
             
             $count = $on_behalves->count();

        return PDF::loadView('admin.members.bulk_member.premium_member_download',[
            'on_behalves' => $on_behalves,
            'count' => $count
        ], [], [])->download('Premium-member.pdf');
    }  
    
    
    
    public function excel_download_free_member(Request $request) {
        
        // print_r($request->all()); exit();
        $fromDate = $request->input('fromDate');
        $toDate = $request->input('toDate');
    
        return Excel::download(new ProductsExport($fromDate, $toDate), 'Free-member.xlsx');
    }
        
        
        
    public function excel_download_premium_member(Request $request){
            $fromDate = $request->input('fromDate');
            $toDate = $request->input('toDate');
        return Excel::download(new PremuimExport($fromDate, $toDate), 'Premium-member.xlsx');
    }
    
    

    public function pdf_download_package()
    {
        $packages = Package::where('active', 1)->get();
    
        return PDF::loadView('admin.members.bulk_member.package_download', [
            'packages' => $packages,
        ])->download('packages.pdf');
    }


    public function bulk_upload(Request $request)
    {
        if($request->hasFile('bulk_file')){
            Excel::import(new MembersImport, request()->file('bulk_file'));
        }
        return back()->with('success', 'Members imported successfully');
    }
    
    
    
}
