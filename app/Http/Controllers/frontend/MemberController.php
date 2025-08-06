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
use App\Models\ContactProfile;
use App\Models\DashboardSetting;
use App\Models\LikedProfile;
use App\Models\Nakshatra;
use App\Models\Star;
use Illuminate\Support\Facades\DB;



class MemberController extends Controller
{
    public function index()
    {
        $member             = User::findOrFail(Auth::user()->id);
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
        $nakshatras         = Nakshatra::all();
        $star               = Star::all();
        return view('frontend.member.dashboard', compact('star', 'nakshatras', 'profile_for', 'marital_statuses', 'degree', 'occupation', 'sector', 'raasi', 'lagnam', 'family_status', 'family_type', 'family_value'));
    }


    public function dashboard()
    {
        $member             = User::findOrFail(Auth::user()->id);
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
        $settings = DashboardSetting::firstOrCreate(['id' => 1]);

        return view('frontend.member.main_dashboard', compact('settings', 'profile_for', 'marital_statuses', 'degree', 'occupation', 'sector', 'raasi', 'lagnam', 'family_status', 'family_type', 'family_value'));
    }

    public function success_story()
    {
        $member             = User::findOrFail(Auth::user()->id);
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

        return view('frontend.member.success_story', compact('profile_for', 'marital_statuses', 'degree', 'occupation', 'sector', 'raasi', 'lagnam', 'family_status', 'family_type', 'family_value'));
    }


    public function activities($type = null, $subtype = null)
    {
        $user_id = auth()->user()->id;

        $user = User::where('id', $user_id)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        $member = $user->member;

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }

        $query = User::query()
            ->where('users.deleted', 0)
            ->join('members', 'users.id', '=', 'members.user_id')
            ->where('members.gender', '!=', $member->gender);

        // Filter based on the clicked sidebar item
        switch ($type) {
            case 'interest':
                if ($subtype == 'pending') {
                    $query->join('express_interests', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'express_interests.user_id')
                            ->where('express_interests.interested_by', $user_id)
                            ->where('express_interests.status', 0);
                    });
                } elseif ($subtype == 'by-me') {
                    $query->join('express_interests', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'express_interests.user_id')
                            ->where('express_interests.interested_by', $user_id)
                            ->where('express_interests.status', 1);
                    });
                } elseif ($subtype == 'by-others') {
                    $query->join('express_interests', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'express_interests.interested_by')
                            ->where('express_interests.user_id', $user_id);
                    });
                } else { // All interests
                    $query->where(function ($q) use ($user_id) {
                        $q->whereExists(function ($query) use ($user_id) {
                            $query->select(DB::raw(1))
                                ->from('express_interests')
                                ->whereColumn('express_interests.user_id', 'users.id')
                                ->where('express_interests.interested_by', $user_id);
                        })
                            ->orWhereExists(function ($query) use ($user_id) {
                                $query->select(DB::raw(1))
                                    ->from('express_interests')
                                    ->whereColumn('express_interests.interested_by', 'users.id')
                                    ->where('express_interests.user_id', $user_id);
                            });
                    });
                }
                break;

            case 'shortlist':
                if ($subtype == 'by-me') {
                    $query->join('shortlists', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'shortlists.user_id')
                            ->where('shortlists.shortlisted_by', $user_id);
                    })
                        ->whereNotIn('users.id', function ($query) use ($user_id) {
                            $query->select('user_id')
                                ->from('ignored_users')
                                ->where('ignored_by', $user_id)
                                ->orWhere('user_id', $user_id);
                        })
                        ->whereNotIn('users.id', function ($query) use ($user_id) {
                            $query->select('ignored_by')
                                ->from('ignored_users')
                                ->where('ignored_by', $user_id)
                                ->orWhere('user_id', $user_id);
                        });
                } elseif ($subtype == 'by-others') {
                    $query->join('shortlists', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'shortlists.shortlisted_by')
                            ->where('shortlists.user_id', $user_id);
                    })
                        ->whereNotIn('shortlists.shortlisted_by', function ($query) use ($user_id) {
                            $query->select('user_id')
                                ->from('ignored_users')
                                ->where('ignored_by', $user_id)
                                ->orWhere('user_id', $user_id);
                        })
                        ->whereNotIn('shortlists.shortlisted_by', function ($query) use ($user_id) {
                            $query->select('ignored_by')
                                ->from('ignored_users')
                                ->where('ignored_by', $user_id)
                                ->orWhere('user_id', $user_id);
                        })
                        ->leftJoin('users as shortlisters', 'shortlists.shortlisted_by', '=', 'shortlisters.id')
                        ->where(function ($q) {
                            $q->whereNull('shortlisters.deleted_at')
                                ->orWhere('shortlisters.deleted_at', '');
                        });
                } else { // All shortlists
                    $query->where(function ($q) use ($user_id) {
                        $q->whereExists(function ($query) use ($user_id) {
                            $query->select(DB::raw(1))
                                ->from('shortlists')
                                ->whereColumn('shortlists.user_id', 'users.id')
                                ->where('shortlists.shortlisted_by', $user_id)
                                ->whereNotIn('shortlists.user_id', function ($q) use ($user_id) {
                                    $q->select('user_id')
                                        ->from('ignored_users')
                                        ->where('ignored_by', $user_id)
                                        ->orWhere('user_id', $user_id);
                                });
                        })
                            ->orWhereExists(function ($query) use ($user_id) {
                                $query->select(DB::raw(1))
                                    ->from('shortlists')
                                    ->whereColumn('shortlists.shortlisted_by', 'users.id')
                                    ->where('shortlists.user_id', $user_id)
                                    ->whereNotIn('shortlists.shortlisted_by', function ($q) use ($user_id) {
                                        $q->select('user_id')
                                            ->from('ignored_users')
                                            ->where('ignored_by', $user_id)
                                            ->orWhere('user_id', $user_id);
                                    });
                            });
                    });
                }
                break;

            case 'profile-view':
                if ($subtype == 'by-me') {
                    $query->join('view_profiles', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'view_profiles.user_id')
                            ->where('view_profiles.viewed_by', $user_id);
                    });
                } elseif ($subtype == 'by-others') {
                    $query->join('view_profiles', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'view_profiles.viewed_by')
                            ->where('view_profiles.user_id', $user_id);
                    });
                } else { // All views
                    $query->where(function ($q) use ($user_id) {
                        $q->whereExists(function ($query) use ($user_id) {
                            $query->select(DB::raw(1))
                                ->from('view_profiles')
                                ->whereColumn('view_profiles.user_id', 'users.id')
                                ->where('view_profiles.viewed_by', $user_id);
                        })
                            ->orWhereExists(function ($query) use ($user_id) {
                                $query->select(DB::raw(1))
                                    ->from('view_profiles')
                                    ->whereColumn('view_profiles.viewed_by', 'users.id')
                                    ->where('view_profiles.user_id', $user_id);
                            });
                    });
                }
                break;

            case 'liked-profiles':
                if ($subtype == 'by-me') {
                    $query->join('liked_profiles', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'liked_profiles.user_id')
                            ->where('liked_profiles.liked_by', $user_id);
                    });
                } elseif ($subtype == 'by-others') {
                    $query->join('liked_profiles', function ($join) use ($user_id) {
                        $join->on('users.id', '=', 'liked_profiles.liked_by')
                            ->where('liked_profiles.user_id', $user_id);
                    });
                } else { // All likes
                    $query->where(function ($q) use ($user_id) {
                        $q->whereExists(function ($query) use ($user_id) {
                            $query->select(DB::raw(1))
                                ->from('liked_profiles')
                                ->whereColumn('liked_profiles.user_id', 'users.id')
                                ->where('liked_profiles.liked_by', $user_id);
                        })
                            ->orWhereExists(function ($query) use ($user_id) {
                                $query->select(DB::raw(1))
                                    ->from('liked_profiles')
                                    ->whereColumn('liked_profiles.liked_by', 'users.id')
                                    ->where('liked_profiles.user_id', $user_id);
                            });
                    });
                }
                break;

            default:
                // Default view - show matches based on spiritual background
                $spiritual_background = SpiritualBackground::where('user_id', $user->id)->first();

                if (!$spiritual_background) {
                    return response()->json(['status' => false, 'message' => 'User spiritual background data not found.']);
                }

                $query->join('spiritual_backgrounds', 'users.id', '=', 'spiritual_backgrounds.user_id')
                    ->where('spiritual_backgrounds.religion_id', $spiritual_background->religion_id)
                    ->where('spiritual_backgrounds.caste_id', $spiritual_background->caste_id);
        }

        // Select distinct users to avoid duplicates
        $members = $query->select('users.*')
            ->distinct()
            ->with(['spiritualBackground.religion', 'spiritualBackground.caste', 'spiritualBackground.subCaste', 'member'])
            ->orderBy('users.created_at', 'desc')
            ->get();

        // Transform the data for the view
        $data = $members->map(function ($user) {
            $base_url = config('app.url');

            $default_photo = ($user->member && $user->member->gender == '2')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

            $photo_path = $user->photo
                ? $base_url . '/profile_images/' . $user->photo
                : $default_photo;

            $birthday = $user->member ? $user->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;

            return [
                'id' => $user->id,
                'name' => $user->name ?? null,
                'approved_status' => $user->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
                'religion_name' => $user->spiritualBackground->religion->name ?? null,
                'caste_name' => $user->spiritualBackground->caste->name ?? null,
                'sub_caste_name' => $user->spiritualBackground->subCaste->name ?? null,
            ];
        });


        return view('frontend.member.activities', array_merge(compact('data', 'type', 'subtype')));
    }



    public function message()
    {
        $user_id = auth()->user()->id;

        $user = User::where('id', $user_id)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        $member = $user->member;

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }

        // Fetch member list where users are not deleted and of opposite gender
        $member_list = User::with(['member:id,user_id,birthday,gender'])
            ->where('deleted', 0)
            ->whereHas('member', function ($query) use ($member) {
                $query->where('gender', '!=', $member->gender);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Transform the data for the response
        $data = $member_list->map(function ($item) {

            $base_url = config('app.url');

            // Determine the default gender-based photo
            $default_photo = ($item->member && $item->member->gender == '2')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

            // Check if the user has a photo or use the default based on gender
            $photo_path = $item->photo
                ? $base_url . '/profile_images/' . $item->photo
                : $default_photo;

            $birthday = $item->member ? $item->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;

            return [
                'id' => $item->id,
                'name' => $item->name ?? null,
                'approved_status' => $item->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
            ];
        });

        return view('frontend.member.message', compact('data'));
    }


    public function daily_matches()
    {
        $user_id = auth()->user()->id;

        $user = User::where('id', $user_id)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        $spiritual_background = SpiritualBackground::where('user_id', $user->id)->first();

        if (!$spiritual_background) {
            return response()->json(['status' => false, 'message' => 'User spiritual background data not found.']);
        }

        $member = $user->member;

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }

        // Fetch matching member list where users are not deleted
        $member_list = SpiritualBackground::with([
            'religion:id,name',
            'caste:id,name',
            'subCaste:id,name',
            'user:id,name,approval_status,photo',
            'user.member:id,user_id,birthday'
        ])
            ->where('religion_id', $spiritual_background->religion_id)
            ->where('caste_id', $spiritual_background->caste_id)
            ->whereHas('user', function ($query) {
                $query->where('deleted', 0); // Ensure only non-deleted users are fetched
            })
            ->whereHas('user.member', function ($query) use ($member) {
                $query->where('gender', '!=', $member->gender);
            })
            ->get()
            ->shuffle()
            ->take(10);


        // Transform the data for the response
        $data = $member_list->map(function ($item) {

            $base_url = config('app.url');

            // Determine the default gender-based photo
            $default_photo = ($item->user->member && $item->user->member->gender == '2')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

            // Check if the user has a photo or use the default based on gender
            $photo_path = $item->user->photo
                ? $base_url . '/profile_images/' . $item->user->photo
                : $default_photo;

            $birthday = $item->user->member ? $item->user->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;

            return [
                'id' => $item->user->id,
                'name' => $item->user->name ?? null,
                'approved_status' => $item->user->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
                'religion_name' => $item->religion->name ?? null,
                'caste_name' => $item->caste->name ?? null,
                'sub_caste_name' => $item->subCaste->name ?? null,
            ];
        });

        return view('frontend.member.daily_matches', compact('data'));
    }


    public function mateches_new()
    {
        $member             = User::findOrFail(Auth::user()->id);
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

        return view('frontend.member.mateches_new', compact('profile_for', 'marital_statuses', 'degree', 'occupation', 'sector', 'raasi', 'lagnam', 'family_status', 'family_type', 'family_value'));
    }

    public function partner_preference()
    {
        $marital_statuses   = MaritalStatus::all();
        $degree             = Degree::all();
        $occupation         = Occupation::all();
        $sector             = Sector::all();
        $raasi              = Raasi::all();
        $lagnam             = Lagnam::all();
        $family_status      = FamilyStatus::all();
        $family_type        = FamilyType::all();
        $family_value       = FamilyValue::all();

        return view('frontend.member.partner_preference', compact('marital_statuses', 'degree', 'occupation', 'sector', 'raasi', 'lagnam', 'family_status', 'family_type', 'family_value'));
    }





    public function matches(Request $request)
{
    $user_id = auth()->user()->id;
// dd($user_id);
DB::enableQueryLog();
    // Pass the viewed user IDs to the view
    $viewedUserIds = \App\Models\ViewProfile::where('viewed_by',$user_id)
                         ->pluck('user_id')->toArray();

// Get the query log
$queries = DB::getQueryLog();

// Print the log
// dd($queries);
    $user = User::where('id', $user_id)
        ->where('deleted', 0)
        ->first();

    if (!$user) {
        return response()->json(['status' => false, 'message' => 'User not found.']);
    }

    $member = $user->member;

    if (!$member) {
        return response()->json(['status' => false, 'message' => 'User member data not found.']);
    }

    // Fetch member list where users are not deleted and of opposite gender, and include the like count
    $member_list = User::with(['member:id,user_id,birthday,gender', 'likedProfiles']) // Include likedProfiles relationship
        ->where('deleted', 0)
        ->whereHas('member', function ($query) use ($member) {
            $query->where('gender', '!=', $member->gender);
        })
        ->withCount('likedProfiles') // Count the likes
        ->orderByDesc('liked_profiles_count') // Order by like count descending
        ->get();

    $count = $member_list->count(); // Get count of matching members

    // Transform the data for the response
    $data = $member_list->map(function ($item) {
        $base_url = config('app.url');

        $default_photo = ($item->member && $item->member->gender == '2')
            ? $base_url . '/default_images/female.png'
            : $base_url . '/default_images/male.png';

        $photo_path = $item->photo
            ? $base_url . '/profile_images/' . $item->photo
            : $default_photo;

        $birthday = $item->member ? $item->member->birthday : null;
        $age = $birthday ? Carbon::parse($birthday)->age : null;

        return [
            'id' => $item->id,
            'name' => $item->name ?? null,
            'approved_status' => $item->approval_status ?? null,
            'photo' => $photo_path,
            'birthday' => $birthday,
            'age' => $age,
            'like_count' => $item->liked_profiles_count, // Add the like count to the response
        ];
    });

    // Pass both data and count to the view
    return view('frontend.member.matches', compact('viewedUserIds','data', 'count'));
}






    public function dashboard_matches(Request $request, $var)
    {
        $user_id = auth()->user()->id;

        $user = User::where('id', $user_id)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        $member = $user->member;

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }

        $query = User::with(['member:id,user_id,birthday,gender']);

        // Common filters
        $query->where('deleted', 0)
            ->whereHas('member', function ($q) use ($member) {
                $q->where('gender', '!=', $member->gender);
            });

        // Apply filters based on $var
        switch ($var) {
            case 'dm_matches': // Daily Matches
                $query->where('daily_matches', 1);
                break;

            case 'rj_matches': // Recently Joined
                $query->where('created_at', '>=', Carbon::now()->subDays(30));
                break;

            case 'prm_matches': // Premium Members
                $query->whereHas('member', function ($q) use ($member) {
                    $q->where('gender', '!=', $member->gender)
                        ->where('current_package_id', '!=', '1');
                });
                break;

            case 'near_matches': // Near By Members
                $query->with(['address' => function ($q) {
                    $q->where('type', 'permanent');
                }])->whereHas('address', function ($q) use ($member) {
                    $q->where('type', 'permanent')
                        ->where('city_id', optional($member->user->address)->city_id);
                });
                break;

            case 'adm_matches': // Activities Done on Me
                $query->whereHas('viewed_by_profiles', function ($q) use ($member) {
                    $q->where('viewed_by', $member->user_id);
                });
                break;

            case 'ado_matches': // Activities Done on Others
                $query->whereHas('view_profiles', function ($q) use ($member) {
                    $q->where('user_id', $member->user_id);
                });
                break;

            case 'all_matches':
            default: // Default is all matches
                // No additional filters
                break;
        }

        $member_list = $query->orderBy('created_at', 'desc')->get();
        $count = $member_list->count();

        // Transform data
        $data = $member_list->map(function ($item) {
            $base_url = config('app.url');

            $default_photo = ($item->member && $item->member->gender == '2')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

            $photo_path = $item->photo
                ? $base_url . '/profile_images/' . $item->photo
                : $default_photo;

            $birthday = $item->member ? $item->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;

            return [
                'id' => $item->id,
                'name' => $item->name ?? null,
                'approved_status' => $item->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
            ];
        });

        return view('frontend.member.matches', compact('data', 'count'));
    }




    public function likedProfile(Request $request)
    {
        $user_id = auth()->id();
        $member=[];
        $user = User::where('id', $user_id)
            ->where('deleted', 0)
            ->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        $member = $user->member;

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }

        // Step 1: Get user_ids liked by current user
        $likedUserIds = LikedProfile::where('liked_by', $user_id)->pluck('user_id')->unique()->toArray();

        // Step 2: Count total likes received by each liked profile
        $likesCount = LikedProfile::select('user_id', DB::raw('COUNT(*) as total_likes'))
            ->whereIn('user_id', $likedUserIds)
            ->groupBy('user_id')
            ->orderByDesc('total_likes')
            ->pluck('total_likes', 'user_id'); // returns [user_id => total_likes]

        // Step 3: Get users with their member details
        $member_list = User::with(['member:id,user_id,birthday,gender'])
            ->where('deleted', 0)
            ->whereIn('id', array_keys($likesCount->toArray()))
            ->whereHas('member', function ($query) use ($member) {
                $query->where('gender', '!=', $member->gender);
            })
            ->get()
            ->sortByDesc(function ($user) use ($likesCount) {
                return $likesCount[$user->id] ?? 0;
            })
            ->unique('id'); // Remove any duplicates if they exist

        $count = $member_list->count();

        // Step 4: Transform data
        $data = $member_list->map(function ($item) use ($likesCount) {
            $base_url = config('app.url');

            $default_photo = ($item->member && $item->member->gender == '2')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

            $photo_path = $item->photo
                ? $base_url . '/profile_images/' . $item->photo
                : $default_photo;

            $birthday = $item->member ? $item->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;

            return [
                'id' => $item->id,
                'name' => $item->name ?? null,
                'approved_status' => $item->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
                'member'=>$member,
                'likes_received' => $likesCount[$item->id] ?? 0,
            ];
        });

        return view('frontend.member.likedProfile', compact('data', 'count','member'));
    }







    public function photo_an_horoscope()
    {
        return view('frontend.member.photo_an_horoscope');
    }

    public function verify_my_profile()
    {
        return view('frontend.member.verify_my_profile');
    }

    public function basic_info_update(Request $request, $id)
    {
        // print_r($request->all()); exit();
        $user = User::findOrFail($request->id);
        $user->about      = $request->about;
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

        if ($user) {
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
        } else {
            return back()->with('danger', 'User not found');
        }
    }

    public function career_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
            $career                    = Career::where('user_id', $user->id)->first();
            if (empty($career)) {
                $career = new Career;
                $career->user_id = $request->id;
            }
            $career->occupation            = $request->occupation;
            $career->sector_id             = $request->sector;
            $career->company_department       = $request->company_department;
            $career->designation           = $request->designation;
            $career->monthly_income           = $request->monthly_income;
            $career->transferable_job       = $request->transferable_job;
            $career->save();

            return back()->with('success', 'Career details  has been updated successfully.');
        } else {
            return back()->with('danger', 'User not found');
        }
    }

    public function family_location_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
            $career                    = Address::where('user_id', $user->id)->where('type', 'permanent')->first();
            if (empty($career)) {
                $career = new Address;
                $career->user_id = $request->id;
            }
            $career->type         = 'permanent';
            $career->country_id   = $request->country;
            $career->state_id      = $request->state;
            $career->city_id      = $request->city;
            $career->location_id  = $request->location;
            $career->pincode      = $request->pincode;
            $career->save();

            return back()->with('success', 'Family Location has been updated successfully.');
        } else {
            return back()->with('danger', 'User not found');
        }
    }

    public function work_location_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
            $career                    = Address::where('user_id', $user->id)->where('type', 'present')->first();
            if (empty($career)) {
                $career = new Address;
                $career->user_id = $request->id;
            }
            $career->type         = 'present';
            $career->country_id   = $request->country;
            $career->state_id      = $request->state;
            $career->city_id      = $request->city;
            $career->save();

            return back()->with('success', 'Work Location has been updated successfully.');
        } else {
            return back()->with('danger', 'User not found');
        }
    }

    public function physical_attributes_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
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
        } else {
            return back()->with('danger', 'User not found');
        }
    }

    public function spiritual_background_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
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
        } else {
            return back()->with('danger', 'User not found');
        }
    }


    public function astrology_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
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
            $education->nakshatra  = $request->nakshatra;
            $education->save();

            return back()->with('success', 'Astrology  has been updated successfully');
        } else {
            return back()->with('danger', 'User not found');
        }
    }


    public function family_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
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
        } else {
            return back()->with('danger', 'User not found');
        }
    }


    public function lifestyle_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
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
        } else {
            return back()->with('danger', 'User not found');
        }
    }


    public function partner_preference_update(Request $request)
    {
        $user   = User::findOrFail($request->id);

        if ($user) {
            $education                    = PartnerPreference::where('user_id', $user->id)->first();
            if (empty($education)) {
                $education = new PartnerPreference;
                $education->user_id = $request->id;
            }
            $education->marital_status       = $request->marital_status;
            $education->degree               = $request->degree;
            $education->about               = $request->about;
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
        } else {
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
                $upload->user_id    = auth()->user()->id;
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
        if ($request->hasFile('horoscope')) {
            $uploadedImages = [];

            foreach ($request->file('horoscope') as $image) {

                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();


                $image->move(public_path('horoscope_images'), $imageName);


                $upload             = new Upload();
                $upload->user_id    = auth()->user()->id;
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
        if ($request->profile_image) {
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('profile_images'), $imageName);
            $photo = $imageName;
        }

        $user                       = User::findOrFail(auth()->user()->id);
        $user->photo                = $photo;
        $user->save();

        if ($user) {
            return response()->json(['success' => true, 'message' => 'Profile image updated successfully!']);
        } else {
            return response()->json(['danger' => false, 'message' => 'Image not found!']);
        }
    }


    public function id_proof_update(Request $request)
    {
        $user = User::find(auth()->user()->id);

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



    public function calculateProfileCompletion($userId)
    {
        // Fetch user
        $user = User::find($userId);

        // Criteria for profile completion
        $criteria = [
            'User Info' => !empty($user->name) && !empty($user->email),
            'Member Info' => Member::where('user_id', $userId)->exists(),
            'Education' => Education::where('user_id', $userId)->exists(),
            'Career' => Career::where('user_id', $userId)->exists(),
            'Spiritual Background' => SpiritualBackground::where('user_id', $userId)->exists(),
            'Address' => Address::where('user_id', $userId)->exists(),
            'Physical Attributes' => PhysicalAttribute::where('user_id', $userId)->exists(),
            'Astrology' => Astrology::where('user_id', $userId)->exists(),
            'Family' => Family::where('user_id', $userId)->exists(),
            'Lifestyle' => LifeStyle::where('user_id', $userId)->exists(),
            'Partner Preference' => PartnerPreference::where('user_id', $userId)->exists(),
            'Uploads' => Upload::where('user_id', $userId)->exists(),
        ];

        // Count completed criteria
        $completed = count(array_filter($criteria, function ($value) {
            return $value === true;
        }));

        // Calculate percentage
        $completionPercentage = ($completed / count($criteria)) * 100;

        return round($completionPercentage);
    }




    public function active_members(Request $request)
    {
        $user_id = auth()->user()->id;

        $user = User::where('id', $user_id)->where('deleted', 0)->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.']);
        }

        $spiritual_background = SpiritualBackground::where('user_id', $user->id)->first();

        if (!$spiritual_background) {
            return response()->json(['status' => false, 'message' => 'User spiritual background data not found.']);
        }

        $member = $user->member;

        if (!$member) {
            return response()->json(['status' => false, 'message' => 'User member data not found.']);
        }

        // Fetch matching member list
        $member_list = SpiritualBackground::with([
            'religion:id,name',
            'caste:id,name',
            'subCaste:id,name',
            'user' => function ($query) {
                $query->where('deleted', 0)->select('id', 'name', 'approval_status', 'photo');
            },
            'user.member' => function ($query) {
                $query->select('id', 'user_id', 'birthday', 'gender');
            }
        ])
            ->whereHas('user', function ($query) {
                $query->where('deleted', 0);
            })
            ->whereHas('user.member', function ($query) use ($member) {
                $query->where('gender', '!=', $member->gender);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Transform the data for the response
        $data = $member_list->map(function ($item) {

            $base_url = config('app.url');

            // Determine the default gender-based photo
            $default_photo = ($item->user->member && $item->user->member->gender == '2')
                ? $base_url . '/default_images/female.png'
                : $base_url . '/default_images/male.png';

            // Check if the user has a photo or use the default based on gender
            $photo_path = $item->user->photo
                ? $base_url . '/profile_images/' . $item->user->photo
                : $default_photo;

            $birthday = $item->user->member ? $item->user->member->birthday : null;
            $age = $birthday ? Carbon::parse($birthday)->age : null;

            return [
                'id' => $item->user->id,
                'name' => $item->user->name ?? null,
                'approved_status' => $item->user->approval_status ?? null,
                'photo' => $photo_path,
                'birthday' => $birthday,
                'age' => $age,
                'religion_name' => $item->religion->name ?? null,
                'caste_name' => $item->caste->name ?? null,
                'sub_caste_name' => $item->subCaste->name ?? null,
            ];
        });

        return view('frontend.member.active_members', compact('data'));
    }






    public function contactProfileStore(Request $request)
    {
        $exists = ContactProfile::where('contacted_by', auth()->id())
            ->where('user_id', $request->member_id)
            ->exists();

        if (!$exists) {
            $contact = new ContactProfile();
            $contact->contacted_by = auth()->id();
            $contact->user_id = $request->member_id;
            $contact->save();
        }

        return response()->json(['status' => 'success']);
    }



    public function toggleLike(Request $request)
    {
        $userId = $request->input('user_id');
        $likedBy = auth()->id();

        $exists = \App\Models\LikedProfile::withTrashed()
            ->where('user_id', $userId)
            ->where('liked_by', $likedBy)
            ->first();

        if ($exists) {
            $exists->forceDelete(); // permanently delete the record
            return response()->json(['status' => 'unliked']);
        } else {
            $likedProfile = new \App\Models\LikedProfile();
            $likedProfile->user_id = $userId;
            $likedProfile->liked_by = $likedBy;
            $likedProfile->save();
            return response()->json(['status' => 'liked']);
        }
    }
}
