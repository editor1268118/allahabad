<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shopping extends Model
{
    protected $fillable = ['name','photo','photo2','photo3','photo4','photo5','banner','rating','area','slug','open','close','website','about'];

    protected $table = 'shopping';
}

