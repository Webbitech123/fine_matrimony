<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth; 

use App\Models\User;
use App\Models\Member;
use App\Models\TempUser;
use App\Models\Education;
use App\Models\Career;
use App\Models\SpiritualBackground;
use App\Models\Address;
use App\Models\PhysicalAttribute;
use App\Models\Astrology;
use App\Models\Family;
use App\Models\LifeStyle;
use App\Models\PartnerPreference;
use App\Models\Upload;

use App\Http\Resources\PublicProfile\BasicInformation;
use App\Http\Resources\PublicProfile\EducationInformation;
use App\Http\Resources\PublicProfile\CareerInformation;
use App\Http\Resources\PublicProfile\AddressInformation;
use App\Http\Resources\PublicProfile\PhysicalAttributeInformation;
use App\Http\Resources\PublicProfile\SpiritualBackgroundInformation;
use App\Http\Resources\PublicProfile\AstrologyInformation;
use App\Http\Resources\PublicProfile\FamilyInformation;
use App\Http\Resources\PublicProfile\LifeStyleInformation;
use App\Http\Resources\PublicProfile\PartnerPreferenceInformation;


class ProfileController extends Controller
{
    
    public function basic_info(Request $request)
    {
        $user_id = $request->user_id;
        $user = User::where('id',$user_id)->first();
        
        
        if($user)
        {
            return (new BasicInformation($user))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'User not found'
                ]);
        }
        
    }
    
    
    public function basic_info_update(Request $request)
    {
        if ($request->email == null && $request->phone == null) {
            return response()->json('Email and Phone number both can not be null. ');
        }

        // image upload
        $image = $request->file('photo');
        
        if($image)
        {
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('profile_images'), $imageName);
            $photo = $imageName; 
        }
        

        $user                       = User::findOrFail($request->user_id);
        $user->name                 = $request->name;
        $user->photo                = $photo;
        $user->phone                = $request->phone;
        $user->email                = $request->email;
        $user->alt_phone            = $request->alt_phone;
        $user->save();
        
        $member                     = Member::where('user_id', $user->id)->first();
        $member->gender             = $request->gender;
        $member->on_behalves_id     = $request->profile_for;
        $member->birthday           = date('Y-m-d', strtotime($request->dob));
        $member->marital_status_id  = $request->marital_status;
        $member->save();
        
        if($user)
        {
            return response()->json(['status'  => true,'message' => 'Member basic info  has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
        
        

    }
    
    
    public function education_info(Request $request)
    {
        $user_id = $request->user_id;
        $education = Education::where('user_id',$user_id)->first();
        
        
        if($education)
        {
            return (new EducationInformation($education))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function education_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $education                    = Education::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new Education;
                $education->user_id = $request->user_id;
            }
            $education->degree            = $request->degree;
            $education->institution       = $request->institution;
            $education->education_details = $request->education_details;
            $education->save();
            return response()->json(['status'  => true,'message' => 'Education details  has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function career_info(Request $request)
    {
        $user_id = $request->user_id;
        $career = Career::where('user_id',$user_id)->first();
        
        
        if($career)
        {
            return (new CareerInformation($career))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function career_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $career                    = Career::where('user_id', $user->id)->first();
            if (empty($career)) {
                $career = new Career;
                $career->user_id = $request->user_id;
            }
            $career->occupation            = $request->occupation;
            $career->sector_id             = $request->sector;
            $career->company_department	   = $request->company_department	;
            $career->designation	       = $request->designation	;
            $career->monthly_income	       = $request->monthly_income	;
            $career->transferable_job	   = $request->transferable_job	;
            $career->save();
            return response()->json(['status'  => true,'message' => 'Career details  has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    
    public function work_location_info(Request $request)
    {
        $user_id = $request->user_id;
        $work_location = Address::where('user_id',$user_id)->where('type','present')->first();
        
        
        if($work_location)
        {
            return (new AddressInformation($work_location))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function work_location_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $work_location              = Address::where('user_id',$user->id)->where('type','present')->first();
            
            if (empty($work_location)) {
                $work_location          = new Address;
                $work_location->user_id = $request->user_id;
            }
            $work_location->type        = 'present';
            $work_location->country_id  = $request->country_id;
            $work_location->state_id    = $request->state_id;
            $work_location->city_id	    = $request->city_id	;
            $work_location->save();
            
            return response()->json(['status'  => true,'message' => 'Work location has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    
    public function family_location_info(Request $request)
    {
        $user_id = $request->user_id;
        $work_location = Address::where('user_id',$user_id)->where('type','permanent')->first();
        
        
        if($work_location)
        {
            return (new AddressInformation($work_location))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function family_location_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $work_location              = Address::where('user_id',$user->id)->where('type','permanent')->first();
            
            if (empty($work_location)) {
                $work_location          = new Address;
                $work_location->user_id = $request->user_id;
            }
            $work_location->type        = 'permanent';
            $work_location->country_id  = $request->country_id;
            $work_location->state_id    = $request->state_id;
            $work_location->city_id	    = $request->city_id	;
            $work_location->save();
            
            return response()->json(['status'  => true,'message' => 'Family location has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function physical_attributes_info(Request $request)
    {
        $user_id = $request->user_id;
        $physical_attribute = PhysicalAttribute::where('user_id',$user_id)->first();
        
        
        if($physical_attribute)
        {
            return (new PhysicalAttributeInformation($physical_attribute))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function physical_attributes_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $physical_attribute              = PhysicalAttribute::where('user_id',$user->id)->first();
            
            if (empty($physical_attribute)) {
                $physical_attribute              = new PhysicalAttribute;
                $physical_attribute->user_id     = $request->user_id;
            }
            $physical_attribute->height          = $request->height;
            $physical_attribute->weight          = $request->weight;
            $physical_attribute->complexion	     = $request->complexion	;
            $physical_attribute->blood_group	 = $request->blood_group	;
            $physical_attribute->body_type	     = $request->body_type	;
            $physical_attribute->physical_status = $request->physical_status	;
            $physical_attribute->disability	     = $request->disability	;
            $physical_attribute->save();
            
            return response()->json(['status'  => true,'message' => 'Physical attribute has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function spiritual_background_info(Request $request)
    {
        $user_id = $request->user_id;
        $spiritual_background = SpiritualBackground::where('user_id',$user_id)->first();
        
        
        if($spiritual_background)
        {
            return (new SpiritualBackgroundInformation($spiritual_background))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function spiritual_background_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $spiritual_background              = SpiritualBackground::where('user_id',$user->id)->first();
            
            if (empty($spiritual_background)) {
                $spiritual_background              = new SpiritualBackground;
                $spiritual_background->user_id     = $request->user_id;
            }
            $spiritual_background->religion_id     = $request->religion_id;
            $spiritual_background->caste_id        = $request->caste_id;
            $spiritual_background->sub_caste_id	   = $request->sub_caste_id	;
            $spiritual_background->save();
            
            return response()->json(['status'  => true,'message' => 'Spiritual background has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function astrologies_info(Request $request)
    {
        $user_id     = $request->user_id;
        $astrologies = Astrology::where('user_id',$user_id)->first();
        
        
        if($astrologies)
        {
            return (new AstrologyInformation($astrologies))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function astrologies_info_update(Request $request)
    {
        $user                             = User::findOrFail($request->user_id);

        if($user)
        {
            $astrologies                  = Astrology::where('user_id',$user->id)->first();
            
            if (empty($astrologies)) {
                $astrologies              = new Astrology;
                $astrologies->user_id     = $request->user_id;
            }
            $astrologies->sun_sign        = $request->sun_sign;
            $astrologies->moon_sign       = $request->moon_sign;
            $astrologies->lagnam	      = $request->lagnam;
            $astrologies->time_of_birth	  = $request->time_of_birth;
            $astrologies->have_dosham	  = $request->have_dosham;
            $astrologies->city_of_birth   = $request->city_of_birth;
            $astrologies->save();
            
            return response()->json(['status'  => true,'message' => 'Astronomic Information has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function family_info(Request $request)
    {
        $user_id     = $request->user_id;
        $families    = Family::where('user_id',$user_id)->first();
        
        
        if($families)
        {
            return (new FamilyInformation($families))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function family_info_update(Request $request)
    {
        $user                          = User::findOrFail($request->user_id);

        if($user)
        {
            $families                  = Family::where('user_id',$user->id)->first();
            
            if (empty($families)) {
                $families              = new Family;
                $families->user_id     = $request->user_id;
            }
            
            $families->family_status         = $request->family_status;
            $families->family_value          = $request->family_value;
            $families->family_type	         = $request->family_type;
            $families->poorvikam             = $request->poorvikam;
            $families->about_family	         = $request->about_family;
            $families->father                = $request->father;
            $families->father_occ_details    = $request->father_occ_details;
            $families->mother                = $request->mother;
            $families->mother_occ_details    = $request->mother_occ_details;
            $families->no_of_sister          = $request->no_of_sister;
            $families->no_of_sister_married  = $request->no_of_sister_married;
            $families->no_of_brother         = $request->no_of_brother;
            $families->no_of_brother_married = $request->no_of_brother_married;
            $families->save();
            
            return response()->json(['status'  => true,'message' => 'Astronomic Information has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function lifestyle_info(Request $request)
    {
        $user_id = $request->user_id;
        $lifestyle = LifeStyle::where('user_id',$user_id)->first();
        
        
        if($lifestyle)
        {
            return (new LifeStyleInformation($lifestyle))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function lifestyle_info_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $lifestyle                    = LifeStyle::where('user_id', $user->id)->first();
            if (empty($lifestyle)) {
                $lifestyle = new LifeStyle;
                $lifestyle->user_id = $request->user_id;
            }
            $lifestyle->diet       = $request->diet;
            $lifestyle->drink      = $request->drink;
            $lifestyle->smoke      = $request->smoke;
            $lifestyle->save();
            return response()->json(['status'  => true,'message' => 'LifeStyle details  has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function partner_preference(Request $request)
    {
        $user_id = $request->user_id;
        $partner_preference = PartnerPreference::where('user_id',$user_id)->first();
        
        
        if($partner_preference)
        {
            return (new PartnerPreferenceInformation($partner_preference))->additional([
                'result' => true
            ]);
        }
        else
        {
            return response()->json([
                'status'  => false,
                'message' => 'No data found'
                ]);
        }
    }
    
    
    public function partner_preference_update(Request $request)
    {
        $user   = User::findOrFail($request->user_id);

        if($user)
        {
            $partner_preference                    = PartnerPreference::where('user_id', $user->id)->first();
            if (empty($partner_preference)) {
                $partner_preference = new PartnerPreference;
                $partner_preference->user_id = $request->user_id;
            }
            $partner_preference->marital_status  = $request->marital_status;
            $partner_preference->degree          = $request->degree;
            $partner_preference->occupation      = $request->occupation;
            $partner_preference->sector          = $request->sector;
            $partner_preference->country         = $request->country;
            $partner_preference->state           = $request->state;
            $partner_preference->city            = $request->city;
            $partner_preference->body_type       = $request->body_type;
            $partner_preference->physical_status = $request->physical_status;
            $partner_preference->complexion      = $request->complexion;
            $partner_preference->dosham          = $request->dosham;
            $partner_preference->family_status   = $request->family_status;
            $partner_preference->family_type     = $request->family_type;
            $partner_preference->diet_habit      = $request->diet_habit;
            $partner_preference->smoking_habit   = $request->smoking_habit;
            $partner_preference->drinking_habit  = $request->drinking_habit;
            $partner_preference->save();
            return response()->json(['status'  => true,'message' => 'Partner Preference details  has been updated successfully.']);
        }
        else
        {
            return response()->json(['status'  => false,'message' => 'User not found.']);
        }
    }
    
    
    public function gallery_update(Request $request)
    {
        if ($request->hasFile('photos')) {
            $uploadedImages = [];
    
            foreach ($request->file('photos') as $image) {
                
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
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'No images found in the request.',
            ]);
        }
    }
    
    
    public function gallery(Request $request)
    {
        $userId = $request->user_id; 
    
        $images = Upload::where('user_id', $userId)
                        ->where('type', 'gallery')
                        ->get(['id', 'name', 'created_at']);
    
        if ($images->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No images found for this user.',
            ]);
        }
    

        $baseUrl = url('gallery_images');
        $images = $images->map(function ($image) use ($baseUrl) {
            $image->image_url = $baseUrl . '/' . $image->name; 
            return $image;
        });
    
        return response()->json([
            'status' => true,
            'data' => $images,
        ]);
    }

    
    public function horoscope_update(Request $request)
    {
        if ($request->hasFile('photos')) {
            $uploadedImages = [];
    
            foreach ($request->file('photos') as $image) {
                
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
                'message' => 'Horoscope images have been updated successfully.',
            ]);
        } else {
            return response()->json([
                'status' => false,
                'message' => 'No images found in the request.',
            ]);
        }
    }
    
    
    public function horoscope(Request $request)
    {
        $userId = $request->user_id; 
    
        $images = Upload::where('user_id', $userId)
                        ->where('type', 'horoscope')
                        ->get(['id', 'name', 'created_at']);
    
        if ($images->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No images found for this user.',
            ]);
        }
    

        $baseUrl = url('horoscope_images');
        $images = $images->map(function ($image) use ($baseUrl) {
            $image->image_url = $baseUrl . '/' . $image->name; 
            return $image;
        });
    
        return response()->json([
            'status' => true,
            'data' => $images,
        ]);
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
    
    
    public function id_proof_update(Request $request)
    {
        $user = User::find($request->user_id);
    
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found.',
            ]);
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
    
        return response()->json([
            'status'  => true,
            'message' => 'Id proof updated successfully.',
        ]);
    }
    
    
    public function id_proof(Request $request)
    {
        $user = User::find($request->user_id);
    
        if (!$user) {
            return response()->json([
                'status'  => false,
                'message' => 'User not found.',
            ]);
        }
    
        $frontPhotoUrl = $user->front_photo ? url('id_proof_images/' . $user->front_photo) : '';
        $backPhotoUrl = $user->back_photo ? url('id_proof_images/' . $user->back_photo) : '';
    
        return response()->json([
            'status'  => true,
            'data'    => [
                'id_proof_type' => $user->id_proof_type ?? '',
                'front_photo'   => $frontPhotoUrl,
                'back_photo'    => $backPhotoUrl,
            ],
        ]);
    }




    
    
    
    
    
}