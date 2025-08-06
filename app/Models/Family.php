<?php

namespace App\Models;
use App\Models\User;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Family extends Model
{
    use SoftDeletes;
    
    
    public function familyStatus()
    {
        return $this->belongsTo(FamilyStatus::class, 'family_status', 'id');
    }
    
    public function familyValue()
    {
        return $this->belongsTo(FamilyValue::class, 'family_value', 'id');
    }

    public function familyType(){
        return $this->belongsTo(FamilyType::class, 'family_type', 'id');
    }
    

}