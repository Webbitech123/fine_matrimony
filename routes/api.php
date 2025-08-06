<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DropdownController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MemberController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PublicProfileController;
use App\Http\Controllers\Api\InterestController;
use App\Http\Controllers\Api\ShortlistController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes of authtication
Route::controller(AuthController::class)->group(function() {
    Route::post('/signin', 'signin');
    Route::post('/signup', 'signup');
    Route::post('/signup-otp-verification', 'otpverification');
    Route::post('/user-otp-verification', 'user_verify_otp');
    
});

Route::controller(DropdownController::class)->group(function() {
    
    //region
    
    Route::get('/country', 'country_list');
    Route::get('/state/{id}', 'state_list');
    Route::get('/city/{id}', 'city_list');
    Route::get('/location/{id}', 'location_list');
    
    
    //spritual background
    
    Route::get('/religion', 'religion_list');
    Route::get('/caste/{id}', 'caste_list');
    Route::get('/subcaste/{id}', 'subcaste_list');
    
    
    //others
    
    Route::get('/profile-for', 'profile_for');
    Route::get('/marital-status', 'marital_status');
    Route::get('/dosham-list', 'dosham_list');
    Route::get('/degree-list', 'degree_list');
    Route::get('/employed-in-list', 'employed_in_list');
    Route::get('/occupation-list', 'occupation_list');
    Route::get('/sector-list', 'sector_list');
    Route::get('/family-status', 'family_status');
    Route::get('/family-value', 'family_value');
    Route::get('/family-type', 'family_type');
    Route::get('/raasi-values', 'raasi_list');
    Route::get('/stars/{id}', 'star_list');
    Route::get('/lagnam-values', 'lagnam_list');
    
    
});





Route::middleware('auth:sanctum')->group( function () {
    
    
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::controller(MemberController::class)->group(function() {
        
        //Member search
        Route::post('/member-matches', 'matches');
        
        Route::post('/member-listing', 'member_listing');
        Route::post('/ignored-user-list', 'ignored_user_list');
        Route::post('/add-to-ignore-list', 'add_to_ignore_list');
        Route::post('/remove-from-ignored-list', 'remove_from_ignored_list');
        Route::post('/report-member', 'report_member');
    });
    
    Route::controller(ProfileController::class)->group(function() {
        
        //basic info
        Route::post('/basic-info', 'basic_info');
        Route::post('/basic-info-update', 'basic_info_update');
        
        //education info
        Route::post('/education-info', 'education_info');
        Route::post('/education-info-update', 'education_info_update');
        
        //career info
        Route::post('/career-info', 'career_info');
        Route::post('/career-info-update', 'career_info_update');
        
        //work location info
        Route::post('/work-location-info', 'work_location_info');
        Route::post('/work-location-info-update', 'work_location_info_update');
        
        //Family location info
        Route::post('/family-location-info', 'family_location_info');
        Route::post('/family-location-info-update', 'family_location_info_update');
        
        //Physical Attribute info
        Route::post('/physical-attributes-info', 'physical_attributes_info');
        Route::post('/physical-attributes-info-update', 'physical_attributes_info_update');
        
        //spiritual background info
        Route::post('/spiritual-background-info', 'spiritual_background_info');
        Route::post('/spiritual-background-info-update', 'spiritual_background_info_update');
        
        //spiritual background info
        Route::post('/astrologies-info', 'astrologies_info');
        Route::post('/astrologies-info-update', 'astrologies_info_update');
        
        //family info
        Route::post('/family-info', 'family_info');
        Route::post('/family-info-update', 'family_info_update');
        
        //life style info
        Route::post('/lifestyle-info', 'lifestyle_info');
        Route::post('/lifestyle-info-update', 'lifestyle_info_update');
        
        //Partner expectation
        Route::post('/partner-preference-info', 'partner_preference');
        Route::post('/partner-preference-info-update', 'partner_preference_update');
        
        //Gallery
        Route::post('/gallery-info', 'gallery');
        Route::post('/gallery-info-update', 'gallery_update');
        
        //Horoscope
        Route::post('/horoscope-info', 'horoscope');
        Route::post('/horoscope-info-update', 'horoscope_update');
        
        //Image Delete
        Route::post('/delete-image', 'delete_image');
        
        //Id Proof
        Route::post('/id-proof-info', 'id_proof');
        Route::post('/id-proof-info-update', 'id_proof_update');
        
        
    });
    
    Route::controller(PublicProfileController::class)->group(function() {
        
        //basic info
        Route::post('/get-basic-info', 'get_basic_info');

        //education info
        Route::post('/get-education-info', 'get_education_info');

        //career info
        Route::post('/get-career-info', 'get_career_info');

        //work location info
        Route::post('/get-work-location-info', 'get_work_location_info');

        //Family location info
        Route::post('/get-family-location-info', 'get_family_location_info');

        //Physical Attribute info
        Route::post('/get-physical-attributes-info', 'get_physical_attributes_info');

        //spiritual background info
        Route::post('/get-spiritual-background-info', 'get_spiritual_background_info');

        //spiritual background info
        Route::post('/get-astrologies-info', 'get_astrologies_info');

        //family info
        Route::post('/get-family-info', 'get_family_info');

        //life style info
        Route::post('/get-lifestyle-info', 'get_lifestyle_info');

        //Partner expectation
        Route::post('/get-partner-preference-info', 'get_partner_preference');

        //Gallery
        Route::post('/get-gallery-info', 'get_gallery');

        //Horoscope
        Route::post('/get-horoscope-info', 'get_horoscope');
        
    });
    
    
    Route::controller(InterestController::class)->group(function() {
        Route::post('/my-interests', 'my_interests');
        Route::post('/express-interest', 'express_interest');
        Route::post('/interest-requests', 'interest_requests');
        Route::post('/interest-accept', 'accept_interest');
        Route::post('/interest-reject', 'reject_interest');
    }); 
    
    Route::controller(ShortlistController::class)->group(function() {
        Route::post('/my-shortlists', 'my_shortlists');
        Route::post('/add-to-shortlist', 'add_to_shortlist');
        Route::post('/remove-from-shortlist', 'remove_from_shortlist');
    });   
    
    
    
});


