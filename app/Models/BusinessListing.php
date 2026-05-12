<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'business_name', 'slug', 'business_category_id', 'location_id', 'owner_name', 
        'email', 'phone', 'whatsapp', 'address', 'description', 'photo', 'status', 
        'is_featured', 'rating_avg', 'price_range', 'open_time', 'close_time',
        'seo_title', 'seo_description', 'seo_keywords', 'canonical_url', 'extra_data',
        'listing_source', 'is_claimed', 'claimed_by_user_id', 'is_verified',
        'verification_status', 'verification_document', 'verified_at', 'verification_notes', 'featured_until'
    ];

    protected $casts = [
        'extra_data' => 'array',
        'is_featured' => 'boolean',
        'is_claimed' => 'boolean',
        'is_verified' => 'boolean',
        'rating_avg' => 'float',
        'verified_at' => 'datetime',
        'featured_until' => 'datetime'
    ];

    public function isVerified()
    {
        return $this->verification_status === 'verified';
    }

    public function isPending()
    {
        return $this->verification_status === 'pending';
    }

    public function isRejected()
    {
        return $this->verification_status === 'rejected';
    }

    public function category()
    {
        return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function claimedByUser()
    {
        return $this->belongsTo(User::class, 'claimed_by_user_id');
    }

    public function assignments()
    {
        return $this->hasMany(LeadAssignment::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'business_listing_id');
    }
}
