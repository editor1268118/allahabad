<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'seo_title', 'seo_description', 'seo_keywords'];

    public function listings()
    {
        return $this->hasMany(BusinessListing::class);
    }
}
