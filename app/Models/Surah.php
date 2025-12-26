<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surah extends Model
{
    use HasFactory;

    protected $fillable = [
        'name_ar',
        'name_en',
        'verses_count',
        'slug',
    ];

    public function verses(): HasMany
    {
        return $this->hasMany(Verse::class);
    }
}
