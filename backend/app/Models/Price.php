<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(timestamps:false)]
#[Fillable("country_id", "pass_id", "price", "travel_days", "travel_months")]
class Price extends Model
{
    //
}
