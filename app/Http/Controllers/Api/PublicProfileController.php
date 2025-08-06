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


class PublicProfileController extends Controller
{
    
    public function get_basic_info(Request $request)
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
    
    
    public function get_education_info(Request $request)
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
    
    
    public function get_career_info(Request $request)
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
    
    
    
    public function get_work_location_info(Request $request)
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
    
    
    
    public function get_family_location_info(Request $request)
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
    
    
    public function get_physical_attributes_info(Request $request)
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
    
    
    public function get_spiritual_background_info(Request $request)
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
    
    
    public function get_astrologies_info(Request $request)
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
    
    
    
    public function get_family_info(Request $request)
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
    
    
    
    public function get_lifestyle_info(Request $request)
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
    
    
    
    public function get_partner_preference(Request $request)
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
    
    
    
    public function get_gallery(Request $request)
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
    
    
    
    public function get_horoscope(Request $request)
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
    
    
    
    
    
    
    
}