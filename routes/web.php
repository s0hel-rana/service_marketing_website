<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PricingController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CaseStudyController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PilotReviewController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\BookCalendarController;
use App\Http\Controllers\Admin\PackageSliderController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServicePackagesController;
use App\Http\Controllers\Admin\CustomerServicesController;
use App\Http\Controllers\Admin\RecommendedServiceController;
use App\Http\Controllers\Admin\CustomerServiceTypeController;
use App\Http\Controllers\Admin\PartnerOutcomeSliderController;
use App\Http\Controllers\Admin\CustomerServicePackagesController;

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
Route::get('/clear-cache', function () {
    Artisan::call('optimize:clear');
    return 'Cache cleared!';
});

Route::get('/', [App\Http\Controllers\Frontend\HomeController::class, 'index'])->name('home');
Route::get('/about-us', [App\Http\Controllers\Frontend\HomeController::class, 'about'])->name('about');
Route::get('/customer-profiles', [App\Http\Controllers\Frontend\HomeController::class, 'serviceCustomer'])->name('service-customers');
Route::get('/customer-profiles/{slug}', [App\Http\Controllers\Frontend\HomeController::class, 'CustomerServiceDetails'])->name('customer.service.details');
Route::get('/services', [App\Http\Controllers\Frontend\ServiceController::class, 'index'])->name('service');
Route::get('/service-details/{slug}', [App\Http\Controllers\Frontend\ServiceController::class, 'details'])->name('service.details');
// service search
Route::post('/service/search', [App\Http\Controllers\Frontend\ServiceController::class, 'ajaxSearch'])->name('service.search');

Route::get('/packages', [App\Http\Controllers\Frontend\HomeController::class, 'package'])->name('package');
Route::get('/case-studies', [App\Http\Controllers\Frontend\CaseStudyController::class, 'index'])->name('case-study');
Route::get('/case-study-details/{slug}', [App\Http\Controllers\Frontend\CaseStudyController::class, 'details'])->name('case-study.details');

Route::get('/blogs', [App\Http\Controllers\Frontend\BlogController::class, 'index'])->name('blog');
Route::get('/blog-details/{slug}', [App\Http\Controllers\Frontend\BlogController::class, 'details'])->name('blog.details');
// blog search
Route::post('/blog/search', [App\Http\Controllers\Frontend\BlogController::class, 'ajaxSearch'])->name('blog.search');

Route::get('/contacts', [App\Http\Controllers\Frontend\ContactController::class, 'index'])->name('contact');
Route::post('/contact/store', [App\Http\Controllers\Frontend\ContactController::class, 'store'])->name('contact.store');

// Save form
Route::post('/save-calendar-form', [App\Http\Controllers\Frontend\ContactController::class, 'bookCalendarStore'])
    ->name('save.calendar.form');

// Calendar page (with ID)
Route::get('/calendar-view/{id}', [App\Http\Controllers\Frontend\ContactController::class, 'viewCalendar'])
    ->name('calendar.view');

// project booking
Route::post('/project-booking', [App\Http\Controllers\Frontend\HomeController::class, 'projectBookSubmit'])->name('project_book.submit');

//subscribe
Route::post('/subscribe/store', [App\Http\Controllers\Frontend\ContactController::class, 'subscribeStore'])->name('subscribe.store');

Route::get('/privacy-policy', [App\Http\Controllers\Frontend\HomeController::class, 'privacyPolicy'])->name('frontend.privacy');
Route::get('/terms-and-condition', [App\Http\Controllers\Frontend\HomeController::class, 'termCondition'])->name('frontend.terms');



Route::middleware(['auth', 'verified'])->prefix('admin')->group(function () {
    Route::get('/dashboard', function () {
    return view('admin.index');
    })->name('dashboard');

    Route::resource('blogs', BlogController::class);
    Route::resource('faqs', FaqController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('case-studies', CaseStudyController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('skills', SkillController::class);
    Route::resource('partners', PartnerController::class);
    Route::resource('teams', TeamController::class);
    Route::resource('sliders', SliderController::class);
    Route::resource('testimonials', TestimonialController::class);
    Route::resource('service-categories', ServiceCategoryController::class);
    Route::resource('partner-outcomes', PartnerOutcomeSliderController::class);
    Route::resource('recommended-services', RecommendedServiceController::class);
    Route::resource('reviews', PilotReviewController::class);
    Route::resource('packages', PackageSliderController::class);
    Route::resource('book-calendars', BookCalendarController::class);
    Route::resource('permissions', PermissionController::class);
    Route::resource('roles', RoleController::class);
    Route::get('roles/{role}/permissions', [RoleController::class, 'addPermissionRole'])->name('roles.addPermissionRole');
    Route::put('roles/{role}/permissions', [RoleController::class, 'updatePermissionRole'])->name('roles.updatePermissionRole');

    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);

    //profile
     Route::get('/update-profile',[App\Http\Controllers\Admin\AdminController::class,'profile'])->name('profile');
     Route::post('/update-profile',[App\Http\Controllers\Admin\AdminController::class,'updateProfile'])->name('profile.update-admin');

    // contact
    Route::get('/contacts', [App\Http\Controllers\Admin\AdminController::class, 'contactIndex'])->name('contact_us');
    Route::delete('/contact/destroy/{id}', [App\Http\Controllers\Admin\AdminController::class, 'contactDestroy'])->name('contact.destroy');
    // subscribe
    Route::get('/subscribes', [App\Http\Controllers\Admin\AdminController::class, 'subscribeIndex'])->name('subscribe');
    Route::delete('/subscribe/destroy/{id}', [App\Http\Controllers\Admin\AdminController::class, 'subscribeDestroy'])->name('subscribe.destroy');

    // calendar request
    Route::get('/calendar-requests', [App\Http\Controllers\Admin\AdminController::class, 'calendarIndex'])->name('calendar_request');
    Route::delete('/calendar-request/destroy/{id}', [App\Http\Controllers\Admin\AdminController::class, 'calendarDestroy'])->name('calendar_request.destroy');
    // project request
    Route::get('/project-requests', [App\Http\Controllers\Admin\AdminController::class, 'projectIndex'])->name('project_request');
    Route::get('/client-requests', [App\Http\Controllers\Admin\AdminController::class, 'clientIndex'])->name('project_request_client');
    Route::delete('/project-request/destroy/{id}', [App\Http\Controllers\Admin\AdminController::class, 'projectDestroy'])->name('project_request.destroy');
    Route::get('/project-request/show/{id}', [App\Http\Controllers\Admin\AdminController::class, 'projectShow'])->name('project_request.show');

    // home
    Route::get('/home-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'homeCreate'])->name('home_setting.create');
    Route::post('/home-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'homeStore'])->name('home_setting.store');
    // about_us
    Route::get('/about-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'aboutCreate'])->name('about_setting.create');
    Route::post('/about-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'aboutStore'])->name('about_setting.store');

    // banner
    Route::get('/banner-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'bannerCreate'])->name('banner_setting.create');
    Route::post('/banner-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'bannerStore'])->name('banner_setting.store');
    // common
    Route::get('/common-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'commonCreate'])->name('common_setting.create');
    Route::post('/common-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'commonStore'])->name('common_setting.store');

    // footer
    Route::get('/footer-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'footerCreate'])->name('footer_setting.create');
    Route::post('/footer-setting-update', [App\Http\Controllers\Admin\SettingController::class, 'footerStore'])->name('footer_setting.store');


     Route::resource('customer-services-type', CustomerServiceTypeController::class);
    // Additional route for status toggle
    Route::post('customer-services-type/toggle-status', [CustomerServiceTypeController::class, 'toggleStatus'])
        ->name('customer-services-type.toggle-status');

    // Route::resource('customer-services', [CustomerServicesController::class]);

    // ==========================================
    // Customer Services Routes (with CKEditor)
    // ==========================================
     Route::resource('customer-services', CustomerServicesController::class);

    // Additional Customer Services Routes
    Route::post('customer-services/toggle-status', [CustomerServicesController::class, 'toggleStatus'])
        ->name('customer-services.toggle-status');

    Route::post('customer-services/upload-image', [CustomerServicesController::class, 'uploadImage'])
        ->name('customer-services.upload-image');

    Route::post('customer-services/bulk-delete', [CustomerServicesController::class, 'bulkDelete'])
        ->name('customer-services.bulk-delete');

    Route::post('customer-services/update-sort-order', [CustomerServicesController::class, 'updateSortOrder'])
        ->name('customer-services.update-sort-order');

        // privacy and policy
        Route::get('/privacy-and-policy', [App\Http\Controllers\Admin\AdminController::class, 'privacyAndPolicy'])->name('admin.privacy.policy');
        Route::post('/save/privacy-and-policy', [App\Http\Controllers\Admin\AdminController::class, 'savePrivacyAndPolicy'])->name('save.privacy.policy');

        // terms and condition
        Route::get('/terms-and-condition', [App\Http\Controllers\Admin\AdminController::class, 'termsAndCondition'])->name('admin.terms.condition');
        Route::post('/save/terms-and-condition', [App\Http\Controllers\Admin\AdminController::class, 'saveTermsAndCondition'])->name('save.terms.condition');


    // Service Packages
    Route::resource('customer-service-packages', CustomerServicePackagesController::class);
    Route::post('customer-service-packages/toggle-status', [CustomerServicePackagesController::class, 'toggleStatus'])
        ->name('customer-service-packages.toggle-status');
    Route::post('customer-service-packages/bulk-delete', [CustomerServicePackagesController::class, 'bulkDelete'])
        ->name('customer-service-packages.bulk-delete');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// routes/web.php
Route::group([
    'middleware' => ['cookie-consent']
], function(){
    // ...
});

require __DIR__.'/auth.php';
