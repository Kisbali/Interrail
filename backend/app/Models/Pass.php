<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(timestamps:false)]
#[Fillable("name", "category", "validation_type", "age_group")]
class Pass extends Model
{
    public function prices(): HasMany
{
    return $this->hasMany(Price::class);
}
}
