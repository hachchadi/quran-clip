<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AmbientSound extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'url',
        'default_volume',
        'is_active',
    ];
}
