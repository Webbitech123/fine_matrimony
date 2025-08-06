<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class State extends Model
{
    use SoftDeletes;
    
    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    
    
    
    //delete
    
    public function cities()
    {
        return $this->hasMany(City::class);
    }

}
