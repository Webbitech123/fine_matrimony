<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;
    
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function profile_for()
    {
        return $this->belongsTo(ProfileFor::class, 'on_behalves_id');
    }

    public function marital_status(){
        return $this->belongsTo(MaritalStatus::class)->withTrashed();
    }
    

}
