<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\BusinessCategory;
use App\Models\BusinessListing;
use App\Models\Category;
use App\Models\NightMarket;
use App\Models\NewsCategory;
use App\Models\News;
use App\Models\Gallery;
use Illuminate\Support\Str;
use App\Models\Kumbh;
use App\Models\Contact;
use App\Models\Location;
use App\Mail\ContactNotification;
use Illuminate\Support\Facades\Mail;

class DashboardController extends Controller
{
    public function index()
    {
        $kpis = [
            'total_businesses' => BusinessListing::count(),
            'claimed_businesses' => BusinessListing::where('is_claimed', true)->count(),
            'pending_verifications' => BusinessListing::where('verification_status', 'pending')->count(),
            'total_leads' => \App\Models\Lead::count(),
        ];

        $recent_claims = BusinessListing::where('is_claimed', true)
            ->whereNotNull('claimed_by_user_id')
            ->with('claimedByUser')
            ->latest('updated_at')
            ->take(5)
            ->get();

        $recent_leads = \App\Models\Lead::with(['businessListing', 'category'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.index', compact('kpis', 'recent_claims', 'recent_leads'));
    }

    public function upload_editor_media(Request $request)
    {
        $request->validate([
            'upload' => 'required|file|mimes:jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx,ppt,pptx,mp4,webm,mp3,wav|max:20480',
        ]);

        $file = $request->file('upload');
        $extension = $file->getClientOriginalExtension();
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $filename = ($filename ?: 'media') . '-' . now()->format('YmdHis') . '-' . Str::random(6) . '.' . $extension;
        $isImage = Str::startsWith($file->getMimeType(), 'image/');
        $folder = $isImage ? 'gallery' : 'editor-media';
        $path = $file->storeAs($folder, $filename, 'public');
        $url = asset('storage/' . $path);

        if ($isImage) {
            Gallery::create([
                'name' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME),
                'about' => 'Uploaded from rich text editor',
                'user' => optional(auth()->user())->email ?? 'Admin',
                'photo' => $filename,
            ]);
        }

        return response()->json([
            'url' => $url,
            'uploaded' => true,
            'fileName' => $filename,
        ]);
    }

    /* List Views */
    public function hotel(){
        $hotels = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Hotels'))->get();
        return view('admin/hotel_view', ["hotels" => $hotels]);
    }

    public function place(){
        $places = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Tourist Places'))->get();
        return view('admin/place_view', ["places" => $places]);
    }

    public function restaurant(){
        $restaurants = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Restaurants'))->get();
        return view('admin/restaurant_view', ["restaurants" => $restaurants]);
    }

    public function hospital(){
        $hospitals = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Hospitals'))->get();
        return view('admin/hospital_view', ["hospitals" => $hospitals]);
    }

    public function school(){
        $schools = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Schools'))->get();
        return view('admin/school_view', ["schools" => $schools]);
    }

    public function shopping(){
        $shoppings = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Gift Shops'))->get();
        return view('admin/shopping_view', ["shoppings" => $shoppings]);
    }

    public function beauty(){
        $beautys = BusinessListing::whereHas('category', fn($q) => $q->where('name', 'Beauty Parlours'))->get();
        return view('admin/beauty_view', ["beautys" => $beautys]);      
    }

    /* Add Methods */
    public function add_hotel(Request $request){
        return $this->handleBusinessAdd($request, 'Hotels', 'hotel');
    }

    public function add_place(Request $request){
        return $this->handleBusinessAdd($request, 'Tourist Places', 'place');
    }

    public function add_restaurant(Request $request){
        return $this->handleBusinessAdd($request, 'Restaurants', 'restaurant');
    }

    public function add_hospital(Request $request){
        return $this->handleBusinessAdd($request, 'Hospitals', 'hospital');
    }

    public function add_school(Request $request){
        return $this->handleBusinessAdd($request, 'Schools', 'school');
    }

    public function add_shopping(Request $request){
        return $this->handleBusinessAdd($request, 'Gift Shops', 'shopping');
    }

    public function add_beauty(Request $request){
        return $this->handleBusinessAdd($request, 'Beauty Parlours', 'beauty');
    }

    public function add_gallery(Request $request){
        return $this->handleBusinessAdd($request, 'Galleries', 'gallery');
    }

    public function add_nightmarket(Request $request){
        return $this->handleBusinessAdd($request, 'Night Markets', 'nightmarket');
    }

    public function add_temple(Request $request){
        return $this->handleBusinessAdd($request, 'Temples', 'temple');
    }

    private function handleBusinessAdd(Request $request, $categoryName, $folder)
    {
        if ($request->method() == "POST") {
            $filename = "";
            if ($request->hasFile('photo')) {
                $path = $request->file('photo')->store('public/' . $folder);
                $filename = pathinfo($path)['basename'];
            }

            $cat = BusinessCategory::where('name', $categoryName)->first();
            $locationId = null;
            if ($request->input('area')) {
                $locationId = Location::where('name', 'like', '%' . trim($request->input('area')) . '%')->value('id');
            }

            $exists = BusinessListing::where('business_name', $request->input('name'))->where('phone', $request->input('contact'))->exists();
            if ($exists) {
                return redirect()->back()->withInput()->with('error', 'Business already exists!');
            }

            BusinessListing::create([
                'business_name' => $request->input('name'),
                'photo' => $filename,
                'business_category_id' => $cat->id ?? null,
                'location_id' => $locationId,
                'address' => $request->input('area'),
                'description' => $request->input('about'),
                'rating_avg' => $request->input('rating') ?: 0,
                'price_range' => $request->input('price'),
                'phone' => $request->input('contact') ?: 'N/A',
                'open_time' => $request->input('open'),
                'close_time' => $request->input('close'),
                'email' => $request->input('email'),
                'slug' => $request->input('slug') ?: Str::slug($request->input('name')),
                'status' => 'approved',
                'listing_source' => 'admin',
                'extra_data' => $request->all()
            ]);

            return redirect('admin/business-listings')->with('success', $categoryName . ' added successfully!');
        }
        return view('admin/add_' . $folder);
    }

    /* Delete & Utility */
    public function delete_business($id){
        BusinessListing::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Deleted successfully');
    }

    public function delete_place(Request $request){ return $this->delete_business($request->id); }
    public function delete_hotel(Request $request){ return $this->delete_business($request->id); }
    public function resturant_delete(Request $request){ return $this->delete_business($request->id); }
    public function hospital_delete(Request $request){ return $this->delete_business($request->id); }
    public function school_delete(Request $request){ return $this->delete_business($request->id); }
    public function shopping_delete(Request $request){ return $this->delete_business($request->id); }
    public function beauty_delete(Request $request){ return $this->delete_business($request->id); }

    /* Admin Business Management */
    public function business_listings(Request $request)
    {
        $query = BusinessListing::with(['category', 'location']);

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('business_name', 'like', '%' . $request->search . '%')
                  ->orWhere('phone', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->where('business_category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location_id', $request->location);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $listings = $query->latest()->get();
        return view('admin/business_listings', ['listings' => $listings]);
    }

    public function approve_business($id){
        BusinessListing::findOrFail($id)->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Approved successfully!');
    }

    public function toggle_featured($id){
        $listing = BusinessListing::findOrFail($id);
        $listing->update(['is_featured' => !$listing->is_featured]);
        return redirect()->back()->with('success', 'Featured status updated!');
    }

    /* Messages */
    public function contact_messages(){
        $messages = Contact::orderBy('id', 'desc')->get();
        return view('admin/contact_messages', ['messages' => $messages]);
    }

    public function view_message($id){
        $message = Contact::findOrFail($id);
        if($message->status == 'unread'){ $message->update(['status' => 'read']); }
        return view('admin/view_message', ['message' => $message]);
    }

    public function reply_message(Request $request, $id){
        $message = Contact::findOrFail($id);
        $replyContent = $request->input('reply');
        $message->update(['reply' => $replyContent, 'status' => 'replied', 'replied_at' => now()]);
        try {
            Mail::raw($replyContent, function ($mail) use ($message) {
                $mail->to($message->email)->subject('Reply to your query: ' . $message->name);
            });
        } catch (\Exception $e) {}
        return redirect('admin/contact-messages')->with('success', 'Reply sent successfully!');
    }

    /* Blog Management */
    public function blog(){
        return view('admin/blog_view', ["blogs" => Blog::all()]);
    }

    public function blog_add(Request $request){
        if($request->method()=="POST"){
            $photos = [];
            for($i=1; $i<=3; $i++) {
                $photos[$i] = $request->hasFile('photo'.$i) ? pathinfo($request->file('photo'.$i)->store('public/blog'))['basename'] : "";
            }
            Blog::create([
                'title'=>$request->input('title'),
                'sub_title'=>$request->input('sub_title'),
                'category'=>$request->input('category'),
                'description'=>$request->input('description'),
                'sub_tag'=>$request->input('tag'),
                'written'=>$request->input('written'),
                'slug'=>$request->input('slug') ?: Str::slug($request->input('title')),
                'photo1'=>$photos[1], 'photo2'=>$photos[2], 'photo3'=>$photos[3],
            ]);
            return redirect('admin/blog');
        }
        return view('admin/add_blog');
    }

    public function blog_edit(Request $request, $id){
        $blog = Blog::findOrFail($id);
        if($request->method()=="POST"){
            if($request->hasFile("photo1")){ $blog->photo1 = pathinfo($request->file("photo1")->store("public/blog"))['basename']; }
            $blog->update($request->only(['title', 'sub_title', 'category', 'description', 'tag', 'written', 'slug']));
            return redirect('admin/blog');
        }
        return view('admin/edit_blog', ["blog" => $blog]);
    }

    public function blog_delete(Request $request){
        Blog::findOrFail($request->id)->delete();
        return redirect()->back()->with("success", "Deleted");
    }

    /* Locations & Leads */
    public function locations(){
        return view('admin.locations', ["locations" => Location::orderBy('name', 'asc')->get()]);
    }

    public function leads(){
        return view('admin.leads', ["leads" => \App\Models\Lead::with(['category', 'location'])->orderBy('id', 'desc')->get()]);
    }

    /* News Management */
    public function new_categoryviews(){
        return view('admin/new_categoryview', ["categories" => NewsCategory::all()]);
    }

    public function new_views(){
        return view('admin/new_views', ["news" => News::all()]);
    }

    public function add_news(Request $request){
        if($request->method()=="POST"){
            $filename = $request->hasFile("photo") ? pathinfo($request->file("photo")->store("public/news"))['basename'] : "";
            News::create([
                "cat_id"=>$request->input("id"),
                "photo"=>$filename,
                "title"=>$request->input("title"),
                "description"=>$request->input("description"),
                "comment"=>$request->input("comment"),
                "slug"=>$request->input('slug') ?: Str::slug($request->input('title'))
            ]);
            return redirect("news/view");
        }
        return view('admin/add_news', ["categories" => NewsCategory::all()]);
    }

    /* Kumbh Management */
    public function view_gallery()
    {
        return view('admin/view_gallery', ["galleries" => Gallery::orderBy('id', 'desc')->get()]);
    }

    public function media_library()
    {
        return $this->view_gallery();
    }

    public function events()
    {
        return view('admin/events', [
            "kumbhCount" => Kumbh::count(),
            "latestKumbhs" => Kumbh::orderBy('id', 'desc')->take(5)->get(),
        ]);
    }

    public function admin_kumbh(){
        return view('admin/admin_kumbh', ["kumbhs" => Kumbh::orderBy('id', 'desc')->get()]);
    }

    public function add_kumbh(Request $request)
    {
        if ($request->method() === 'POST') {
            $data = $request->except('_token');

            foreach (['photo1', 'photo2', 'photo3', 'photo4', 'photo5', 'banner'] as $field) {
                if ($request->hasFile($field)) {
                    $data[$field] = pathinfo($request->file($field)->store('public/kumbh'))['basename'];
                }
            }

            $data['slug'] = $request->input('slug') ?: Str::slug($request->input('name'));

            Kumbh::create($data);

            return redirect('admin/events/kumbh')->with('success', 'Kumbh event created successfully.');
        }

        return view('admin/add_kumbh');
    }

    public function edit_kumbh(Request $request, $id)
    {
        $kumbh = Kumbh::findOrFail($id);

        if ($request->method() === 'POST') {
            $data = $request->except('_token');

            foreach (['photo1', 'photo2', 'photo3', 'photo4', 'photo5', 'banner'] as $field) {
                if ($request->hasFile($field)) {
                    $data[$field] = pathinfo($request->file($field)->store('public/kumbh'))['basename'];
                }
            }

            $data['slug'] = $request->input('slug') ?: Str::slug($request->input('name'));

            $kumbh->update($data);

            return redirect('admin/events/kumbh')->with('success', 'Kumbh event updated successfully.');
        }

        return view('admin/edit_kumbh', compact('kumbh'));
    }

    public function delete_kumbh(Request $request)
    {
        Kumbh::findOrFail($request->id)->delete();

        return redirect()->back()->with('success', 'Kumbh event deleted successfully.');
    }
}
