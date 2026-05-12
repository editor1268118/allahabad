<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = ['name','photo','photo2','photo3','photo4','photo5','banner','area','about','rating','price','contact','website','timing','open','close','email','slug'];
}


