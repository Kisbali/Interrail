<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table(timestamps:false)]
#[Fillable("country_id", "pass_id", "price", "travel_days", "travel_months")]
class Price extends Model
{
   public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function pass(): BelongsTo
    {
        return $this->belongsTo(Pass::class);
    }
}
