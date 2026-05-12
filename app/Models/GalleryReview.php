<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GalleryReview extends Model
{
    protected $fillable = ["name","rating","review"];

    protected  $table = "galleryreviews";
}
