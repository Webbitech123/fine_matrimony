<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Religion extends Model
{
    use SoftDeletes;
    
    public function castes()
    {
        return $this->hasMany(Caste::class); 
    }

    

}
