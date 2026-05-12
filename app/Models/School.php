<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = ['name','photo','photo2','photo3','photo4','photo5','banner','when','area','board','type','principal','website','contact','about','features','open','close','fees','rating','slug','video'];

    protected $table = 'school';
}
