<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsReview extends Model
{
    protected $fillable = ["name","review","rating"];

    protected $table = "newsreviews";
}
