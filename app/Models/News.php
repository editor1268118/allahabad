<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = ['cat_id','title','photo','description','view','comment','slug','video'];

    protected $table = "news";
}
