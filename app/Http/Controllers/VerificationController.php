<?php

namespace App\Http\Controllers;

use App\Models\BusinessListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VerificationController extends Controller
{
    /**
     * Show verification upload form for listing owner
     */
    public function showUploadForm($id)
    {
        $listing = BusinessListing::findOrFail($id);
        
        // Security: Only owner can access
        if ($listing->claimed_by_user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('user.dashboard.verify', compact('listing'));
    }

    /**
     * Handle verification document submission
     */
    public function submitVerification(Request $request, $id)
    {
        $listing = BusinessListing::findOrFail($id);

        if ($listing->claimed_by_user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
        ]);

        if ($request->hasFile('document')) {
            // Delete old document if exists
            if ($listing->verification_document) {
                Storage::disk('public')->delete($listing->verification_document);
            }

            $path = $request->file('document')->store('verification_docs', 'public');
            
            $listing->update([
                'verification_document' => $path,
                'verification_status' => 'pending',
                'status' => 'pending', // Revert to pending while we review the proof
                'verification_notes' => null // Clear any previous rejection notes
            ]);

            return redirect()->route('user.dashboard.index')->with('success', 'Verification document submitted. Listing is now pending review.');
        }

        return back()->with('error', 'Please select a valid document.');
    }

    /**
     * ADMIN: List all verifications
     */
    public function adminIndex()
    {
        $verifications = BusinessListing::whereIn('verification_status', ['pending', 'verified', 'rejected'])
            ->with(['claimedByUser'])
            ->latest('updated_at')
            ->paginate(20);

        return view('admin.verifications.index', compact('verifications'));
    }

    /**
     * ADMIN: Approve or Reject verification
     */
    public function adminAction(Request $request, $id)
    {
        $listing = BusinessListing::findOrFail($id);
        
        $request->validate([
            'action' => 'required|in:approve,reject',
            'notes' => 'nullable|string|max:500'
        ]);

        if ($request->action === 'approve') {
            $listing->update([
                'verification_status' => 'verified',
                'status' => 'approved', // Listing goes live
                'verified_at' => now(),
                'is_verified' => true,
                'verification_notes' => $request->notes
            ]);
            $msg = 'Business verification approved successfully.';
        } else {
            $listing->update([
                'verification_status' => 'rejected',
                'status' => 'pending', // Revert to pending if documents are rejected
                'is_verified' => false,
                'verification_notes' => $request->notes
            ]);
            $msg = 'Business verification rejected. Listing status set to pending.';
        }

        return back()->with('success', $msg);
    }
}
