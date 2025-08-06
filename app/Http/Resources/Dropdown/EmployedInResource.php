<?php

namespace App\Http\Resources\Dropdown;

use Illuminate\Http\Resources\Json\JsonResource;

class EmployedInResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id'=> $this->employed_in_id,
            'name'=> $this->employed_in,
        ];
    }
}