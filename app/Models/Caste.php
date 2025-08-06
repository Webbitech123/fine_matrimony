<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Caste extends Model
{
    use SoftDeletes;
    
    public function religion()
    {
        return $this->belongsTo(Religion::class);
    }
    
    
    
    public function subCastes()
    {
        return $this->hasMany(SubCaste::class);
    }
    
    

}
