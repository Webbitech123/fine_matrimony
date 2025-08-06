<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Location extends Model
{
    use SoftDeletes;
    
    
    public function state()
    {
        return $this->belongsTo(State::class);
    }



    public function city()
    {
        return $this->belongsTo(City::class);
    }



}
