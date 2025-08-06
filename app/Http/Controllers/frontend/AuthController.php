<?php

namespace App\Http\Controllers\frontend;
use App\Http\Controllers\Controller;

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
use App\Models\TempUser;
use App\Models\Member;
use App\Models\Address;
use App\Models\SpiritualBackground;
use App\Models\Package;
use App\Models\Notification;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function login()
    {
        return view('frontend.auth.login');
    }

    public function verify_login(Request $request)
    {
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->phone_or_email)->where('user_type','user')->where('deleted',0)->first();
        }
        else
        {
            $user = User::where('phone', $request->phone_or_email)->where('user_type','user')->where('deleted',0)->first();
        }

        if (!$user)
        {
            return Redirect::back()->with('danger', 'User not found!');
        }
        else if(!Hash::check($request->password, $user->password)) {
            return Redirect::back()->with('danger', 'Invalid Password!');
        }
        Auth::login($user);
        return redirect()->route('user.main.dashboard')->with('success', 'Your logged in successfully!!');
    }

    public function signup(Request $request, SmsService $smsService)
    {

       \Log::error('request: ' .$request );
       DB::enableQueryLog();
        $request->validate(
        [
            'profile_for' => 'required',
            'name' => 'required|string|max:255',
           "your_name"=>"required|string|max:255",
           "created_by"=>"required|string|max:255",
            'gender' => 'required',
            'dob' => 'required|date|before:-18 years',
            'email' => 'required|email',
            'phone' => 'required|digits:10|regex:/^[6-9]\d{9}$/',
            'religion' => 'required',
            'caste' => 'required',
            'sub_caste' => 'required',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'location' => 'required',
            'pincode' => 'required|digits:6',
            'terms' => 'required',
            'password' => 'required|min:8|confirmed',

        ],
        [
            'profile_for.required' => 'Please select for whom the profile is being created.',
            'name.required' => 'Name is required.',
            "created_by.required"=>"Created By Required",
            'your_name.required'=>'Your Name Required',
            'gender.required' => 'Gender is required.',
            'dob.required' => 'Date of birth is required.',
            'dob.before' => 'You must be at least 18 years old.',
            'email.required' => 'Email is required.',
            'email.unique' => 'Email is already taken.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Invalid phone number format.',
            'phone.unique' => 'Phone number is already taken.',
            'religion.required' => 'Religion is required.',
            'caste.required' => 'Caste is required.',
            'sub_caste.required' => 'Sub-caste is required.',
            'country.required' => 'Country is required.',
            'state.required' => 'State is required.',
            'city.required' => 'City is required.',
            'location.required' => 'Location is required.',
            'pincode.required' => 'Pincode is required.',
            'pincode.digits' => 'Pincode must be exactly 6 digits.',
            'terms.required' => 'You must agree to the terms and conditions',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password and Confirm Password do not match.',

        ]
        );

        $checkUser = User::where('deleted', '0')
            ->where(function ($query) use ($request) {
                $query->where('email', $request->email)
                      ->orWhere('phone', $request->phone);
            })
            ->first();

        if ($checkUser) {
            return back()->with('success', 'Email or Phone Already Exist!!');
        }

        else
        {
            date_default_timezone_set('Asia/Kolkata');
            $otp = rand(1000,9999);
            $prefix = 'FM';

            $checktempuser = TempUser::where('email', $request->email)
                  ->orWhere('phone', $request->phone)
                  ->first();

            if($checktempuser)
            {
                $checktempuser->delete();
            }


            $user = TempUser::create([
                'profile_for'  => $request->profile_for,
                'your_name'    =>$request->your_name,
                'created_by' =>$request->created_by,
                'name'         => $request->name,
                'gender'       => $request->gender,
                'password'     => Hash::make($request->password),
                'dob'          => $request->dob,
                'email'        => $request->email,
                'phone'        => $request->phone,
                'religion'     => $request->religion,
                'caste'        => $request->caste,
                'sub_caste'    => $request->sub_caste,
                'country_id'  => $request->country,
                'state_id'    => $request->state,
                'city_id'     => $request->city,
                'location_id' => $request->location,
                'pincode'     => $request->pincode,
            ]);


            if($user->phone && $user->email)
            {
                $phone   = $user->phone;
                $message = $otp;
                $type = 'register_otp';
                $response = $smsService->sendSms($phone, $message,$type);

                $verifyuser = TempUser::where('id',$user->id)->first();
                $verifyuser->verification_code = $otp;
                $verifyuser->user_unique_id = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
                $verifyuser->save();
                $data['verification_code'] = $otp;


                $email   = $user->email;

                $userdata = [
                    'name' => $user->name,
                    'email' => $email,
                    'otp' => $otp,

                ];

                try {
                    Mail::send('frontend.emails.register_otp', $userdata, function ($message) use ($userdata) {
                        $message->from('preethabtechit252@gmail.com', 'Register OTP - Sahyatri Matrimony')
                                ->to($userdata['email'])
                                ->subject('Verification code');
                    });
                } catch (\Exception $e) {

                    \Log::error('Mail sending failed: ' . $e->getMessage());

                }


                return view('frontend.auth.registerwithotp', compact('user'))->with('refresh', true);

            }

        }
            $logs = DB::getQueryLog();
// dd($logs);
    }

    public function otpvarification(Request $request)
    {
        $otp        = implode('', $request->otp);
        $user_id    = $request->user_id;
        $verifyuser = TempUser::where('id',$user_id)->where('verification_code',$otp)->first();

        if($verifyuser)
        {
            date_default_timezone_set('Asia/Kolkata');
            $prefix = 'FM';

            $checktempuser = User::where('deleted', '0')
                ->where(function ($query) use ($verifyuser) {
                    $query->where('phone', $verifyuser->phone)
                          ->orWhere('email', $verifyuser->email);
                })
                ->exists(); // Use `exists()` for better performance

            if ($checktempuser) {
                return back()->with('danger', 'User Already exists!');
            }

            // Proceed with user creation
            $user = new User();
            $user->profile_for       = $verifyuser->profile_for;
            $user->created_by        =$verifyuser->created_by;
            $user->your_name         =$verifyuser->your_name;
            $user->name              = $verifyuser->name;
            $user->password          = $verifyuser->password;
            $user->phone             = $verifyuser->phone;
            $user->email             = $verifyuser->email;
            $user->device_token      = $verifyuser->device_token;
            $user->email_verified_at = Carbon::now();
            $user->save();


            $package = Package::where('id',1)->first();

            if($user)
            {
                $member                                = new Member();
                $member->user_id                       = $user->id;
                $member->birthday                      = $verifyuser->dob;
                $member->gender                        = $verifyuser->gender;
                $member->on_behalves_id                = $verifyuser->profile_for;

                $member->current_package_id            = $package->id;
                $member->remaining_interest            = $package->express_interest;
                $member->remaining_contact_view        = $package->contact_view;
                $member->remaining_daily_contact_view  = $package->daily_contact_view;
                $member->remaining_gallery_image_view  = $package->gallery_image_view;
                $member->remaining_horoscope_view      = $package->horoscope_view;
                $member->auto_profile_match            = $package->auto_profile_match;
                $member->package_validity              = Carbon::now()->addDays($package->validity);

                $member->save();


                $spiritual_background               = new SpiritualBackground();
                $spiritual_background->user_id      = $user->id;
                $spiritual_background->religion_id  = $verifyuser->religion;
                $spiritual_background->caste_id     = $verifyuser->caste;
                $spiritual_background->sub_caste_id = $verifyuser->sub_caste;
                $spiritual_background->save();

                $address              = new Address();
                $address->user_id     = $user->id;
                $address->country_id  = $verifyuser->country_id;
                $address->type        = 'permanent';
                $address->state_id    = $verifyuser->state_id;
                $address->city_id     = $verifyuser->city_id;
                $address->location_id = $verifyuser->location_id;
                $address->pincode     = $verifyuser->pincode;
                $address->save();
            }

            $user->user_unique_id    = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
            $user->save();

            $tempUser = TempUser::where('id',$user_id)->first();
            $tempUser->delete();

            Auth::login($user);

            $staff = User::where('user_type', 'staff')->get();

            foreach ($staff as $staffMember) {
                $staff_address = Address::where('user_id', $staffMember->id)
                    ->where('country_id', $verifyuser->country_id)
                    ->where('state_id', $verifyuser->state_id)
                    ->where('city_id', $verifyuser->city_id)
                    ->where('location_id', $verifyuser->location_id)
                    ->first();

                if ($staff_address) {
                    $notification                = new Notification();
                    $notification->type          = 'New user registered';
                    $notification->user_type     = 'staff';
                    $notification->notifiable_by = $user->id;
                    $notification->info_id       = $staff_address->user_id;
                    $notification->message       = $user->name . ' (ID: ' . $user->user_unique_id . ') has successfully created an account on Sahaytri Matrimony.';

                    $data = [
                        'type' => $notification->type,
                        'notifiable_by' => $notification->notifiable_by,
                        'info_id' => $notification->info_id,
                        'message' => $user->name . ' (ID: ' . $user->user_unique_id . ') has successfully created an account on Sahaytri Matrimony.',
                    ];

                    $notification->data = json_encode($data);
                    $notification->save();
                }
            }

            return redirect()->route('user.main.dashboard')->with('success', 'Registration successful!');

        }
        else
        {
            $user = TempUser::where('id',$user_id)->first();
            return view('frontend.auth.registerwithotp',compact('user'))->with('danger', 'Invalid OTP');
        }

    }

    //resend otp

    public function userresendOtp($userId, SmsService $smsService)
    {
        $user       = Tempuser::where('id',$userId)->first();

        $otp        = rand(1000,9999);
        $phone      = $user->phone;
        $message    = $otp;
        $type       = 'register_otp';
        $response   = $smsService->sendSms($phone, $message,$type);

        $verifyuser = Tempuser::where('id',$user->id)->first();
        $verifyuser->verification_code = $otp;
        $verifyuser->save();


        $email   = $user->email;

        $userdata = [
            'name' => $user->name,
            'email' => $email,
            'otp' => $otp,

        ];


        return response()->json(['success' => 'OTP resent successfully', 'user' => $user]);


    }


    //login OTP send

    public function verify_user(Request $request, SmsService $smsService)
    {
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->phone_or_email)->where('deleted', '0')->first();
        }
        else
        {
            $user = User::where('phone', $request->phone_or_email)->where('deleted', '0')->first();
        }

        if ($user)
        {
            $otp      = rand(1000,9999);
            $phone    = $user->phone;
            $message  = $otp;
            $type     = 'forget_password';
            $response = $smsService->sendSms($phone, $message,$type);


            $user->verification_code = $otp;
            $user->save();

            $userdata = [
                'name'  => $user->name,
                'email' => $user->email,
                'otp'   => $message,

            ];

            try
            {
                Mail::send('frontend.emails.forget_password', $userdata, function ($message) use ($userdata) {
                    $message->from('preethabtechit252@gmail.com', 'OTP')
                            ->to($userdata['email'])
                            ->subject('Verification code');
                });
            } catch (\Exception $e) {
                \Log::error('Mail sending failed: ' . $e->getMessage());

            }

            return view('frontend.auth.get_otp_screen',compact('user'))->with('success', 'OTP send successfully');
        }
        else
        {
            return back()->with('danger', 'Account not registered. Kindly Register!');
        }

    }

    public function loginresendOtp($userId, SmsService $smsService)
    {
        $user       = User::where('id',$userId)->first();

        $otp        = rand(1000,9999);
        $phone      = $user->phone;
        $message    = $otp;
        $type       = 'register_otp';
        $response   = $smsService->sendSms($phone, $message,$type);

        $verifyuser = User::where('id',$user->id)->first();
        $verifyuser->verification_code = $otp;
        $verifyuser->save();


        $email   = $user->email;

        $userdata = [
            'name' => $user->name,
            'email' => $email,
            'otp' => $otp,

        ];


        try
        {
            Mail::send('frontend.emails.otp', $userdata, function ($message) use ($userdata) {
                $message->from('preethabtechit252@gmail.com', 'OTP')
                        ->to($userdata['email'])
                        ->subject('Verification code');
            });
        }
        catch(\Exception $e)
        {

        }


        return response()->json(['success' => 'OTP resent successfully', 'user' => $user]);


    }


    public function user_verify_otp(Request $request)
    {
        $verification_code = '1234';
        // $verification_code = implode('', $request->otp);
        // $user = User::where('verification_code',$verification_code)->where('id',$request->user_id)->first();

        // $user = User::where('verification_code',$verification_code)->where('id',$request->user_id)->first();
        $user = User::where('id',$request->user_id)->first();

        if ($user)
        {
            $user->verification_code = null;
            $user->save();

            Auth::login($user);

            return redirect()->route('user.main.dashboard')->with('success', 'Your logged in successfully!!');
        }
        else
        {
            return redirect()->route('user.login')->with('danger', 'Verification code does not match!!');
        }

    }


    public function forgot_password_step2(Request $request, SmsService $smsService)
    {
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            $user = User::where('email', $request->phone_or_email)->first();
        }
        else
        {
            $user = User::where('phone', $request->phone_or_email)->first();
        }

        if ($user)
        {
            $otp = rand(1000,9999);
            $phone   = $user->phone;
            $message = $otp;
            $type = 'forget_password';
            $response = $smsService->sendSms($phone, $message,$type);

            if ($response === true) {
                $user->verification_code = $otp;
                $user->save();
            } else {
                $user->verification_code = null;
                $user->save();
            }

            $userdata = [
                'name' => $user->name,
                'email' => $user->email,
                'otp' => $message,

            ];

            try
            {
                Mail::send('frontend.emails.forget_password', $userdata, function ($message) use ($userdata) {
                    $message->from('preethabtechit252@gmail.com', 'OTP')
                            ->to($userdata['email'])
                            ->subject('Verification code');
                });
            }
            catch(\Exception $e)
            {

            }


            return view('frontend.auth.forgot_password_step2',compact('user'))->with('success', 'OTP send successfully');
        }
        else
        {
            return Redirect::back()->with('danger', 'User not found!');
        }

    }

    public function verification_code(Request $request)
    {
        // print_r($request->otp); exit();
        $verification_code = implode('', $request->otp);
        $user = User::where('verification_code',$verification_code)->where('id',$request->user_id)->first();

        if ($user)
        {
            $user->save();
            return view('frontend.auth.forgot_password',compact('user'))->with('success', 'Verify code matched!!');
        }
        else
        {

            return redirect()->route('forgot_password_step1')->with('danger', 'Verification code does not match!!');
        }

    }



    public function reset_password(Request $request)
    {
        $user_id = $request->user_id;
        $user = User::where('id',$user_id)->first();
        if ($user)
        {
            $user->password = Hash::make($request->password);
            $user->email_verified_at = Carbon::now();
            $user->save();
            return redirect()->route('user.login')->with('success', 'Password has been updated, you can login now');
            // return response()->json(['success' => 'Password has been updated, you can login now', 'redirect' => route('user.login')], 200);
        }
        else
        {
             return response()->json(['danger' => 'User not found'], 404);
        }

    }




    public function logout()
    {
        Auth::logout();

        return view('frontend.index');
    }



}
