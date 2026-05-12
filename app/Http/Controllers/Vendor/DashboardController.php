<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BusinessListing;
use App\Models\LeadAssignment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $business = BusinessListing::where('user_id', Auth::id())->first();
        $leads = [];
        if ($business) {
            $leads = LeadAssignment::with('lead')
                ->where('business_listing_id', $business->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('vendor.dashboard', compact('business', 'leads'));
    }

    public function my_listing()
    {
        $business = BusinessListing::where('user_id', Auth::id())->first();
        return view('vendor.listing', compact('business'));
    }
}
