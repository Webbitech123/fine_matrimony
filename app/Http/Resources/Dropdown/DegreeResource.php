<?php

namespace App\Http\Resources\Dropdown;

use Illuminate\Http\Resources\Json\JsonResource;

class DegreeResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=> $this->degree_id,
            'name'=> $this->degree_name,
        ];
    }
}