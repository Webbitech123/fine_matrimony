<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;
use Dompdf\Dompdf;
use Carbon\Carbon;
use Mail;
use PDF;


use App\Models\User;
use App\Models\Member;
use App\Models\TempUser;
use App\Models\Education;
use App\Models\Career;
use App\Models\SpiritualBackground;
use App\Models\ProfileFor;
use App\Models\MaritalStatus;
use App\Models\Degree;
use App\Models\Occupation;
use App\Models\Sector;
use App\Models\Address;
use App\Models\PhysicalAttribute;
use App\Models\Raasi;
use App\Models\Lagnam;
use App\Models\Astrology;
use App\Models\Family;
use App\Models\FamilyStatus;
use App\Models\FamilyType;
use App\Models\FamilyValue;
use App\Models\LifeStyle;
use App\Models\PartnerPreference;
use App\Models\Upload;
use App\Models\Package;
use App\Models\Notification;

class UserController extends Controller
{
    public function index($id)
    {
        if (Auth::check() && Auth::user()->user_type === 'admin') 
        {
            if($id == '0')
            {
                $users       = User::latest()->where('user_type', 'user')->where('deleted', '0')->get();
            }
            else
            {
                $users       = User::latest()->where('user_type', 'user')->where('deleted', '0')->where('membership', $id)->get();
            }
        }
        else
        {
            $user_address = Address::where('user_id', Auth::id())
                        ->where('type', 'permanent')
                        ->first();

            if ($user_address) {
                if ($id == '0') {
                    
                    $users = User::latest()
                                 ->where('user_type', 'user')
                                 ->where('deleted', '0')
                                 ->whereIn('id', function ($query) use ($user_address) {
                                     $query->select('user_id')
                                           ->from('addresses')
                                           ->where('type', 'permanent')
                                           ->where('country_id', $user_address->country_id)
                                           ->where('state_id', $user_address->state_id)
                                           ->where('city_id', $user_address->city_id)
                                           ->where('location_id', $user_address->location_id); 
                                 })
                                 ->get();
                } else {
                    
                    $users = User::latest()
                                 ->where('user_type', 'user')
                                 ->where('deleted', '0')
                                 ->where('membership', $id)
                                 ->whereIn('id', function ($query) use ($user_address) {
                                     $query->select('user_id')
                                           ->from('addresses')
                                           ->where('type', 'permanent')
                                           ->where('country_id', $user_address->country_id)
                                           ->where('state_id', $user_address->state_id)
                                           ->where('city_id', $user_address->city_id)
                                           ->where('location_id', $user_address->location_id); 
                                 })
                                 ->get();
                }
            } else {
                $users = collect(); 
            }

        }
    
        return view('admin.user.index', compact('users'));
    }
    
    public function view($id)
    {
        $user = User::where('user_type', 'user')->where('deleted', '0')->where('id', $id)->latest()->first();
        // print_r($user); exit();
        return view('admin.user.view', compact('user'));
    }
    
    public function edit($id)
    {
        $user = User::where('user_type', 'user')->where('deleted', '0')->where('id', $id)->latest()->first();
        // print_r($user); exit();
        return view('admin.user.edit', compact('user'));
    }
    
    
    public function block(Request $request)
    {
        $user           = User::findOrFail($request->member_id);
        $user->blocked  = $request->block_status;
        if ($user->save()) {
            $member                 = Member::where('user_id', $user->id)->first();
            $member->blocked_reason = !empty($request->blocking_reason) ? $request->blocking_reason : "";
            if ($member->save()) {
                
                return back()->with('success', $user->blocked == 1 ? 'Member Blocked !' : 'Member Unblocked !');
                
            }
        }
        return back()->with('error', 'Sorry! Something went wrong.');
    }
    
    
    /*public function unverified_members(Request $request)
    {
      $unverified_members    = User::where('id_proof_status',0)->where('user_type','user')->latest()->get();
      return view('admin.members.unverified_members', compact('unverified_members'));
    }*/
    
    
    
    public function unverified_members(Request $request)
    {
        $unverified_members = User::where('id_proof_status', 0)
                                  ->where('user_type', 'user')
                                  ->where('deleted', '0')
                                  ->latest();
    
        $user_address = Address::where('user_id', Auth::id())
                               ->where('type', 'permanent')
                               ->first();
    
        if ($user_address) {
            $unverified_members = $unverified_members->whereIn('id', function ($query) use ($user_address) {
                $query->select('user_id')
                      ->from('addresses')
                      ->where('type', 'permanent')
                      ->where('country_id', $user_address->country_id)
                      ->where('state_id', $user_address->state_id)
                      ->where('city_id', $user_address->city_id)
                      ->where('location_id', $user_address->location_id); 
            });
        }
    
        $unverified_members = $unverified_members->get();
    
        return view('admin.members.unverified_members', compact('unverified_members'));
    }
    
    
    
    
    
    public function basic_info_update(Request $request, $id)
    {
        // print_r($request->all()); exit();
        $user = User::findOrFail($request->id);
        $user->name      = $request->name;
        $user->email     = $request->email;
        $user->phone     = $request->phone;
        $user->alt_phone = $request->alt_phone;
        $user->save();
        
        $member                     = Member::where('user_id', $request->id)->first();
        $member->gender             = $request->gender;
        $member->birthday           = $request->dob;
        $member->on_behalves_id     = $request->profile_for;
        $member->marital_status_id  = $request->marital_status;
        $member->save();
        
        return back()->with('success', 'Basic info  has been updated successfully');
        
        
    }
    
    public function education_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $education                    = Education::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new Education;
                $education->user_id = $request->id;
            }
            $education->degree            = $request->degree;
            $education->institution       = $request->institution;
            $education->education_details = $request->education_details;
            $education->save();
            
            return back()->with('success', 'Education details  has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }

    public function career_update (Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $career                    = Career::where('user_id', $user->id)->first();
            if (empty($career)) {
                $career = new Career;
                $career->user_id = $request->id;
            }
            $career->occupation            = $request->occupation;
            $career->sector_id             = $request->sector;
            $career->company_department	   = $request->company_department	;
            $career->designation	       = $request->designation	;
            $career->monthly_income	       = $request->monthly_income	;
            $career->transferable_job	   = $request->transferable_job	;
            $career->save();
            
            return back()->with('success', 'Career details  has been updated successfully.');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }

    public function family_location_update (Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $career                    = Address::where('user_id', $user->id)->where('type','permanent')->first();
            if (empty($career)) {
                $career = new Address;
                $career->user_id = $request->id;
            }
            $career->type         = 'permanent';
            $career->country_id   = $request->country;
            $career->state_id	  = $request->state;
            $career->city_id	  = $request->city;
            $career->location_id  = $request->location;
            $career->pincode	  = $request->pincode;
            $career->save();
            
            return back()->with('success', 'Family Location has been updated successfully.');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }

    public function work_location_update (Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $career                    = Address::where('user_id', $user->id)->where('type','present')->first();
            if (empty($career)) {
                $career = new Address;
                $career->user_id = $request->id;
            }
            $career->type         = 'present';
            $career->country_id   = $request->country;
            $career->state_id	  = $request->state;
            $career->city_id	  = $request->city;
            $career->save();
            
            return back()->with('success', 'Work Location has been updated successfully.');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }
    
    public function physical_attributes_update(Request $request)
    {
        $user   = User::findOrFail($request->id);
        
        if($user)
        {
            $education                    = PhysicalAttribute::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new PhysicalAttribute;
                $education->user_id = $request->id;
            }
            $education->height            = $request->height;
            $education->weight            = $request->weight;
            $education->complexion        = $request->complexion;
            $education->disability        = $request->disability;
            $education->blood_group       = $request->blood_group;
            $education->body_type         = $request->body_type;
            $education->physical_status   = $request->physical_status;
            $education->save();
            
            return back()->with('success', 'Physical attribute  has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }
    
    public function spiritual_background_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $education                    = SpiritualBackground::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new SpiritualBackground;
                $education->user_id = $request->id;
            }
            $education->religion_id     = $request->religion;
            $education->caste_id        = $request->caste;
            $education->sub_caste_id    = $request->subcaste;
            $education->save();
            
            return back()->with('success', 'Spiritual background  has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }   
    
    
    public function astrology_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $education                    = Astrology::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new Astrology;
                $education->user_id = $request->id;
            }
            $education->sun_sign       = $request->sun_sign;
            $education->moon_sign      = $request->moon_sign;
            $education->lagnam         = $request->lagnam;
            $education->time_of_birth  = $request->time_of_birth;
            $education->have_dosham    = $request->have_dosham;
            $education->city_of_birth  = $request->city_of_birth;
            $education->save();
            
            return back()->with('success', 'Astrology  has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }   
    
    
    public function family_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $education                    = Family::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new Family;
                $education->user_id = $request->id;
            }
            $education->family_status          = $request->family_status;
            $education->family_value           = $request->family_value;
            $education->family_type            = $request->family_type;
            $education->poorvikam              = $request->poorvikam;
            $education->about_family           = $request->about_family;
            $education->father                 = $request->father;
            $education->father_occ_details     = $request->father_occ_details;
            $education->mother                 = $request->mother;
            $education->mother_occ_details     = $request->mother_occ_details;
            $education->no_of_sister           = $request->no_of_sister;
            $education->no_of_sister_married   = $request->no_of_sister_married;
            $education->no_of_brother          = $request->no_of_brother;
            $education->no_of_brother_married  = $request->no_of_brother_married;
            $education->save();
            
            return back()->with('success', 'Family information has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    }
    
    
    public function lifestyle_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if($user)
        {
            $education                    = LifeStyle::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new LifeStyle;
                $education->user_id = $request->id;
            }
            $education->diet       = $request->diet;
            $education->drink      = $request->drink;
            $education->smoke      = $request->smoke;
            $education->save();
            
            return back()->with('success', 'LifeStyle  has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    } 
    
    
    public function partner_preference_update(Request $request)
    {
        $user   = User::findOrFail($request->id);
        
        if($user)
        {
            $education                    = PartnerPreference::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new PartnerPreference;
                $education->user_id = $request->id;
            }
            $education->marital_status       = $request->marital_status;
            $education->degree               = $request->degree;
            $education->occupation           = $request->occupation;
            $education->sector               = $request->sector;
            $education->country              = $request->country;
            $education->state                = $request->state;
            $education->city                 = $request->city;
            $education->body_type            = $request->body_type;
            $education->physical_status      = $request->physical_status;
            $education->complexion           = $request->complexion;
            $education->dosham               = $request->have_dosham;
            $education->family_status        = $request->family_status;
            $education->family_type          = $request->family_type;
            $education->smoking_habit        = $request->smoking_habit;
            $education->drinking_habit       = $request->drinking_habit;
            $education->diet_habit           = $request->diet_habit;
            $education->save();
            
            return back()->with('success', 'Partner preference  has been updated successfully');
        }
        else
        {
            return back()->with('danger', 'User not found');
        }
    } 
    
    
    
    public function gallery_update(Request $request)
    {
        if ($request->hasFile('images')) {
            $uploadedImages = [];
    
            foreach ($request->file('images') as $image) {
                
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                

                $image->move(public_path('gallery_images'), $imageName);
    

                $upload             = new Upload();
                $upload->user_id    = $request->user_id; 
                $upload->type       = 'gallery'; 
                $upload->image_path = 'gallery_images/' . $imageName; 
                $upload->name       = $imageName; 
                $upload->save();
    

                $uploadedImages[] = $upload;
            }
            
            return response()->json([
                'status'  => true,
                'message' => 'Gallery images have been updated successfully.',
                'data'    => $uploadedImages
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'No images found in the request.',
            ]);
        }
    }

    
    public function horoscope_update(Request $request)
    {
        // dd($request->all());
        if ($request->hasFile('horoscope')) {
            $uploadedImages = [];
    
            foreach ($request->file('horoscope') as $image) {
                
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                

                $image->move(public_path('horoscope_images'), $imageName);
    

                $upload             = new Upload();
                $upload->user_id    = $request->user_id; 
                $upload->type       = 'horoscope'; 
                $upload->image_path = 'horoscope_images/' . $imageName; 
                $upload->name       = $imageName; 
                $upload->save();
    

                $uploadedImages[] = $upload;
            }
            
            return response()->json([
                'status'  => true,
                'message' => 'Gallery images have been updated successfully.',
                'data'    => $uploadedImages
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'No images found in the request.',
            ]);
        }
    }
    
    public function delete_image(Request $request)
    {
        $image = Upload::where('id', $request->image_id)
                       ->where('user_id', $request->user_id)
                       ->first();
    
        if ($image) {
            $imagePath = public_path($image->image_path);
    
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
    
            $image->forceDelete();
    
            return response()->json([
                'status'  => true,
                'message' => 'Image deleted successfully.',
            ]);
        } else {
            return response()->json([
                'status'  => false,
                'message' => 'Image not found or does not belong to the specified user.',
            ]);
        }
    }
    
    
    public function profileImageUpload(Request $request)
    {
        $image = $request->profile_image;
        // dd($imageName);
        if($request->profile_image)
        {
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('profile_images'), $imageName);
            $photo = $imageName; 
        }
        
        $user                       = User::findOrFail($request->user_id);
        $user->photo                = $photo;
        $user->save();
    
        if($user)
        {
            return response()->json(['success' => true, 'message' => 'Profile image updated successfully!']);
        }
        else
        {
            return response()->json(['danger' => false, 'message' => 'Image not found!']);
        }
        
    }
    
    
    public function id_proof_update(Request $request)
    {
        // dd($request->all());
        $user = User::find($request->user_id);
    
        if (!$user) {
            
            return back()->with('danger', 'User not found');
        }
    
        if ($request->hasFile('front_photo')) {
            $frontPhoto = $request->file('front_photo');
            $frontPhotoName = time() . '_front.' . $frontPhoto->getClientOriginalExtension();
            $frontPhoto->move(public_path('id_proof_images'), $frontPhotoName);
    
            if ($user->front_photo) {
                $oldFrontPath = public_path($user->front_photo);
                if (file_exists($oldFrontPath)) {
                    unlink($oldFrontPath);
                }
            }
    
            $user->front_photo = $frontPhotoName;
        }
    
        if ($request->hasFile('back_photo')) {
            $backPhoto = $request->file('back_photo');
            $backPhotoName = time() . '_back.' . $backPhoto->getClientOriginalExtension();
            $backPhoto->move(public_path('id_proof_images'), $backPhotoName);
    
            if ($user->back_photo) {
                $oldBackPath = public_path($user->back_photo);
                if (file_exists($oldBackPath)) {
                    unlink($oldBackPath);
                }
            }
    
            $user->back_photo = $backPhotoName;
        }
        
        $user->id_proof_type = $request->id_proof_type;
        $user->save();
    
        return back()->with('success', 'Id proof updated successfully');
    }
    
    
    public function id_proof_status_update(Request $request)
    {
        // dd($request->all());
        $user = User::find($request->user_id);
    
        if (!$user) {
            
            return back()->with('danger', 'User not found');
        }
    
        
        $user->id_proof_status = $request->id_proof_status;
        $user->save();
    
        return back()->with('success', 'Id proof updated successfully');
    }
    
    
    public function UserCreate(Request $request)
    {
        return view('admin.user.create');
    }
    
    
    
    public function admin_create_user(Request $request)
    {
        // print_r($request->all()); exit();
        $checkUser = User::where('email', $request->email)
                  ->orWhere('phone', $request->phone)
                  ->first();
        
        if($checkUser)
        {
            return back()->with('success', 'Email or Phone Already Exist!!');
        }
        else
        {
            date_default_timezone_set('Asia/Kolkata');
            $otp = rand(1000,9999);
            $prefix = 'KSM'; 
            
            $checktempuser = User::where('email', $request->email)
                  ->orWhere('phone', $request->phone)
                  ->first();
                  
            if($checktempuser)
            {
                $checktempuser->delete();
            }
                  
                  
            $user                    = new User();
            $user->profile_for       = $request->profile_for;
            $user->name              = $request->name;
            $user->phone             = $request->phone;
            $user->email             = $request->email;
            $user->device_token      = $request->device_token;
            $user->email_verified_at = Carbon::now();
            $user->save();
            
            $package = Package::where('id',1)->first(); 
            
            if($user)
            {
                $member                                = new Member();
                $member->user_id                       = $user->id;
                $member->birthday                      = $request->dob;
                $member->gender                        = $request->gender;
                $member->on_behalves_id                = $request->profile_for;
                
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
                $spiritual_background->religion_id  = $request->religion;
                $spiritual_background->caste_id     = $request->caste;
                $spiritual_background->sub_caste_id = $request->sub_caste;
                $spiritual_background->save();
                
                $address              = new Address();
                $address->user_id     = $user->id;
                $address->country_id  = $request->country;
                $address->type        = 'permanent';
                $address->state_id    = $request->state;
                $address->city_id     = $request->city;
                $address->location_id = $request->location;
                $address->pincode     = $request->pincode;
                $address->save();
            }
            
            $user->user_unique_id    = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
            $user->save();
            
            
            if($user->phone && $user->email)
            {
                /*$phone   = $user->phone;
                $message = $otp;
                $type = 'register_otp';
                $response = $smsService->sendSms($phone, $message,$type);
                
                $verifyuser = User::where('id',$user->id)->first();
                $verifyuser->verification_code = $otp;
                $verifyuser->user_unique_id = $prefix . str_pad($user->id, 3, '0', STR_PAD_LEFT);
                $verifyuser->save();
                $data['verification_code'] = $otp;*/
            
                
                $userdata = [
                    'name' => $user->name,
                    'email' => $user->email,
                    
                ];
    
                try {
                    Mail::send('emails.admin_register', $userdata, function ($message) use ($userdata) {
                        $message->from('preethabtechit252@gmail.com', 'Registration Successfully - Sahyatri Matrimony')
                                ->to($userdata['email'])
                                ->subject('Register');
                    });
                } catch (\Exception $e) {
                    
                    \Log::error('Mail sending failed: ' . $e->getMessage());
                
                }

                
                return redirect()->route('member.index', ['id' => 0])->with('success', 'User has been added successfully.');
                
            }
        }
    }
    
    
    
    
    public function memberDestroy($id)
    {
        $user = User::findOrFail($id);
        $user->deleted = 1;
        $user->save();
        if ($user) {
            return redirect()->route('member.index', ['id' => 0])->with('success', 'User has been deleted successfully.');
        } else {
            return back()->with('error', 'Failed to delete the user.');
        }
    }
    
    
    public function viewAllNotification(Request $request)
    {
        if (auth()->id() == 1) {
            $notifications = Notification::where('user_type', 'staff')->where('deleted', '0')->where('is_admin', '1')->get();
        
            foreach ($notifications as $notification) {
                $notification->admin_read_at = now(); 
                $notification->save();
            }
        } 
        else {
            $notifications = Notification::where('user_type', 'staff')->where('deleted', '0')->where('info_id', auth()->id())->get();
        
            foreach ($notifications as $notification) {
                $notification->read_at = now(); 
                $notification->save();
            }
        }
        
        return view('admin.notification');
        
    }
    
    
    

    
}