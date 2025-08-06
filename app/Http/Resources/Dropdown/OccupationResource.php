<?php

namespace App\Http\Resources\Dropdown;

use Illuminate\Http\Resources\Json\JsonResource;

class OccupationResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=> $this->occupation_id,
            'name'=> $this->occupation,
        ];
    }
}