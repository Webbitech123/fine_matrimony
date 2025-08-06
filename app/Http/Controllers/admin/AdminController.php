<?php

namespace App\Http\Controllers\admin;

use App\Models\DashboardSetting;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Dompdf\Dompdf;
use Mail;

use App\Models\MembersImport;
use App\Models\User;
use App\Models\Member;
use App\Models\ProductsExport;
use App\Models\PremuimExport;
use PDF;
use Excel;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin.index');
    }


    public function admin_login(Request $request)
    {
        $email    = $request->email;
        $password = $request->password;

        $admin = User::where('email', $email)
            ->where(function ($query) {
                $query->where('user_type', 'admin')
                    ->where('deleted', '0')
                    ->orWhere('user_type', 'staff');
            })
            ->first();

        if ($admin) {
            $hashedPassword = $admin->password;
            if (Hash::check($password, $hashedPassword)) {
                Auth::login($admin);
                return redirect()->route('admin.dashboard');
            } else {
                return redirect()->route('admin')->with('error', 'Invalid password.');
            }
        } else {
            return redirect()->route('admin')->with('error', 'User not Found');
        }
    }


    public function headerUpdate(Request $request)
    {
        $user = User::where('user_type', 'admin')->where('deleted', '0')->where('id', '1')->first();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('pages'), $fileName);
            $user->header_logo = $fileName;
        }

        $user->save();
        if ($user) {
            return redirect()->route('admin.header')->with('success', 'Header details has been updated successfully')->with('refresh', true);
        }
    }



    public function footerUpdate(Request $request)
    {
        $user = User::where('user_type', 'admin')->where('deleted', '0')->where('id', '1')->first();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $fileName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('pages'), $fileName);
            $user->footer_logo = $fileName;
        }

        $user->save();
        if ($user) {
            return redirect()->route('admin.footer')->with('success', 'Footer details has been updated successfully')->with('refresh', true);
        }
    }



    public function privacyPolicyUpdate(Request $request)
    {
        $user = User::where('user_type', 'admin')->where('deleted', '0')->where('id', '1')->first();
        $user->privacy_policy = $request->privacy_policy;


        $user->save();
        if ($user) {
            return redirect()->route('admin.privacy_policy')->with('success', 'Privacy policy has been updated successfully')->with('refresh', true);
        }
    }
    public function teamsConditionsUpdate(Request $request)
    {
        $user = User::where('user_type', 'admin')->where('deleted', '0')->where('id', '1')->first();
        $user->teams_conditions = $request->teams_conditions;


        $user->save();
        if ($user) {
            return redirect()->route('admin.teams_conditions')->with('success', 'Teams and conditions has been updated successfully')->with('refresh', true);
        }
    }


    public function user_report()
    {
        return view('admin.report');
    }



    public function admin_logout()
    {
        Auth::logout();

        return redirect()->route('admin');
    }


    public function pdf_download_free_member()
    {
        $free_members = User::leftJoin('members', 'users.id', '=', 'members.user_id')
            ->leftJoin('packages', 'members.current_package_id', '=', 'packages.id')
            ->select('users.*', 'members.*', 'packages.name as package_name', 'packages.price as package_price')
            ->where('users.membership', 1)
            ->where('users.id', '!=', 1)
            ->where('users.user_type', '=', 'user')
            ->get();

        $count = $free_members->count();

        return PDF::loadView('admin.members.bulk_member.free_member_download', [
            'free_members' => $free_members,
            'count' => $count
        ])->download('Free-member.pdf');
    }


    public function pdf_download_premium_member()
    {
        $premium_members = User::leftJoin('members', 'users.id', '=', 'members.user_id')
            ->leftJoin('packages', 'members.current_package_id', '=', 'packages.id')
            ->select('users.*', 'members.*', 'packages.name as package_name', 'packages.price as package_price')
            ->where('users.membership', 2)
            ->where('users.id', '!=', 1)
            ->where('users.user_type', '=', 'user')
            ->get();

        $count = $premium_members->count();

        return PDF::loadView('admin.members.bulk_member.premium_member_download', [
            'premium_members' => $premium_members,
            'count' => $count
        ])->download('Premium-member.pdf');
    }



    public function excel_download_free_member(Request $request)
    {

        // print_r($request->all()); exit();
        $fromDate = $request->input('fromDate');
        $toDate = $request->input('toDate');

        return Excel::download(new ProductsExport($fromDate, $toDate), 'Free-member.xlsx');
    }



    public function excel_download_premium_member(Request $request)
    {
        $fromDate = $request->input('fromDate');
        $toDate = $request->input('toDate');
        return Excel::download(new PremuimExport($fromDate, $toDate), 'Premium-member.xlsx');
    }


    public function dashboardSettingsPage()
    {
        $settings = DashboardSetting::firstOrCreate(['id' => 1]);
        return view('admin.page.dasboard_settings', compact('settings'));
    }

    public function dashboardSettingsUpdate(Request $request)
    {
        $request->validate([
            'display_daily_matches' => 'nullable|boolean',
        ]);

        $settings = DashboardSetting::firstOrCreate(['id' => 1]);
        $settings->display_daily_matches = $request->has('display_daily_matches') ? 1 : 0;
        $settings->save();

        return redirect()->back()->with('success', 'Dashboard settings updated successfully.');
    }
}
