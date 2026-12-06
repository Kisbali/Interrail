<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;

#[Table(timestamps:false)]
#[Fillable("name", "description", "image_path", "flag_path", "is_global")]
class Country extends Model
{
    //
}
