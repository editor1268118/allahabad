<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\admin\DashboardController;   
use App\Http\Controllers\admin\AuthController; 
use App\Http\Controllers\ContactController; 
use App\Http\Controllers\BusinessListingController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VaranasiController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

use Illuminate\Support\Facades\Artisan;


Route::get('', function () {
    return view('welcome');
});


// Route::get('/storage-link', function () {
//     try {
//         Artisan::call('storage:link');
//         // Artisan::call('route:clear');
//         return "The storage link has been created successfully.";
//     } catch (\Exception $e) {
//         return "Failed to create storage link: " . $e->getMessage();
//     }
// });

Route::get('/storage-link', function () {
    try {
        // Change the link target to public_html directory
        $target = storage_path('app/public');
        $link = public_path('../public_html/storage');  // Adjust the path to public_html

        if (!is_link($link)) {
            symlink($target, $link);
            return "The storage link has been created successfully in public_html.";
        }

        return "The storage link already exists in public_html.";
    } catch (\Exception $e) {
        return "Failed to create storage link: " . $e->getMessage();
    }
});







Route::any('/',[HomeController::class,'home']);
Route::any('review',[HomeController::class,'review']);
Route::any('privacy-policy',[HomeController::class,'privacy_policy']);
Route::any('terms-conditions',[HomeController::class,'terms_conditions']);


// Blog
Route::get('blogs',[HomeController::class,'blogs']);
Route::get('blogs/category/{category}',[HomeController::class,'blogs_category']);
// Blog deatils
Route::any('blog/{slug}',[HomeController::class,'blog_details']);


// Temple
// Unified Business Routes (pointing legacy routes to unified controller)
Route::get('temple/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('tourist-place/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('hotel/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('restaurant/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('hospital/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('school/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('shopping/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('beauty/{slug}',[BusinessListingController::class,'business_detail']);
Route::get('night/{slug}',[BusinessListingController::class,'business_detail']);

Route::post('claim-business/{id}', [BusinessListingController::class, 'claim_business']);
Route::get('nights',[HomeController::class,'fetch_night']);


// Kumbh Mela landing page
Route::redirect('khumbh-mela-2025', 'kumbh-mela', 301);
// kumbh mela fetch
Route::any('kumbh-mela',[HomeController::class,'kumbh_detail_fetch']);




// admin

//login
Route::any('login',[AuthController::class,'login_view'])->name("login");
Route::any('register',[AuthController::class,'register']);
Route::any('logout',[AuthController::class,'logout']);
Route::any('profile',[AuthController::class,'profile'])->middleware('auth');



Route::get('admin/dashboard',[DashboardController::class,'index'])->middleware('auth')->name('admin.dashboard');
Route::post('admin/editor/media/upload',[DashboardController::class,'upload_editor_media'])->middleware('auth')->name('admin.editor.media.upload');
Route::get('hotel',[DashboardController::class,'hotel'])->middleware('auth');
Route::get('place',[DashboardController::class,'place'])->middleware('auth');
Route::get('restaurant',[DashboardController::class,'restaurant'])->middleware('auth');
Route::get('hospital',[DashboardController::class,'hospital'])->middleware('auth');
Route::get('school',[DashboardController::class,'school'])->middleware('auth');
Route::get('shopping',[DashboardController::class,'shopping'])->middleware('auth');
Route::get('admin/beauty',[DashboardController::class,'beauty'])->middleware('auth');
Route::get('admin/media-library',[DashboardController::class,'media_library'])->middleware('auth')->name('admin.media-library.index');
Route::redirect('view_gallery', 'admin/media-library', 301)->middleware('auth');
Route::get('night-view',[DashboardController::class,'night_view'])->middleware('auth');
Route::get('temple-view',[DashboardController::class,'temple_view']);


 
// add hotel
 Route::any('add-hotel',[DashboardController::class,'add_hotel'])->middleware('auth');
 Route::any('add-place',[DashboardController::class,'add_place'])->middleware('auth');
 Route::any('add-restaurant',[DashboardController::class,'add_restaurant'])->middleware('auth');
 Route::any('add-hospital',[DashboardController::class,'add_hospital'])->middleware('auth');
 Route::any('add-school',[DashboardController::class,'add_school'])->middleware('auth');
 Route::any('add-shopping',[DashboardController::class,'add_shopping'])->middleware('auth'); 
 Route::any('add-beauty',[DashboardController::class,'add_beauty'])->middleware('auth');
 Route::any('add-gallery',[DashboardController::class,'add_gallery'])->middleware('auth'); 
 Route::any('add-nightmarket',[DashboardController::class,'add_nightmarket'])->middleware('auth'); 
 Route::any('add-temple',[DashboardController::class,'add_temple']);

 


 // delete
Route::any('delete-place',[DashboardController::class,'delete_place'])->middleware('auth');
Route::any('delete-hotel',[DashboardController::class,'delete_hotel'])->middleware('auth');
Route::any('resturant-delete',[DashboardController::class,'resturant_delete'])->middleware('auth');  
Route::any('hospital-delete',[DashboardController::class,'hospital_delete'])->middleware('auth'); 
Route::any('school-delete',[DashboardController::class,'school_delete'])->middleware('auth');  
Route::any('shopping-delete',[DashboardController::class,'shopping_delete'])->middleware('auth'); 
Route::any('beauty-delete',[DashboardController::class,'beauty_delete'])->middleware('auth');
Route::any('delete-gallery',[DashboardController::class,'delete_gallery'])->middleware('auth');
Route::any('delete-nightmarket', [DashboardController::class, 'delete_nightmarket'])->middleware('auth');




// edit
Route::any('hotel-edit/{id}',[DashboardController::class,'hotel_edit'])->middleware('auth');
Route::any('place-edit/{id}',[DashboardController::class,'place_edit'])->middleware('auth');
Route::any('restaurant-edit/{id}',[DashboardController::class,'restaurant_edit'])->middleware('auth');
Route::any('hospital-edit/{id}',[DashboardController::class,'hospital_edit'])->middleware('auth');
Route::any('school-edit/{id}',[DashboardController::class,'school_edit'])->middleware('auth');
Route::any('shopping-edit/{id}',[DashboardController::class,'shopping_edit'])->middleware('auth');
Route::any('beauty-edit/{id}',[DashboardController::class,'beauty_edit'])->middleware('auth');
Route::any('gallery-edit/{id}',[DashboardController::class,'edit_gallery'])->middleware('auth');
Route::any('edit-nightmarket/{id}',[DashboardController::class,'edit_nightmarket'])->middleware('auth'); 
Route::any('edit-temple/{id}',[DashboardController::class,'edit_temple']);



// Blog
Route::get('today-news',[HomeController::class,'blog']);

// Blog deatils
Route::any('news/details/{id}',[HomeController::class,'blog_details']);


Route::get('admin/blog',[DashboardController::class,'blog'])->middleware('auth');

Route::any('blog-delete',[DashboardController::class,'blog_delete'])->middleware('auth');  

Route::any('add/blog',[DashboardController::class,'blog_add'])->middleware('auth');

Route::any('edit/blog/{id}',[DashboardController::class,'blog_edit'])->middleware('auth');

// gallery
Route::any('gallery',[HomeController::class,'gallery']);
Route::any('gallery/details/{id}',[HomeController::class,'gallery_details']);

// Search
Route::get('search',[SearchController::class,'search']);

// contact
Route::any('contact',[ContactController::class,'contact']);
Route::get('add-listing', [BusinessListingController::class, 'index']);
Route::post('add-listing', [BusinessListingController::class, 'store']);
Route::get('all-services', [BusinessListingController::class, 'all_services']);
Route::get('service-category/{slug}', [BusinessListingController::class, 'category_detail']);
Route::get('business/{slug}', [BusinessListingController::class, 'business_detail']);

// Sitemap
Route::get('sitemap.xml', [SitemapController::class, 'index']);

// SEO Routes for Category + Location
Route::get('{category}-in-{location}', [BusinessListingController::class, 'seo_category_location']);
Route::get('best-{category}-in-{location}', [BusinessListingController::class, 'seo_category_location']);
Route::get('top-{category}-in-{location}', [BusinessListingController::class, 'seo_category_location']);

// News Admin
Route::get('news/categoryview',[DashboardController::class,'new_categoryviews']);
Route::get('news/view',[DashboardController::class,'new_views']);
Route::any('add-categorynews/view',[DashboardController::class,'addNew_views']);
Route::any('add-news',[DashboardController::class,'add_news']);
Route::any('edit-categorynews/view/{id}',[DashboardController::class,'editNew_views']);
Route::any('edit-news/{id}',[DashboardController::class,'edit_news']);

// News Fronted
Route::get('news',[HomeController::class,'news']);
Route::get('all-news/{id}',[HomeController::class,'all_news']);
// Route::get('news-details/{slug}',[HomeController::class,'news_details']);
// Route::get('/{slug}',[HomeController::class,'news_details']);
Route::any('inbox',[HomeController::class,'inbox']);


// vanaras
Route::get('tourist-place-varanasi',[VaranasiController::class,'varanasi']);

// kumbh
Route::get("admin/events", [DashboardController::class, 'events'])->middleware('auth')->name('admin.events.index');
Route::get("admin/events/kumbh",[DashboardController::class,'admin_kumbh'])->middleware('auth')->name('admin.events.kumbh.index');
Route::any("admin/events/kumbh/create",[DashboardController::class,'add_kumbh'])->middleware('auth')->name('admin.events.kumbh.create');
Route::any("admin/events/kumbh/{id}/edit",[DashboardController::class,'edit_kumbh'])->middleware('auth')->name('admin.events.kumbh.edit');
Route::any("admin/events/kumbh/delete",[DashboardController::class,'delete_kumbh'])->middleware('auth')->name('admin.events.kumbh.delete');
Route::redirect("admin/kumbh", "admin/events/kumbh", 301);
Route::redirect("admin/add_kumbh", "admin/events/kumbh/create", 301);
Route::redirect("admin/edit_kumbh/{id}", "admin/events/kumbh/{id}/edit", 301);
Route::get("admin/contact-messages", [DashboardController::class, 'contact_messages'])->middleware('auth');
Route::get("admin/view-message/{id}", [DashboardController::class, 'view_message'])->middleware('auth');
Route::post("admin/reply-message/{id}", [DashboardController::class, 'reply_message'])->middleware('auth');
Route::get("admin/business-listings", [DashboardController::class, 'business_listings'])->middleware('auth');
Route::post("admin/approve-business/{id}", [DashboardController::class, 'approve_business'])->middleware('auth');
Route::post("admin/delete-business/{id}", [DashboardController::class, 'delete_business'])->middleware('auth');
Route::get("admin/locations", [DashboardController::class, 'locations'])->middleware('auth');
Route::get("admin/leads", [DashboardController::class, 'leads'])->middleware('auth');
Route::post("admin/toggle-featured/{id}", [DashboardController::class, 'toggle_featured'])->middleware('auth');

// Admin Plan Management Routes
Route::get("admin/plans", [\App\Http\Controllers\Admin\PlanController::class, 'index'])->middleware('auth')->name('admin.plans.index');
Route::get("admin/plans/create", [\App\Http\Controllers\Admin\PlanController::class, 'create'])->middleware('auth')->name('admin.plans.create');
Route::post("admin/plans", [\App\Http\Controllers\Admin\PlanController::class, 'store'])->middleware('auth')->name('admin.plans.store');
Route::get("admin/plans/{plan}/edit", [\App\Http\Controllers\Admin\PlanController::class, 'edit'])->middleware('auth')->name('admin.plans.edit');
Route::put("admin/plans/{plan}", [\App\Http\Controllers\Admin\PlanController::class, 'update'])->middleware('auth')->name('admin.plans.update');
Route::delete("admin/plans/{plan}", [\App\Http\Controllers\Admin\PlanController::class, 'destroy'])->middleware('auth')->name('admin.plans.destroy');
// Admin Category Management Routes
Route::resource('admin/categories', \App\Http\Controllers\admin\CategoryController::class)->except(['show'])->middleware('auth');

// Admin Site Settings Routes
Route::get("admin/settings", [\App\Http\Controllers\admin\SettingController::class, 'index'])->middleware('auth');
Route::post("admin/settings", [\App\Http\Controllers\admin\SettingController::class, 'update'])->middleware('auth');

// Admin Static Pages Routes
Route::get("admin/pages", [\App\Http\Controllers\admin\PageController::class, 'index'])->middleware('auth');
Route::get("admin/pages/{id}/edit", [\App\Http\Controllers\admin\PageController::class, 'edit'])->middleware('auth');
Route::post("admin/pages/{id}", [\App\Http\Controllers\admin\PageController::class, 'update'])->middleware('auth');

// Admin Verification Routes
Route::get("admin/verifications", [VerificationController::class, 'adminIndex'])->middleware('auth');
Route::post("admin/verify-action/{id}", [VerificationController::class, 'adminAction'])->middleware('auth');

// SaaS Transformation Routes
Route::post('submit-lead', [App\Http\Controllers\LeadController::class, 'store']);

// Vendor Routes
Route::group(['prefix' => 'vendor', 'middleware' => ['auth', 'role:vendor']], function () {
    Route::get('dashboard', [App\Http\Controllers\Vendor\DashboardController::class, 'index']);
    Route::get('listing', [App\Http\Controllers\Vendor\DashboardController::class, 'my_listing']);
});


// kumbh mela
Route::any('kumbh-mela/{slug}',[HomeController::class,'kumbh_detail']);







// hotel 
// Route::get('all-hotel/{slug}',[HomeController::class,'all_hotel']);
// Route::get('fetch-hotel',[HomeController::class,'fetchhotel']);
// restaurant
// Route::get('all-restaurant/{slug}',[HomeController::class,'all_restaurant']);
// Route::get('fetch-restaurant',[HomeController::class,'fetchrestaurant']);
// hospital
// Route::get('all-hospital/{slug}',[HomeController::class,'all_hospital']);
// Route::get('fetch-hospital',[HomeController::class,'fetchhospital']);
// school
// Route::get('all-school/{slug}',[HomeController::class,'all_school']);
// Route::get('fetch-school',[HomeController::class,'fetchschool']);
// shopping
// Route::get('all-shopping/{slug}',[HomeController::class,'all_shopping']);
// Route::get('shopping-details/{slug}',[HomeController::class,'shopping_details']);
// Route::get('fetch-shopping',[HomeController::class,'fetchshopping']);
// night
// Route::any('all-night/{id}',[HomeController::class,'all_night']);
// Route::get('fetch-night',[HomeController::class,'fetch_night']);









// User Dashboard (Post-Claim)
Route::group(['prefix' => 'dashboard', 'middleware' => ['auth']], function () {
    Route::get('my-businesses', [UserDashboardController::class, 'index'])->name('user.dashboard.index');
    Route::get('edit-listing/{listing}', [UserDashboardController::class, 'edit'])
        ->middleware('listing_owner')->name('user.dashboard.edit');
    Route::post('update-listing/{listing}', [UserDashboardController::class, 'update'])
        ->middleware('listing_owner')->name('user.dashboard.update');
    Route::get('leads', [UserDashboardController::class, 'leads'])->name('user.dashboard.leads');
    Route::get('profile', [UserDashboardController::class, 'profile'])->name('user.dashboard.profile');
    Route::post('profile', [UserDashboardController::class, 'updateProfile'])->name('user.dashboard.profile.update');
    
    // Verification
    Route::get('business/{id}/verify', [VerificationController::class, 'showUploadForm'])->name('user.dashboard.verify');
    Route::post('business/{id}/verify', [VerificationController::class, 'submitVerification'])->name('user.dashboard.verify.submit');

    // Plans & Upgrades
    Route::get('business/{id}/plans', [\App\Http\Controllers\SubscriptionController::class, 'index'])->name('user.plans');
    Route::post('business/{id}/checkout', [\App\Http\Controllers\SubscriptionController::class, 'checkout'])->name('user.plans.checkout');
});

Route::post('submit-inquiry', [LeadController::class, 'store'])->name('inquiry.submit');
