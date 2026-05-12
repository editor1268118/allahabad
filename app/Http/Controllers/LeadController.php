<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\BusinessListing;
use App\Models\LeadAssignment;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'business_category_id' => 'required|exists:business_categories,id',
        ]);

        $lead = Lead::create([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'message' => $request->message,
            'business_category_id' => $request->business_category_id,
            'location_id' => $request->location_id,
            'business_listing_id' => $request->business_listing_id,
        ]);

        // Distribution Logic: Assign to matching approved vendors (if not a direct inquiry)
        if (!$request->business_listing_id) {
            $query = BusinessListing::where('business_category_id', $request->business_category_id)
                ->where('status', 'approved');

            if ($request->location_id) {
                $query->where('location_id', $request->location_id);
            }

            $vendors = $query->limit(10)->get();

            foreach ($vendors as $vendor) {
                LeadAssignment::create([
                    'lead_id' => $lead->id,
                    'business_listing_id' => $vendor->id,
                    'status' => 'assigned'
                ]);
            }
        } else {
            // Direct inquiry: assign specifically to this business
            LeadAssignment::create([
                'lead_id' => $lead->id,
                'business_listing_id' => $request->business_listing_id,
                'status' => 'assigned'
            ]);
        }

        return response()->json(['message' => 'Your inquiry has been sent successfully!']);
    }
}
