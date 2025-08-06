<?php

namespace App\Models;
use App\Models\User;
use App\Models\Star;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Raasistar extends Model
{
   
    protected $table = 'raasi_star';
    /*
     public function star()
    {
        return $this->belongsTo(Star::class, 'star_id');
    }*/
   
}
