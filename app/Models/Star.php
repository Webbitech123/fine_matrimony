<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Star extends Model
{
   
    protected $table = 'star';
    
    public static function getStarValues($star)
    {
        $starStatus = Star::where('star_id', '=', $star)->get();
        
        if ($starStatus) {
            foreach ($starStatus as $starInfo) {
                return [
                    'id'=> $starInfo->star_id,
                    'name' => $starInfo ? $starInfo->star : null,
                     
                ];
            }
        }else{
            return [
                    'id'=> "",
                    'name' =>"",
                ];
        }
      
    }


    public static function getPartnerStarValues($star)
    {
    

        // Explode the $star string into an array of star IDs
        $starArray = explode(',', $star);

        // Use whereIn to find stars with IDs in the $starArray
        $starStatus = star::whereIn('star_id', $starArray)->get();

        if ($starStatus->isNotEmpty()) {
            // If stars are found, return an array of their IDs and names
            return $starStatus->map(function ($starInfo) {
                return [
                    'id' => $starInfo->star_id,
                    'name' => $starInfo->star,
                ];
            });
        } else {
            // If no stars are found, return an empty array
            return [];
        }
    }




   
}
