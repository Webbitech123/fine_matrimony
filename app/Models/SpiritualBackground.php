<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SpiritualBackground extends Model
{
    use SoftDeletes;
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
    
    public function member()
    {
        return $this->hasOne(Member::class, 'user_id', 'user_id'); 
    }
    
    public function religion()
    {
        return $this->belongsTo(Religion::class, 'religion_id', 'id');
    }
    
    public function caste()
    {
        return $this->belongsTo(Caste::class, 'caste_id', 'id');
    }
    
    public function subCaste()
    {
        return $this->belongsTo(SubCaste::class, 'sub_caste_id', 'id');
    }
    

}
