<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hospital extends Model
{
    protected $fillable = ['name','photo','photo2','photo3','photo4','photo5','banner','about','contact','area','website','facilites','rating','open','close','slug','dname'];

    protected $table = 'hospital';
}
