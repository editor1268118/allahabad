<?php

namespace App\Http\Controllers;
use App\Models\Blog;
use App\Models\BusinessListing;
use App\Models\BusinessCategory;
use App\Models\Category;
use App\Models\Review;
use App\Models\NewsCategory;
use App\Models\News;
use App\Models\Inbox;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Kumbh;
use App\Models\Page;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function home(Request $request){
        // Featured businesses for the hero carousel
        $featuredBusinesses = \App\Models\BusinessListing::with(['category', 'location'])
                                ->where('status', 'approved')
                                ->where('is_featured', true)
                                ->inRandomOrder()
                                ->limit(8)
                                ->get();

        // Latest approved listings for the "Recently Added" section
        $latestListings = \App\Models\BusinessListing::with(['category', 'location'])
                                ->where('status', 'approved')
                                ->orderByDesc('is_featured')
                                ->orderByDesc('created_at')
                                ->limit(8)
                                ->get();

        // Categories with listing counts
        $categories = BusinessCategory::withCount(['listings' => function($q) {
            $q->where('status', 'approved');
        }])->orderBy('name', 'asc')->get();

        // Tourist places for the locations grid
        $places = \App\Models\BusinessListing::with(['category', 'location'])
                    ->where('status', 'approved')
                    ->whereHas('category', fn($q) => $q->where('name', 'Tourist Places'))
                    ->orderByDesc('is_featured')
                    ->limit(4)
                    ->get();

        // Blog & reviews
        $blogs = Blog::latest()->limit(4)->get();
        $reviews = Review::latest()->limit(6)->get();
        $kumbhs = Kumbh::limit(4)->get();

        // Total stats for homepage
        $totalListings = \App\Models\BusinessListing::where('status', 'approved')->count();
        $totalCategories = BusinessCategory::count();
        $locations = \App\Models\Location::orderBy('name', 'asc')->get();

        if($request->method()=="POST"){
                Review::Create([
                    "name"=>$request->input("name"),
                    "rating"=>$request->input("rating"),
                    "review"=>$request->input("review")
                ]);

                return redirect("/");
        }else{
            return view('home', compact(
                'featuredBusinesses',
                'latestListings',
                'categories',
                'places',
                'blogs',
                'reviews',
                'kumbhs',
                'totalListings',
                'totalCategories',
                'locations'
            ));
        }
    }


    public function all_night(Request $request, $slug){
        $nightmarket = NightMarket::where("slug",$slug)->get()->first();
           $nightmarket->view_count++;
              $nightmarket->save();
        $nightreviews = NightReview::orderBy("id","desc")->limit(3)->get();
        if($request->method()=="POST"){
                    NightReview::Create([
                        "name"=>$request->input("name"),
                        "rating"=>$request->input("rating"),
                        "review"=>$request->input("review")
                    ]);
                    
                    return back();
        }else{
            $data = array("nightmarket"=>$nightmarket,"nightreviews"=>$nightreviews);
            return view("all_night",$data);
        }
    }
  

    public function place_details($slug) {
        $place = Place::where("slug", $slug)->get()->first();
        $place->view_count++;
        $place->save();
        // Corrected the array creation by using associative key-value pairs.
        $data = ["place" => $place];
        return view('place_details', $data);
    }
    
   
   
    public function all_hotel($slug){
        $hotel = Hotel::where("slug",$slug)->get()->first();
            $hotel->view_count++;
            $hotel->save();
        $data = ["hotel" => $hotel];
        return view('hotel_details',$data);
    }

     public function all_hospital($slug){
        $hospital = Hospital::where("slug",$slug)->get()->first();
          $hospital->view_count++;
          $hospital->save();
        $data = array(
            "hospital"=>$hospital
        );
        return view('hospital_details',$data);
    }

   
    public function all_restaurant($slug){
        $restaurant = Restaurant::where("slug",$slug)->get()->first(); 
         $restaurant->view_count++;
         $restaurant->save();
        $data = array(
            "restaurant"=>$restaurant
        );
        $data = ["restaurant" => $restaurant];
        return view('restaurant_details',$data);
    }

   
    public function all_school($slug){
        $school = School::where("slug",$slug)->get()->first();
        $school->view_count++;
        $school->save();
        $data = array(
            "school"=>$school
        );
        return view('school_details',$data);
    }

   


    public function fetchplace(){
        $places = place::all();
            $data = array(
                "places"=>$places
            );
        return view('fetchplace',$data);
    }


    public function fetchhotel(){
        $hotels = Hotel::all();
        $data = array(
            "hotels"=>$hotels
        );
        return view('fetchhotel',$data);
    }


    public function fetchrestaurant(){
        $restaurants = Restaurant::all();
        $data = array(
            "restaurants"=>$restaurants
        );
        return view('fetchrestaurant',$data);
    }

    public function fetchhospital(){
        $hospitals =  Hospital::all();
      
        $data = array(
            "hospitals"=>$hospitals
        );
        return view('fetchhospital',$data);
    }

    public function fetchschool(){
        $schools = School::all();
        $data = array(
            "schools"=>$schools
        );
        return view('fetchschool',$data);
    }


    public function shopping_details($slug){
        $shopping = Shopping::where("slug",$slug)->get()->first();
        $shopping->view_count++;
        $shopping->save();
        $data = array(
            "shopping"=>$shopping
        );
        return view('shopping_details',$data);
    }
   

    public function beauty_details($slug){
        $beauty = Beauty::where("slug",$slug)->get()->first();
        $data = array(
            "beauty"=>$beauty
        );
        return view('beauty_details',$data);
    }


    public function fetchshopping(){
        $shoppings = Shopping::all();
        $data = array(
            "shoppings"=>$shoppings
        );

        return view('fetchshopping',$data);
    }

    public function fetchbeauty(){
        $beautys = Beauty::all();
        $data = array(
            "beautys"=>$beautys
        );
        return view('fetchbeauty',$data);
    }


   
    public function blogs(){
        $blogs = Blog::orderBy("id","desc")->limit(1)->get();
        $recent_blogs = Blog::orderBy("id","desc")->paginate(6);
        $newposts = Blog::orderBy("id","desc")->limit(4)->get();
        $data = array("blogs"=>$blogs,"recent_blogs"=>$recent_blogs,"newposts"=>$newposts);
        return view('blogs',$data);
      }

    public function blogs_category($category){
        $blogs = Blog::where('category', $category)->orderBy("id","desc")->limit(1)->get();
        $recent_blogs = Blog::where('category', $category)->orderBy("id","desc")->paginate(6);
        $newposts = Blog::orderBy("id","desc")->limit(4)->get();
        $data = array("blogs"=>$blogs,"recent_blogs"=>$recent_blogs,"newposts"=>$newposts, "selected_category" => $category);
        return view('blogs',$data);
    }

    public function blog_details(Request $request,$slug){
          $blog = Blog::where("slug",$slug)->first();
          $blog->view++;
          $blog->save();
          $recents = Blog::orderBy("id",'desc')->limit(5)->get();
          $newposts = Blog::orderBy("id",'desc')->limit(2)->get();
          $data = array("blog"=>$blog,"recents"=>$recents,"newposts"=>$newposts);
          return view('blog_details',$data);
          }
  

   
   
    public function gallery(){
       $galleries = Gallery::all();
        $catnames = Category::all();
        $data = array("galleries"=>$galleries,"catnames"=>$catnames);
        return view('gallery',$data);
    }


    public function galleries($id){
        
        $gallery = Gallery::where("category_id",$id)->get()->first();
    
        $data = ["gallery"=>$gallery];
        return view("galleries",$data);
    }

    
    public function gallery_details(Request $request, $id){
        $gallery = Gallery::where("id",$id)->get()->first();
        $galleryreviews = GalleryReview::orderBy("id","desc")->limit(2)->get();
        if($request->method()=="POST"){
            GalleryReview::Create([
                "name"=>$request->input("name"),
                "rating"=>$request->input("rating"),
                "review"=>$request->input("review")
            ]);

            return redirect("gallery-details");
        }else{
            $data = array(
                "gallery"=>$gallery,
                "galleryreviews"=>$galleryreviews 
            );
           
             return view('gallery_details',$data);
        }
    }


    public function review(){
        $reviews = Review::all();
        $data = array(
            "reviews"=>$reviews
        );
        return view("review",$data);
    }


    public function fetch_night(){
        $nightmarkets = NightMarket::all();
        $data = array("nightmarkets"=>$nightmarkets);
        return view("fetch_night",$data);
    }

    // public function news(){
    //     $frontnews = News::where("cat_id",1)->orderBy("id","desc")->limit(1)->get();
    //     $frontsports = News::where("cat_id",5)->orderBy("id","desc")->limit(1)->get();
    //     $sportslatests = News::where("cat_id",5)->orderBy("id","desc")->limit(5)->get();
    //     $frontbusines = News::where("cat_id",4)->orderBy("id","desc")->limit(1)->get();
    //     $businesslatests = News::where("cat_id",4)->orderBy("id","desc")->limit(5)->get();
    //     $frontpolitics = News::where("cat_id",1)->orderBy("id","desc")->limit(1)->get();
    //     $politicslatests = News::where("cat_id",1)->orderBy("id","desc")->limit(5)->get();
    //     $frontTechnologies = News::where("cat_id",7)->orderBy("id","desc")->limit(1)->get();
    //     $technologyLatests = News::where("cat_id",7)->orderBy("id","desc")->limit(5)->get();
    //     $frontFashions = News::where("cat_id",3)->orderBy("id","desc")->limit(1)->get();
    //     $fashionlatests = News::where("cat_id",3)->orderBy("id","desc")->limit(5)->get();
    //     $trendingfashions = News::where("cat_id",3)->orderBy("id","desc")->limit(2)->get();
    //     $topStories = News::orderBy("id","desc")->limit(1)->get();
    //     $latestNews = News::orderBy("id","desc")->limit(10)->get();
    //     $mostViews= News::orderBy('view', 'desc')->limit(10)->get();
    //     $trendingNews = News::orderBy("id",'desc')->limit(1)->get();
    //     $trendingLatests = News::orderBy("id","desc")->limit(6)->get();
    //     $featuredCategories = NewsCategory::limit(4)->get();
    //     $places = Place::orderBy("id","desc")->get();
    //     $schools = School::all();
    //     $NewsCategories = NewsCategory::all();
   
        
      
    //     // No work this code
    //     $categories = NewsCategory::all();
    //     foreach($categories as $category){
    //         $news = News::where("cat_id",$category->id)->get();
    //         if($news){
    //                 $category->news = $news;
    //         }else{
    //             $category->news = [];
    //         }
    //     }
    //      // No work
     

       
    //     $data = array("frontnews"=>$frontnews,"frontsports"=>$frontsports,"sportslatests"=>$sportslatests,"frontbusines"=>$frontbusines,"businesslatests"=>$businesslatests,"frontpolitics"=>$frontpolitics,
    //                   "politicslatests"=>$politicslatests,"frontTechnologies"=>$frontTechnologies,"technologyLatests"=>$technologyLatests,
    //                 "frontFashions"=>$frontFashions,"fashionlatests"=>$fashionlatests,"trendingfashions"=>$trendingfashions,"categories"=>$categories,"topStories"=>$topStories,"latestNews"=>$latestNews,"mostViews"=>$mostViews
    //             ,"trendingNews"=>$trendingNews,"trendingLatests"=>$trendingLatests,"featuredCategories"=>$featuredCategories,
    //         "places"=>$places,"schools"=>$schools,"NewsCategories"=>$NewsCategories);
    //     return view("news",$data);
    // }

    // public function news_details($slug){
        
    //     $categories = NewsCategory::all();
    //     $inboxes = Inbox::orderBy("id","desc")->limit(2)->get();
    //     $frontnew = News::where("slug",$slug)->get()->first();
    //     $frontnew->view++;
    //     $frontnew->save();
    //     $data = array("frontnew"=>$frontnew,"categories"=>$categories,"inboxes"=>$inboxes);
    //     return view("news_details",$data);
    // }

    // public function all_news($id){
    //     $allNews = News::where("cat_id",$id)->get();
    
        
      
    //     $data = array("allNews"=>$allNews);
    //     return view('all_news',$data);
    // }

    
    public function inbox(Request $request){
        $inboxes = Inbox::orderBy("id","desc")->limit(2)->get();
        
        if($request->method()=="POST"){
            Inbox::Create([
                "name"=>$request->input("name"),
                "email"=>$request->input("email"),
                "description"=>$request->input("description")
            ]);
            return redirect('news');
        }else{

            $data = array("inboxes"=>$inboxes);
            return view("inbox",$data);
        }
    }

 

  public function temple($slug){
            $temple = Temple::where("slug",$slug)->get()->first();
            $data = array("temple"=>$temple);
            return view("temple_details",$data);
    }
    
  
    public function privacy_policy(){
        $page = \App\Models\Page::where('slug', 'privacy-policy')->first();
        return view("privacy_policy", compact('page'));
    }

    public function terms_conditions(){
        $page = \App\Models\Page::where('slug', 'terms-conditions')->first();
        return view("terms_and_conditions", compact('page'));
    }
    
    public function khumbh_mela(){
        return view("khumbh_mela");
    }
    
    
    public function weather(){
        return view('weather');
    }


 public function kumbh_detail(Request $request, $slug){
        $kumbh = kumbh::where("slug",$slug)->first();
        $kumbh->eye++;
        $kumbh->save();
       $data = ["kumbh"=>$kumbh];
        return view("kumbh_detail",$data);
    }
    
    
       public function kumbh_detail_fetch(){
        $page = Page::where('slug', 'kumbh-mela')->first();
        $kumbhs = Kumbh::query()
            ->when(Schema::hasColumn('kumbh', 'status'), fn ($query) => $query->where('status', 'published'))
            ->orderBy('id', 'desc')
            ->paginate(9);

        $data = [
            "page" => $page,
            "kumbhs" => $kumbhs,
            "seo_title" => "Kumbh Mela Guide: Prayagraj, Haridwar, Nashik, Ujjain Events & Travel",
            "seo_description" => "Explore Kumbh Mela, its four sacred host cities, Prayagraj Sangam significance, travel guidance, and dynamically updated Kumbh event listings.",
            "seo_keywords" => "Kumbh Mela, Prayagraj Kumbh, Haridwar Kumbh, Nashik Kumbh, Ujjain Kumbh, Sangam Prayagraj, Kumbh events",
        ];

        return view("kumbh_mela",$data);
    }


   
   
   

}
                
