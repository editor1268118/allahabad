<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kumbh extends Model
{
    protected $fillable = ['name','video','description','photo1','photo2','photo3','photo4','photo5','banner','contact','website','map','rating','airport','railway','bus','area','open','close','email','slug','price','status'];

    protected $table = "kumbh";

}
