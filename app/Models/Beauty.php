<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Beauty extends Model
{
    protected  $fillable = ['name','open','close','years','contact','service','area','photo','photo2','photo3','photo4','photo5','banner','slug','rating','about','website'];

    protected $table = 'beauty';
}


