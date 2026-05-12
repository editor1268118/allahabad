<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\BusinessCategory;
use App\Models\BusinessListing;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;

class BusinessListingController extends Controller
{
    public function index()
    {
        $categories = BusinessCategory::orderBy('name', 'asc')->get();
        $locations = \App\Models\Location::orderBy('name', 'asc')->get();
        return view('add_listing', compact('categories', 'locations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'business_name' => 'required|max:255',
            'business_category_id' => 'required|exists:business_categories,id',
            'owner_name' => 'required|max:255',
            'phone' => 'required|max:20',
            'address' => 'required',
            'photo' => 'nullable|image|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('public/business_listings');
            $photoPath = pathinfo($path)['basename'];
        }

        // Duplicate Check
        $exists = BusinessListing::where('phone', $request->phone)
            ->orWhere('business_name', $request->business_name)
            ->exists();

        if ($exists) {
            return redirect()->back()->withInput()->with('error', 'Business already exists with this name or phone. Please claim it instead if it belongs to you.');
        }

        BusinessListing::create([
            'business_name' => $request->business_name,
            'slug' => Str::slug($request->business_name) . '-' . time(),
            'business_category_id' => $request->business_category_id,
            'location_id' => $request->location_id,
            'owner_name' => $request->owner_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'whatsapp' => $request->whatsapp,
            'address' => $request->address,
            'description' => $request->description,
            'price_range' => $request->price_range,
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Your business listing has been submitted successfully and is pending approval!');
    }

    public function all_services()
    {
        $categories = BusinessCategory::withCount(['listings' => function($q) {
            $q->where('status', 'approved');
        }])->orderBy('name', 'asc')->get();

        $totalListings = \App\Models\BusinessListing::where('status', 'approved')->count();
        $totalCategories = $categories->count();
        $totalAreas = \App\Models\Location::count();

        return view('all_services', compact('categories', 'totalListings', 'totalCategories', 'totalAreas'));
    }

    public function category_detail($slug)
    {
        $category = BusinessCategory::where('slug', $slug)->firstOrFail();
        $area = request('area');

        $query = BusinessListing::with(['category', 'location'])
                                ->where('business_category_id', $category->id)
                                ->where('status', 'approved');

        if ($area) {
            $query->whereHas('location', function($q) use ($area) {
                $q->where('name', $area);
            });
        }

        $listings = $query->orderByDesc('is_featured')
                          ->orderByDesc('created_at')
                          ->paginate(10);

        $seo_title = $category->seo_title ?: "Best {$category->name} in Prayagraj";
        $seo_description = $category->seo_description ?: "Find the top rated {$category->name} in Prayagraj. Get contact details, address, and reviews.";
        $seo_keywords = $category->seo_keywords ?: "{$category->name} in prayagraj, best {$category->name}";

        $locations = \App\Models\Location::orderBy('name', 'asc')->get();

        return view('category_detail', compact('category', 'listings', 'seo_title', 'seo_description', 'seo_keywords', 'locations'));
    }

    public function seo_category_location($category_slug, $location_slug)
    {
        $category = BusinessCategory::where('slug', $category_slug)->firstOrFail();
        $location = \App\Models\Location::where('slug', $location_slug)->firstOrFail();

        $listings = BusinessListing::with(['category', 'location'])
                                    ->where('business_category_id', $category->id)
                                    ->where('location_id', $location->id)
                                    ->where('status', 'approved')
                                    ->orderByDesc('is_featured')
                                    ->orderByDesc('created_at')
                                    ->paginate(12);

        $seo_title = "Best {$category->name} in {$location->name}, Prayagraj";
        $seo_description = "Looking for top rated {$category->name} in {$location->name}? Find address, phone number, and reviews of the best services in {$location->name}.";
        $seo_keywords = "{$category->name} in {$location->name}, best {$category->name} {$location->name} prayagraj";

        $locations = \App\Models\Location::orderBy('name', 'asc')->get();

        return view('category_detail', compact('category', 'location', 'listings', 'seo_title', 'seo_description', 'seo_keywords', 'locations'));
    }

    public function business_detail($slug)
    {
        $business = BusinessListing::with(['category', 'location'])->where('slug', $slug)->firstOrFail();
        
        // Related businesses (same category, different listing)
        $related = BusinessListing::where('business_category_id', $business->business_category_id)
            ->where('id', '!=', $business->id)
            ->where('status', 'approved')
            ->limit(4)
            ->get();

        // Featured Nearby Businesses
        $featuredNearby = BusinessListing::with(['category', 'location'])
            ->where('status', 'approved')
            ->where('is_featured', true)
            ->where('id', '!=', $business->id)
            ->where(function($q) use ($business) {
                $q->where('location_id', $business->location_id)
                  ->orWhere('business_category_id', $business->business_category_id);
            })
            ->inRandomOrder()
            ->limit(3)
            ->get();

        $locationName = $business->location->name ?? $business->address ?? 'Prayagraj';
        $seo_title = $business->seo_title ?: "{$business->business_name} - {$business->category->name} in {$locationName}";
        $seo_description = $business->seo_description ?: Str::limit(strip_tags($business->description), 160);
        $seo_keywords = $business->seo_keywords;

        return view('business_detail', compact('business', 'related', 'featuredNearby', 'seo_title', 'seo_description', 'seo_keywords'));
    }

    /**
     * Claim Business Logic
     */
    public function claim_business(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect('login')->with('error', 'Please login to claim this business.');
        }

        $business = BusinessListing::findOrFail($id);

        if ($business->is_claimed) {
            return back()->with('error', 'This business is already claimed.');
        }

        $business->update([
            'is_claimed' => true,
            'claimed_by_user_id' => auth()->id(),
            'status' => 'pending' // Re-verify on claim?
        ]);

        return back()->with('success', 'Business claim request submitted successfully! We will verify your request.');
    }
}
