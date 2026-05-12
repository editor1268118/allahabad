<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name', 
        'customer_phone', 
        'message', 
        'business_category_id', 
        'location_id',
        'business_listing_id'
    ];

    public function businessListing()
    {
        return $this->belongsTo(BusinessListing::class, 'business_listing_id');
    }

    public function category()
    {
        return $this->belongsTo(BusinessCategory::class, 'business_category_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function assignments()
    {
        return $this->hasMany(LeadAssignment::class);
    }
}
