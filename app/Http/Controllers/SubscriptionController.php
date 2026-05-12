<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\BusinessListing;
use App\Models\Plan;
use App\Models\Subscription;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function index($business_id)
    {
        $business = BusinessListing::findOrFail($business_id);
        
        // Ensure user owns this business
        if ($business->claimed_by_user_id !== auth()->id()) {
            abort(403);
        }

        $plans = Plan::all();
        return view('user.plans.index', compact('business', 'plans'));
    }

    public function checkout(Request $request, $business_id)
    {
        $request->validate([
            'plan_id' => 'required|exists:plans,id'
        ]);

        $business = BusinessListing::findOrFail($business_id);
        $plan = Plan::findOrFail($request->plan_id);

        if ($business->claimed_by_user_id !== auth()->id()) {
            abort(403);
        }

        // --- Mock Checkout Flow ---
        // In a real scenario, you would redirect to Stripe/Razorpay checkout here
        // and handle the success in a webhook or success callback.
        // We will simulate a successful payment directly.

        $duration = $plan->duration_days;
        $endDate = Carbon::now()->addDays($duration);

        // Create subscription record
        Subscription::create([
            'business_id' => $business->id,
            'plan_id' => $plan->id,
            'start_date' => Carbon::now(),
            'end_date' => $endDate,
            'status' => 'active'
        ]);

        // Update BusinessListing
        $business->update([
            'is_featured' => true,
            'featured_until' => $endDate
        ]);

        return redirect()->route('user.dashboard.index')
                         ->with('success', 'Successfully upgraded to ' . $plan->name . '! Your listing is now featured.');
    }
}
