<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeadAssignment extends Model
{
    use HasFactory;

    protected $fillable = ['lead_id', 'business_listing_id', 'status'];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function business()
    {
        return $this->belongsTo(BusinessListing::class, 'business_listing_id');
    }
}
