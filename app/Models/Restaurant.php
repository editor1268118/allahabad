<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['name','photo','photo2','photo3','photo4','photo5','banner','area','about','contact','website','open','close','rating','price','meal','slug','video','map'];
}


