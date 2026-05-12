<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $fillable = ['title','sub_title','description','written','tag','category','photo1','photo2','photo3','slug','created_at'];

    protected $table = "blog";


}

