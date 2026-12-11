<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Table(timestamps:false)]
#[Fillable("name", "description", "image_path", "flag_path", "is_global")]
class Country extends Model
{
    public function prices(): HasMany
    {
        return $this->hasMany(Price::class);
    }
}
