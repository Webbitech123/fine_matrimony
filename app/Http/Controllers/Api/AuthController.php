<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Services\SmsService;
use Carbon\Carbon;
use Validator;
use Mail;

use App\Models\User;
use App\Models\Member;
use App\Models\TempUser;
use App\Models\SpiritualBackground;
use App\Models\Address;
use App\Models\Package;


class AuthController extends Controller
{
    public function signin(Request $request, SmsService $smsService)
    {
        if (filter_var($request->phone_or_email, FILTER_VALIDATE_EMAIL)) {
            // Input is an email
            $user = User::where('email', $request->phone_or_email)
                        ->where('user_type', 'user')
                        ->first();
        } else {
            // Input is a phone number
            $user = User::where('phone', $request->phone_or_email)
                        ->where('user_type', 'user')
                        ->first();
        } 

        if (!$user)
        {
            return [
                'status' => 'true',
                'user'    => 'new_user',
            ];
        }
        else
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
                'name'  => $user->name,
                'email' => $user->email,
                'otp'   => $message,
                
            ];
            
            
            return [
                'status'  => 'true',
                'user'    => 'old_user',
                'message' => 'OTP sent successfully.',
                'data'    => $user,
                'otp'     => $message,
            ];
        }
        

    }

    
    public function signup(Request $request, SmsService $smsService)
    {
        // print_r($request->all()); exit();
        
        $checkUser = User::where('phone', $request->phone)->first();
        
        if($checkUser)
        {
            return [
                'status'  => 'false',
                'message' => 'Email or Phone Already Exist!',
            ];
        }
   
        date_default_timezone_set('Asia/Kolkata');
        $otp = rand(1000,9999);
        $prefix = 'KSM'; 
        
        $checktempuser = TempUser::where('phone', $request->phone)->first();
              
        if($checktempuser)
        {
            $checktempuser->delete();
        }
              
              
        $user = TempUser::create([
            'profile_for' => $request->profile_for,
            'name'        => $request->name,
            'dob'         => $request->dob,
            'gender'      => $request->gender,
            'phone'       => $request->phone,
            'email'       => $request->email,
            'religion'    => $request->religion,
            'caste'       => $request->caste,
            'sub_caste'   => $request->sub_caste,
            'country_id'  => $request->country_id,
            'state_id'    => $request->state_id,
            'city_id'     => $request->city_id,
            'location_id' => $request->location_id,
            'pincode'     => $request->pincode,
        ]);
        
        $token = $user->createToken($user->email ?? $user->phone)->plainTextToken;
        $data['user']  = $user;
        
        
        if($user->phone)
        {
            $phone    = $user->phone;
            $message  = $otp;
            $type     = 'register_otp';
            $response = $smsService->sendSms($phone, $message,$type);
            
            if ($response === true) {
                $verifyuser = TempUser::where('id',$user->id)->first();
                $verifyuser->verification_code = $otp;
                $verifyuser->user_unique_id = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
                $verifyuser->save();
                $data['verification_code'] = $otp;
            }
            
            if ($user->email) {
                $emailData = [
                    'name' => $user->name,
                    'otp' => $otp,
                    'token' => $token,
                ];
                
                
            try
            {
                Mail::send('frontend.emails.register_otp', $emailData, function ($message) use ($user) {
                    $message->from('preethabtechit252@gmail.com', 'OTP')
                            ->to($user->email)
                            ->subject('Verification code');
                });
            } catch (\Exception $e) {
                    
                    \Log::error('Mail sending failed: ' . $e->getMessage());
                
                }
            }

           
            
            
            return [
                'status'  => 'true',
                'message' => 'OTP sent successfully.',
                'otp'     => $otp,
                'data'    => $user,
            ];
            
    
        }
        else
        {
            return [
                'status' => 'false',
                'message' => 'OTP sent failed.',
            ];
        }
        
        
    }
    
    
    public function otpverification(Request $request)
    {
        $otp        = $request->otp;
        $user_id    = $request->user_id;
        $verifyuser = TempUser::where('id',$user_id)->where('verification_code',$otp)->first();
        if($verifyuser)
        {
            date_default_timezone_set('Asia/Kolkata');
            $prefix = 'KSM';
            
            $checktempuser = User::where('phone', $verifyuser->phone)->first();
            
            if($checktempuser)
            {
                $checktempuser->delete();
            }
            
            $user                    = new User();
            $user->profile_for       = $verifyuser->profile_for;
            $user->name              = $verifyuser->name;
            $user->phone             = $verifyuser->phone;
            $user->email             = $verifyuser->email;
            $user->device_token      = $verifyuser->device_token;
            $user->email_verified_at = Carbon::now();
            $user->save();
            
            $token = $user->createToken($user->email ?? $user->phone)->plainTextToken;
            
            $package = Package::where('id',1)->first(); 
            
            if($user)
            {
                $member                    = new Member();
                $member->user_id           = $user->id;
                $member->birthday          = $verifyuser->dob;
                $member->gender            = $verifyuser->gender;
                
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
            
            return [
                'status'  => 'true',
                'message' => 'Registration successful! You can now proceed to login.',
                'data'    => $user,
                'token'    => $token,
            ];

        }
        else
        {
            return [
                'status' => 'false',
                'message' => 'Invalid OTP',
            ];
        }

    }
    
    
    public function user_verify_otp(Request $request)
    {
        $verification_code = $request->otp;
        $user = User::where('verification_code',$verification_code)->where('id',$request->user_id)->first();
        if ($user)
        {
            $token = $user->createToken($user->email ?? $user->phone)->plainTextToken;
            return [
                'status'  => 'true',
                'message' => 'Your logged in successfully!!',
                'data'    => $user,
                'token'    => $token,
            ];
        }
        else
        {
            return [
                'status' => 'false',
                'message' => 'Verification code does not match!!',
            ];
        }

    }
    
    
    
    
}