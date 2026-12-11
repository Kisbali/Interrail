<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PriceResource extends JsonResource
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
            "country_id" => $this->country_id,
            "pass_id" => $this->pass_id,
            "price" => $this->price,
            "travel_days" => $this->travel_days,
            "travel_months" => $this->travel_months,
            "country" => $this->whenLoaded("country"),
        ];
    }
}
