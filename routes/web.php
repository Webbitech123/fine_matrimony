<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\admin\UserController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\PackageController;
use App\Http\Controllers\admin\StaffController;
use App\Http\Controllers\admin\RoleController;
use App\Http\Controllers\admin\HappystoriesController;
use App\Http\Controllers\admin\ChangePasswordController;

use App\Http\Controllers\admin\profile_attributes\CountryController;
use App\Http\Controllers\admin\profile_attributes\StateController;
use App\Http\Controllers\admin\profile_attributes\CityController;
use App\Http\Controllers\admin\profile_attributes\LocationController;
use App\Http\Controllers\admin\profile_attributes\ReligionController;
use App\Http\Controllers\admin\profile_attributes\CasteController;
use App\Http\Controllers\admin\profile_attributes\SubcasteController;
use App\Http\Controllers\admin\profile_attributes\MemberLanguagesController;
use App\Http\Controllers\admin\profile_attributes\familyValueController;
use App\Http\Controllers\admin\profile_attributes\familyTypeController;
use App\Http\Controllers\admin\profile_attributes\familyStatusController;

use App\Http\Controllers\frontend\AuthController;
use App\Http\Controllers\frontend\HomeController;
use App\Http\Controllers\frontend\MemberController;
use App\Http\Controllers\frontend\DropdownController;
use App\Http\Controllers\frontend\ProfileController;
use App\Http\Controllers\frontend\ExpressInterestController;
use App\Http\Controllers\frontend\ShortlistController;
use App\Http\Controllers\frontend\IgnoredUserController;
use App\Http\Controllers\ReportedUserController;

use App\Http\Controllers\PackagePaymentController;
use App\Http\Controllers\InstamojoController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\MemberBulkAddController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('frontend.index');
})->name('home');

Route::get('/login-with-otp', function () {
    return view('frontend.auth.login_with_otp');
})->name('login_with_otp');

Route::get('forgot-password-step1', function () {
    return view('frontend.auth.forgot_password_step1');
})->name('forgot_password_step1');

Route::controller(AuthController::class)->group(function(){
    Route::get('user/login','login')->name('user.login');
    Route::post('user/signup','signup')->name('user.signup');
    Route::post('user-verification','otpvarification')->name('otpvarification');
    Route::get('user-resend-otp/{user_id}','userresendOtp')->name('userresendOtp');
    Route::post('verify-login','verify_login')->name('verify.login');
    Route::post('verify-user','verify_user')->name('verify.user.otp');
    Route::post('user-verify-otp','user_verify_otp')->name('user.otp.verify');
    Route::get('login-resend-otp/{user_id}','loginresendOtp')->name('loginresendOtp');
    Route::post('forgot-password-step2','forgot_password_step2')->name('forgot_password_step2');
    Route::any('verification_code','verification_code')->name('verification_code');
    Route::post('reset-password','reset_password')->name('reset_password');
});

Route::controller(DropdownController::class)->group(function(){
    Route::post('user/get-castes','getCastes')->name('get.castes');
    Route::post('user/get-subcastes','getSubCastes')->name('get.subcastes');
    Route::get('get-all-castes/{religion_id}', 'getCastes')->name('get.all.castes');
    Route::get('get-all-subcastes/{caste_id}', 'getSubCastes')->name('get.all.subcastes');
    Route::get('get-city-pincode/{city_id}', 'getPincode')->name('get.pincode');
    Route::get('get-all-states/{country_id}', 'getStates')->name('get.states');
    Route::get('get-all-cities/{state_id}', 'getCities')->name('get.cities');
    Route::get('get-all-locations/{cityId}', 'getLocations')->name('get.all.locations');
    Route::get('get-location-pincode/{locationId}', 'getLocationPincode')->name('get.location.pincode');
    Route::get('get-all-moonsign/{sun_sign_id}', 'getMoonSign')->name('get.all.moonsign');

});

Route::controller(HomeController::class)->group(function(){
    Route::get('user/member-search','member_search')->name('member.search');
    Route::get('user/packages','packages')->name('packages');
    Route::get('about','about')->name('about');
    Route::get('faq','faq')->name('faq');
    Route::get('contact','contact')->name('contact');
});


// Auth Check For User

Route::middleware(['user.auth'])->group(function(){

    Route::controller(AuthController::class)->group(function(){
        Route::get('user/logout','logout')->name('user.logout');
    });

    Route::controller(HomeController::class)->group(function(){
        Route::any('/member-listing', 'member_listing')->name('member.listing');
        Route::post('/states/get_state_by_country', 'get_state_by_country')->name('states.get_state_by_country');
        Route::post('/cities/get_cities_by_state', 'get_cities_by_state')->name('cities.get_cities_by_state');
        Route::post('/castes/get_caste_by_religion', 'get_caste_by_religion')->name('castes.get_caste_by_religion');
        Route::post('/sub-castes/get_sub_castes_by_religion', 'get_sub_castes_by_religion')->name('sub_castes.get_sub_castes_by_religion');
    });

    Route::get('user/change-password', function () {
        return view('frontend.member.change_password');
    })->name('user.change_password');

    Route::controller(MemberController::class)->group(function(){
        // Route::get('user/my-dashboard-old','dashboard_old')->name('user.main.dashboard.old');
        Route::get('user/my-dashboard','dashboard')->name('user.main.dashboard'); //new
        Route::get('user/success_story','success_story')->name('user.main.success_story'); //new
        Route::get('user/daily-matches','daily_matches')->name('user.main.daily_matches');
        Route::get('/activities/{type?}/{subtype?}', 'activities')->name('user.main.activities');
        Route::get('user/message','message')->name('user.main.message'); //new
        Route::get('user/my-profile','index')->name('user.dashboard');
        Route::get('user/partner_preference','partner_preference')->name('user.partner_preference');
        Route::get('user/matches','matches')->name('user.matches');
        Route::get('all-members','active_members')->name('active_members');
        Route::get('user/photo_an_horoscope','photo_an_horoscope')->name('user.photo_an_horoscope');
        Route::get('user/verify_my_profile','verify_my_profile')->name('user.verify_my_profile');

        Route::post('/store-contact-profile', 'contactProfileStore')->name('store.contact.profile');

        Route::post('/like-profile', 'toggleLike')->name('profile.like');

        Route::get('user/liked-profile','likedProfile')->name('user.liked.profile');

        Route::get('matches/{var}','dashboard_matches')->name('dashboard.matches');



        Route::post('members/basic_info_update/{id}','basic_info_update')->name('member.basic_info_update');
        Route::post('members/education_update/{id}','education_update')->name('member.education_update');
        Route::post('members/career_update/{id}','career_update')->name('member.career_update');
        Route::post('members/family-location-update/{id}','family_location_update')->name('member.family_location_update');
        Route::post('members/work-location-update/{id}','work_location_update')->name('member.work_location_update');
        Route::post('members/physical-attributes-update/{id}','physical_attributes_update')->name('member.physical_attributes_update');
        Route::post('members/spiritual-background-update/{id}','spiritual_background_update')->name('member.spiritual_background_update');
        Route::post('members/astrology-update/{id}','astrology_update')->name('member.astrology_update');
        Route::post('members/family-update/{id}','family_update')->name('member.family_update');
        Route::post('members/lifestyle-update/{id}','lifestyle_update')->name('member.lifestyle_update');
        Route::post('members/partner-preference-update/{id}','partner_preference_update')->name('member.partner_preference_update');
        Route::post('members/id-proof-update/{id}','id_proof_update')->name('member.id_proof_update');

        Route::post('members/profile-image-upload', 'profileImageUpload')->name('profile.image.upload');
        Route::post('members/gallery-update', 'gallery_update')->name('gallery.update');
        Route::post('members/horoscope-update', 'horoscope_update')->name('horoscope.update');
        Route::delete('members/delete-image', 'delete_image')->name('image.delete');


    });

    Route::controller(ProfileController::class)->group(function(){
        Route::get('members/member-profile/{id}','index')->name('member_profile');
        Route::post('members/view-contact-details','viewContactDetails')->name('view_contact_details');
        Route::post('members/view-gallery-details','viewGalleryDetails')->name('view_gallery_details');
        Route::post('members/view-horoscope-details','viewHoroscopeDetails')->name('view_horoscope_details');
        Route::get('/package-payment-methods/{id}', 'package_payemnt_methods')->name('package_payment_methods');
    });

    Route::controller(PackagePaymentController::class)->group(function(){
        Route::post('/package-payment', 'store')->name('package.payment');
        Route::get('/user-package-payment-invoice/{id}', 'package_payment_invoice')->name('user.package_payment.invoice');
    });

    Route::controller(InstamojoController::class)->group(function(){
        Route::get('/instamojo/payment/pay-success', 'success')->name('instamojo.success');
    });

    Route::controller(RazorpayController::class)->group(function(){
        Route::post('rozer/payment/pay-success', 'payment')->name('payment.rozer');
    });




    // Express Interest
    Route::controller(ExpressInterestController::class)->group(function(){
        Route::get('/my-interests', 'index')->name('my_interests.index');
        Route::get('/interest/requests', 'interest_requests')->name('interest_requests');
        Route::post('/interest/accept', 'accept_interest')->name('accept_interest');
        Route::post('/interest/reject', 'reject_interest')->name('reject_interest');
        Route::post('/interest/store', 'store')->name('express-interest.store');
    });


    // ShortList list, Add, Remove
    Route::controller(ShortlistController::class)->group(function(){
        Route::get('/my-shortlists', 'index')->name('my_shortlists');
        Route::get('/others-shortlists', 'shortlist')->name('other_shortlists');
        Route::post('/member/add-to-shortlist', 'create')->name('member.add_to_shortlist');
        Route::post('/member/remove-from-shortlist', 'remove')->name('member.remove_from_shortlist');
    });


    // Ignore list, Add, Remove
    Route::controller(IgnoredUserController::class)->group(function(){
        Route::get('/ignored-list', 'index')->name('my_ignored_list');
        Route::post('/member/add-to-ignore-list', 'add_to_ignore_list')->name('member.add_to_ignore_list');
        Route::post('/member/remove-from-ignored-list', 'remove_from_ignored_list')->name('member.remove_from_ignored_list');
    });


    // Report member
    Route::controller(ReportedUserController::class)->group(function(){
        Route::post('members/report-users','store')->name('reportusers.store');
    });















});






                                                                     //For Admin




Route::get('/admin', function () {
    return view('admin.signin');
})->name('admin');


Route::controller(AdminController::class)->group(function(){
    Route::post('admin/login','admin_login')->name('admin.login');
    Route::get('admin/logout','admin_logout ')->name('admin.logout');
});




// Auth Check For Admin

Route::middleware(['admin.auth'])->group(function(){

    Route::controller(AdminController::class)->group(function(){
        Route::get('admin/logout','admin_logout')->name('admin.logout');
        Route::get('dashboard','index')->name('admin.dashboard');

        Route::put('admin/header-update','headerUpdate')->name('header.update');
        Route::put('admin/footer-update','footerUpdate')->name('footer.update');
        Route::get('admin/dashboard-settings', 'DashboardSettingsPage')->name('dashboard_settings');
        Route::put('admin/dashboard-settings', 'DashboardSettingsUpdate')->name('dashboard_settings.update');

        Route::put('admin/teams-an-conditions-update','teamsConditionsUpdate')->name('teams_conditions.update');
        Route::put('admin/privacy-policy-update','privacyPolicyUpdate')->name('privacy_policy.update');

        Route::get('/report', 'user_report')->name('admin.report');


        //Member Report - pdf
        Route::get('/download/free-member', 'pdf_download_free_member')->name('pdf.free_member');
        Route::get('/download/Premium-member', 'pdf_download_premium_member')->name('pdf.premium_member');

        //Member Report - Excel
        Route::post('/download/free-member-excel', 'excel_download_free_member')->name('free_member_export.index');
        Route::post('/download/Premium-member-excel', 'excel_download_premium_member')->name('premium_member_export.index');



    });

    Route::controller(UserController::class)->group(function(){
        Route::get('users/{id}','index')->name('member.index');
        Route::get('users/view/{id}','view')->name('member.view');
        Route::get('users/edit/{id}','edit')->name('member.edit');
        Route::post('/members/block', 'block')->name('members.block');
        Route::get('/unverified-members/{id}', 'unverified_members')->name('unverified_members');
        Route::get('/view-all-notification', 'viewAllNotification')->name('view.all.notification');
    });


    Route::get('/admin-header', function () {
        return view('admin.page.header');
    })->name('admin.header');

    Route::get('/admin-footer', function () {
        return view('admin.page.footer');
    })->name('admin.footer');

    Route::get('/admin-teams-an-conditions', function () {
        return view('admin.page.teams_conditions');
    })->name('admin.teams_conditions');

    Route::get('/admin-privacy-policy', function () {
        return view('admin.page.privacy_policy');
    })->name('admin.privacy_policy');



    Route::controller(UserController::class)->group(function(){

        Route::post('admin/members/basic_info_update/{id}','basic_info_update')->name('admin.member.basic_info_update');
        Route::post('admin/members/education_update/{id}','education_update')->name('admin.member.education_update');
        Route::post('admin/members/career_update/{id}','career_update')->name('admin.member.career_update');
        Route::post('admin/members/family-location-update/{id}','family_location_update')->name('admin.member.family_location_update');
        Route::post('admin/members/work-location-update/{id}','work_location_update')->name('admin.member.work_location_update');
        Route::post('admin/members/physical-attributes-update/{id}','physical_attributes_update')->name('admin.member.physical_attributes_update');
        Route::post('admin/members/spiritual-background-update/{id}','spiritual_background_update')->name('admin.member.spiritual_background_update');
        Route::post('admin/members/astrology-update/{id}','astrology_update')->name('admin.member.astrology_update');
        Route::post('admin/members/family-update/{id}','family_update')->name('admin.member.family_update');
        Route::post('admin/members/lifestyle-update/{id}','lifestyle_update')->name('admin.member.lifestyle_update');
        Route::post('admin/members/partner-preference-update/{id}','partner_preference_update')->name('admin.member.partner_preference_update');
        Route::post('admin/members/id-proof-update/{id}','id_proof_update')->name('admin.member.id_proof_update');
        Route::post('admin/members/id-proof-status-update/{id}','id_proof_status_update')->name('admin.member.id_proof_status_update');

        Route::post('admin/members/profile-image-upload', 'profileImageUpload')->name('admin.profile.image.upload');
        Route::post('admin/members/gallery-update', 'gallery_update')->name('admin.gallery.update');
        Route::post('admin/members/horoscope-update', 'horoscope_update')->name('admin.horoscope.update');
        Route::delete('admin/members/delete-image', 'delete_image')->name('admin.image.delete');


        Route::get('user-create','UserCreate')->name('user.create');
        Route::post('admin/members/store', 'admin_create_user')->name('admin.create.user');
        Route::get('admin/members/destroy/{id}', 'memberDestroy')->name('member.destroy');

    });




    Route::controller(StaffController::class)->group(function(){
        Route::get('staffs','index')->name('staff.index');
        Route::get('staff/add','add')->name('add.staff');
        Route::post('staff/store','store')->name('staff.store');
        Route::get('staff/edit/{id}','edit')->name('staffs.edit');
        Route::any('staff/update','update')->name('staffs.update');
        Route::get('staff/destroy/{id}','destroy')->name('staffs.destroy');
    });


    Route::controller(RoleController::class)->group(function(){
        Route::get('roles','index')->name('role.index');
        Route::get('role/add','add')->name('add.role');
        Route::post('role/store','store')->name('role.store');
        Route::get('role/store{id}','edit')->name('roles.edit');
        Route::any('role/update/{id}','update')->name('roles.update');
        Route::get('role/destroy/{id}','destroy')->name('roles.destroy');
    });

    //country

    Route::resource('/countries', CountryController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(CountryController::class)->group(function () {
        Route::get('/countries/destroy/{id}','destroy')->name('countries.destroy');
    });


    //state

    Route::resource('/states', StateController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(StateController::class)->group(function () {
        Route::get('/states/destroy/{id}','destroy')->name('states.destroy');
    });


    //city

    Route::controller(CityController::class)->group(function () {
        Route::get('/cities/destroy/{id}','destroy')->name('cities.destroy');
    });

    Route::resource('/cities', CityController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);


    Route::controller(LocationController::class)->group(function(){
        Route::get('get-states/{country_id}','getStates')->name('getStates');
        Route::get('/get-cities/{stateId}', 'getCities');
    });

    //locations

    Route::controller(LocationController::class)->group(function () {
        Route::get('/locations/destroy/{id}','destroy')->name('locations.destroy');
    });

    Route::resource('/locations', LocationController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);


    //religion

    Route::resource('/religions', ReligionController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(ReligionController::class)->group(function () {
        Route::get('/religions/destroy/{id}','destroy')->name('religions.destroy');
    });


    //caste

    Route::resource('/castes', CasteController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(CasteController::class)->group(function () {
        Route::get('/castes/destroy/{id}','destroy')->name('castes.destroy');
    });


    //subcaste

    Route::resource('/subcastes', SubcasteController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(SubcasteController::class)->group(function () {
        Route::get('/subcastes/destroy/{id}','destroy')->name('subcastes.destroy');
    });

    Route::controller(SubcasteController::class)->group(function(){
        Route::get('get-castes/{religion_id}','getCaste')->name('getCastes');
    });


    //Member Language

    Route::resource('/memberLanguages', MemberLanguagesController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(MemberLanguagesController::class)->group(function () {
        Route::get('/memberLanguages/destroy/{id}','destroy')->name('memberLanguages.destroy');
    });


    //family Value

    Route::resource('/familyValues', familyValueController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(familyValueController::class)->group(function () {
        Route::get('/familyValues/destroy/{id}','destroy')->name('familyValues.destroy');
    });


    //family Type

    Route::resource('/familyTypes', familyTypeController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(familyTypeController::class)->group(function () {
        Route::get('/familyTypes/destroy/{id}','destroy')->name('familyTypes.destroy');
    });


    //family Status

    Route::resource('/familyStatuses', familyStatusController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(familyStatusController::class)->group(function () {
        Route::get('/familyStatuses/destroy/{id}','destroy')->name('familyStatuses.destroy');
    });


    //packages

    Route::resource('/packages', PackageController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);

    Route::controller(PackageController::class)->group(function () {
        Route::get('/packages/destroy/{id}','destroy')->name('packages.destroy');
    });

    Route::post('/packages/status/{id}', [PackageController::class, 'updateStatus'])->name('packages.updateStatus');



    // Bulk member
    Route::controller(MemberBulkAddController::class)->group(function () {
        Route::get('/member-bulk-add/index', 'index')->name('member_bulk_add.index');
        Route::get('/download/profile-for', 'pdf_download_profile_for')->name('pdf.profile_for');
        Route::get('/download/package', 'pdf_download_package')->name('pdf.package');
        Route::post('/bulk-member-upload', 'bulk_upload')->name('bulk_member_upload');
    });


    Route::controller(ReportedUserController::class)->group(function () {
        Route::get('/reported-members/{id}', 'reported_members')->name('reported_members');
        Route::get('/reported/destroy/{id}', 'destroy')->name('report_destrot.destroy');
    });



    Route::controller(PackagePaymentController::class)->group(function(){
        Route::get('/admin-package-payments', 'index')->name('package-payments.index');
    });

    Route::resource('/happy-stories', HappystoriesController::class)->only([
        'index', 'store', 'create', 'show', 'edit', 'update'
    ]);
    Route::controller(HappystoriesController::class)->group(function () {
        Route::get('/happy-stories/destroy/{id}','destroy')->name('happy-stories.destroy');
    });

    Route::controller(PackagePaymentController::class)->group(function(){
        Route::get('/package-payment-invoice/{id}', 'package_payment_invoice_admin')->name('package_payment.invoice_admin');
    });


    Route::controller(ChangePasswordController::class)->group(function(){
        Route::get('/admin-change-password','showChangePasswordForm')->name('password.change');
        Route::post('/change-password','changePassword')->name('password.update');
    });


    //other

    Route::controller(AdminController::class)->group(function(){
        Route::get('admin/dashboard','index')->name('admin.dashboard');
    });


    Route::get('/contact-us-queries', function () {
        return view('admin.contact_us_queries');
    })->name('contact_us_queries');


});
