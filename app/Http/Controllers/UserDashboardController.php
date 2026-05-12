<?php

namespace App\Http\Controllers;

use App\Models\BusinessListing;
use App\Models\Lead;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UserDashboardController extends Controller
{
    public function index()
    {
        $businesses = BusinessListing::where('claimed_by_user_id', auth()->id())
            ->with(['category', 'location'])
            ->get();
            
        return view('user.dashboard.index', compact('businesses'));
    }

    public function edit($id)
    {
        $listing = BusinessListing::findOrFail($id);
        $locations = Location::all();
        
        return view('user.dashboard.edit_listing', compact('listing', 'locations'));
    }

    public function update(Request $request, $id)
    {
        $listing = BusinessListing::findOrFail($id);
        
        $request->validate([
            'business_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048'
        ]);

        $data = $request->only(['business_name', 'phone', 'address', 'description']);
        
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('public/business_listings');
            $data['photo'] = pathinfo($path)['basename'];
        }

        $data['status'] = 'pending'; // Require re-approval after any update
        $listing->update($data);

        return redirect()->route('user.dashboard.index')->with('success', 'Business updated successfully!');
    }

    public function leads()
    {
        $listingIds = BusinessListing::where('claimed_by_user_id', auth()->id())->pluck('id');
        $leads = Lead::whereIn('business_listing_id', $listingIds)
            ->with(['category', 'location', 'businessListing'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('user.dashboard.leads', compact('leads'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('user.dashboard.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed'
        ]);

        $data = $request->only(['name', 'email', 'phone']);
        
        if ($request->filled('password')) {
            $data['password'] = \Hash::make($request->password);
        }

        $user->update($data);

        return back()->with('success', 'Profile updated successfully!');
    }
}
