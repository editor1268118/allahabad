<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $fillable = ['name','area','about','photo','phto2','photo3','photo4','photo5','banner','type','rating','open','close','establish','video','slug','map'];

    protected $table = 'places';
}
