<?php

namespace App\Http\Resources\PublicProfile;

use App\Models\Dosham;
use App\Models\Raasi;
use App\Models\Star;
use App\Models\Lagnam;

use Illuminate\Http\Resources\Json\JsonResource;

class AstrologyInformation extends JsonResource
{
    public function toArray($request)
    {
        $raasi  = Raasi::where('raasi_id',$this->sun_sign)->first();
        $star   = Star::where('star_id',$this->moon_sign)->first();
        $lagnam = Lagnam::where('lagnam_id',$this->lagnam)->first();
        
        return [
            'raasi'         => $raasi->raasi ?? '',
            'star'          => $star->star ?? '',
            'time_of_birth' => $this->time_of_birth,
            'city_of_birth' => $this->city_of_birth,
            'lagnam'        => $lagnam->lagnam ?? '',
            'have_dosham'   =>$this->have_dosham,
        ];
    }
}
