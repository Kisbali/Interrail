<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PassResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "category" => $this->category,
            "validation_type" => $this->validation_type,
            "age_group" => $this->age_group,
            "prices" => $this->whenLoaded("prices"),  
        ];
    }
}
