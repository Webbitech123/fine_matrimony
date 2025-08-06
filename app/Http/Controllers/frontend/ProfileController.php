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
use App\Models\ViewContact;
use App\Models\ViewProfile;
use App\Models\ViewHoroscope;
use App\Models\ViewGallery;
use App\Models\Package;


class ProfileController extends Controller
{
    public function index($id)
    {

        if (User::find($id)) {
            if (!ViewProfile::where(['user_id' => $id, 'viewed_by' => Auth::user()->id])->first() || ViewContact::where(['id' => Auth::user()->id, 'viewed_by' => $id])->first()) {
                $interest                = new ViewProfile();
                $interest->user_id       = $id;
                $interest->viewed_by     = Auth::user()->id;
                $interest->save();

            }
        }


        $user               = User::findOrFail($id);
        $profile_for        = ProfileFor::all();
        $marital_statuses   = MaritalStatus::all();
        $degree             = Degree::all();
        $occupation         = Occupation::all();
        $sector             = Sector::all();
        $raasi              = Raasi::all();
        $lagnam             = Lagnam::all();
        $family_status      = FamilyStatus::all();
        $family_type        = FamilyType::all();
        $family_value       = FamilyValue::all();

        // dd($user);

        return view('frontend.member.public_profile.index',compact('user','profile_for','marital_statuses','degree','occupation','sector','raasi','lagnam','family_status','family_type','family_value'));
    }

    public function viewContactDetails(Request $request)
    {
        // dd($request->all());
        if (User::find($request->id)) {
            if (!ViewContact::where(['user_id' => $request->id, 'viewed_by' => Auth::user()->id])->first() || ViewContact::where(['id' => Auth::user()->id, 'viewed_by' => $request->id])->first()) {
                $interest                = new ViewContact();
                $interest->user_id       = $request->id;
                $interest->viewed_by     = Auth::user()->id;
                $interest->save();

                $member = Member::where('user_id', Auth::id())->first();

                if ($member) {
                    $member->remaining_contact_view -= 1;
                    $member->save();
                }


                return 1;

            }
            return 0;
        }
        return 0;
    }

    public function viewGalleryDetails(Request $request)
    {
        // dd($request->all());
        if (User::find($request->id)) {
            if (!ViewGallery::where(['user_id' => $request->id, 'viewed_by' => Auth::user()->id])->first() || ViewGallery::where(['id' => Auth::user()->id, 'viewed_by' => $request->id])->first()) {
                $interest                = new ViewGallery();
                $interest->user_id       = $request->id;
                $interest->viewed_by     = Auth::user()->id;
                $interest->save();

                $member = Member::where('user_id', Auth::id())->first();

                if ($member) {
                    $member->remaining_gallery_image_view -= 1;
                    $member->save();
                }


                return 1;

            }
            return 0;
        }
        return 0;
    }

    public function viewHoroscopeDetails(Request $request)
    {
        // dd($request->all());
        if (User::find($request->id)) {
            if (!ViewHoroscope::where(['user_id' => $request->id, 'viewed_by' => Auth::user()->id])->first() || ViewHoroscope::where(['id' => Auth::user()->id, 'viewed_by' => $request->id])->first()) {
                $interest                = new ViewHoroscope();
                $interest->user_id       = $request->id;
                $interest->viewed_by     = Auth::user()->id;
                $interest->save();

                $member = Member::where('user_id', Auth::id())->first();

                if ($member) {
                    $member->remaining_horoscope_view -= 1;
                    $member->save();
                }


                return 1;

            }
            return 0;
        }
        return 0;
    }

    public function package_payemnt_methods($id)
    {
        $package = Package::where('id',decrypt($id))->first();
        return view('frontend.package.select_payemnt_method', compact('package'));
    }





}
