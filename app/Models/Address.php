<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Address extends Model
{
    use SoftDeletes;
    
    
    public function country()
    {
        return $this->belongsTo(Country::class)->withTrashed();
    }
    
    public function state()
    {
        return $this->belongsTo(State::class)->withTrashed();
    }

    public function city(){
        return $this->belongsTo(City::class)->withTrashed();
    }

    public function location(){
        return $this->belongsTo(Location::class)->withTrashed();
    }
    

}
