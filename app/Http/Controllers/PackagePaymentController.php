<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackagePayment;
use App\Models\Member;
use App\Models\Package;
use App\Models\User;
use Auth;
use Session;
use Mail;
use PDF;

class PackagePaymentController extends Controller
{
    
    public function index()
    {
        $package_payments = PackagePayment::latest()->get();
        return view('admin.package_payments.index', compact('package_payments'));
    }
    
    public function package_payment_invoice_admin($id)
    {
        $payment = PackagePayment::findOrFail($id);
        return view('admin.package_payments.payment_invoice', compact('payment'));
    }
    
    public function store(Request $request)
    {
    
        $user = Auth::user(); 
        $data['amount']         = $request->amount;
        $data['package_id']     = $request->package_id;
        $data['payment_method'] = $request->payment_option;

        $request->session()->put('payment_type', 'package_payment');
        $request->session()->put('payment_data', $data);

        if ($request->payment_option == 'instamojo') {
            $instamojo = new InstamojoController();
            return $instamojo->pay($request);
        } 
        elseif ($request->payment_option == 'razorpay') {
            $razorpay = new RazorpayController();
            return $razorpay->pay($request);
        }
        
        
    }
    
    
    public function package_payment_done($payment_data, $payment_details)
    {
        $user = auth()->user();

        $package_payment                  = new PackagePayment();
        $package_payment->payment_code    = date('ymd-His');
        $package_payment->user_id         = $user->id;
        $package_payment->package_id      = $payment_data['package_id'];
        $package_payment->payment_method  = $payment_data['payment_method'];
        $package_payment->payment_status  = 'Paid';
        $package_payment->amount          = $payment_data['amount'];
        $package_payment->payment_details = $payment_details;
        $package_payment->offline_payment = 2;
        $package_payment->save();

        $member                               = Member::where('user_id', $user->id)->first();
        $package                              = Package::where('id', $payment_data['package_id'])->first();
        $member->current_package_id           = $package->id;
        $member->remaining_interest	          = $package->express_interest;
        $member->remaining_contact_view       = $package->contact_view;
        $member->remaining_daily_contact_view = $package->daily_contact_view;
        $member->remaining_gallery_image_view = $package->gallery_image_view;
        $member->remaining_horoscope_view     = $package->horoscope_view;
        $member->auto_profile_match           = $package->auto_profile_match;
        
        // Get the current time
        $currentTimestamp = time();
        
        // Convert the current timestamp to the desired format
        $desiredFormat = 'Y-m-d';
        $convertedTime = date($desiredFormat, $currentTimestamp);

   
        $member->package_validity = date('Y-m-d', strtotime($convertedTime . '+' . $package->validity . 'days'));

        if ($member->save()) {
            $user->membership = 2;
            $user->save();
  
            
            
            
            $data["email"] = $user->email;
            $data["title"] = "Package Purchase - PDF";
            
            // print_R($user->email);
            // exit();
            
            $user["account_type"] = $package_payment->package_id== 1 ? 'Free' : 'Preminum';
            $user["package_name"] = Package::where('id',$package_payment->package_id)->first()->name;
            
            $pdf = PDF::loadView('emails.package_purchase', array_merge($user->toArray(), $package_payment->toArray()));
            
            try
            {
                Mail::raw('', function($message) use ($data, $pdf) {
                $message->to($data["email"], $data["email"])
                    ->subject($data["title"])
                    ->attachData($pdf->output(), "package_purchase.pdf");
                });
            }
            catch(Exception $e)
            {
                
            }
        
        
        }

        Session::forget('payment_data');
        Session::forget('payment_type');

        return redirect()->route('user.package_payment.invoice', $package_payment->id);
    }
    
    
    public function package_payment_invoice($id)
    {
        $payment = PackagePayment::findOrFail($id);
        return view('frontend.member.payment_invoice', compact('payment'));
    }
    
    
    
}
