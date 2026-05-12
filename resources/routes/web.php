<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\admin\DashboardController;   
use App\Http\Controllers\admin\AuthController; 
use App\Http\Controllers\ContactController; 
use App\Http\Controllers\VaranasiController; 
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

Route::get('', function () {
    return view('welcome');
});


Route::get('/storage/{filename}', function ($filename) {
    $path = storage_path('app/public/' . $filename);
    if (!File::exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->where('filename', '.*');

Route::get('weather',[HomeController::class,'weather']);

Route::any('/',[HomeController::class,'home']);
Route::any('review',[HomeController::class,'review']);
Route::any('privacy-policy',[HomeController::class,'privacy_policy']);


// Blog
Route::get('blogs',[HomeController::class,'blogs']);
// Blog deatils
Route::any('blog/{slug}',[HomeController::class,'blog_details']);


// Temple
Route::get('temple/{slug}',[HomeController::class,'temple']);

// place
Route::get('tourist-place/{slug}',[HomeController::class,'place_details']);
Route::get('top-10-places-in-prayagraj',[HomeController::class,'fetchplace']);


// hotel
Route::get('hotel/{slug}',[HomeController::class,'all_hotel']);
Route::get('top-10-hotels-and-residences-in-prayagraj',[HomeController::class,'fetchhotel']);

// restaurant
Route::get('restaurant/{slug}',[HomeController::class,'all_restaurant']);
Route::get('top-10-restaurants-in-prayagraj',[HomeController::class,'fetchrestaurant']);

// hospital
Route::get('hospital/{slug}',[HomeController::class,'all_hospital']);
Route::get('top-10-hospital-in-prayagraj',[HomeController::class,'fetchhospital']);

// school
Route::get('school/{slug}',[HomeController::class,'all_school']);
Route::get('top-10-schools-in-prayagraj',[HomeController::class,'fetchschool']);


// shopping
// Route::get('all-shopping/{slug}',[HomeController::class,'all_shopping']);
Route::get('shopping/{slug}',[HomeController::class,'shopping_details']);
Route::get('top-10-shopping-mall-in-prayagraj',[HomeController::class,'fetchshopping']);


// beauty
Route::get('beauty/{slug}',[HomeController::class,'beauty_details']);
Route::get('top-10-beauty-parlours-in-prayagraj',[HomeController::class,'fetchbeauty']);


// night
Route::any('night/{slug}',[HomeController::class,'all_night']);
Route::get('nights',[HomeController::class,'fetch_night']);


// khumbh mela
Route::any('khumbh-mela-2025',[HomeController::class,'khumbh_mela']);


// admin

//login
Route::any('login',[AuthController::class,'login_view'])->name("login");
Route::any('logout',[AuthController::class,'logout']);
Route::any('profile',[AuthController::class,'profile'])->middleware('auth');



Route::get('index',[DashboardController::class,'index'])->middleware('auth');
Route::get('hotel',[DashboardController::class,'hotel'])->middleware('auth');
Route::get('place',[DashboardController::class,'place'])->middleware('auth');
Route::get('restaurant',[DashboardController::class,'restaurant'])->middleware('auth');
Route::get('hospital',[DashboardController::class,'hospital'])->middleware('auth');
Route::get('school',[DashboardController::class,'school'])->middleware('auth');
Route::get('shopping',[DashboardController::class,'shopping'])->middleware('auth');
Route::get('admin/beauty',[DashboardController::class,'beauty'])->middleware('auth');
Route::get('view_gallery',[DashboardController::class,'view_gallery'])->middleware('auth');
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

// News Admin
Route::get('news/categoryview',[DashboardController::class,'new_categoryviews'])->name("login");
Route::get('news/view',[DashboardController::class,'new_views'])->name("login");
Route::any('add-categorynews/view',[DashboardController::class,'addNew_views'])->name("login");
Route::any('add-news',[DashboardController::class,'add_news'])->name("login");
Route::any('edit-categorynews/view/{id}',[DashboardController::class,'editNew_views'])->name("login");
Route::any('edit-news/{id}',[DashboardController::class,'edit_news'])->name("login");

// News Fronted
Route::get('news',[HomeController::class,'news']);
Route::get('all-news/{id}',[HomeController::class,'all_news']);
// Route::get('news-details/{slug}',[HomeController::class,'news_details']);
// Route::get('/{slug}',[HomeController::class,'news_details']);
Route::any('inbox',[HomeController::class,'inbox']);


// vanaras
Route::get('tourist-place-varanasi',[VaranasiController::class,'varanasi']);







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









