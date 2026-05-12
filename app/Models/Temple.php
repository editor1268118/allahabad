<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Temple extends Model
{

    
    protected $fillable = ['name','about','area','rating','photo','photo1','photo2','photo3','photo4','banner'];

    protected $table = 'temple';

    

}
