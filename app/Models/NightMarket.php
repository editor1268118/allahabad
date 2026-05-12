<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NightMarket extends Model
{
    protected $fillable = ['banner','photo1','photo2','photo3','photo4','photo5','name','area','about','open','close','slug','video'];

    protected $table = "nighmarket";
}
