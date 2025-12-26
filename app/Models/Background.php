<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Background extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'thumbnail',
        'video_path',
        'duration_sec',
    ];

    public function videos(): HasMany
    {
        return $this->hasMany(Video::class);
    }
}
