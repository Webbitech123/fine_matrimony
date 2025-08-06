<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Lagnam extends Model
{
    protected $table = 'lagnam';
    
     public static function getLagnamValues($lagnam)
    {
        $lagnamStatus = Lagnam::where('lagnam_id', '=', $lagnam)->get();
        
        if ($lagnamStatus) {
            foreach ($lagnamStatus as $lagnamInfo) {
                return [
                    'id'=> $lagnamInfo->lagnam_id,
                    'name' => $lagnamInfo ? $lagnamInfo->lagnam : null,
                     
                ];
            }
        }else{
            return [
                    'id'=> 0,
                    'name' =>"",
                     
                ];
        }
      
    }

   
}
