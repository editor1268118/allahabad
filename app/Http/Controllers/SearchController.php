<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BusinessListing;
use App\Models\BusinessCategory;
use App\Models\Location;

class SearchController extends Controller
{
    /**
     * Unified search for business listings
     */
    public function search(Request $request)
    {
        $search = $request->input('search');
        $categorySlug = $request->input('category'); // Using slug or name
        $locationId = $request->input('location');

        $query = BusinessListing::with(['category', 'location'])->where('status', 'approved');

        // Search by keyword
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('business_name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('address', 'like', '%' . $search . '%');
            });
        }

        // Filter by category
        if ($categorySlug && $categorySlug !== 'all') {
            $query->whereHas('category', function($q) use ($categorySlug) {
                $q->where('slug', $categorySlug)->orWhere('name', 'like', '%' . $categorySlug . '%');
            });
        }

        // Filter by location
        if ($locationId && $locationId !== 'all') {
            $query->where('location_id', $locationId);
        }

        $results = $query->orderByDesc('is_featured')->orderByDesc('created_at')->paginate(12);
        
        $categories = BusinessCategory::all();
        $locations = Location::all();

        // Return a unified view
        return view('search_results', compact('results', 'search', 'categories', 'locations'));
    }
}
