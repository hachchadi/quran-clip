<?php

namespace App\Models;

use App\Enums\VideoStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'surah_id',
        'background_id',
        'reciter_id',
        'start_ayah',
        'end_ayah',
        'status',
        'path',
    ];


    protected $casts = [
        'status' => VideoStatus::class,
        'start_ayah' => 'integer',
        'end_ayah' => 'integer',
    ];

    public function getReciterNameAttribute(): string
    {
        return $this->reciter?->name ?? 'غير محدد';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }

    public function background(): BelongsTo
    {
        return $this->belongsTo(Background::class);
    }

    public function reciter(): BelongsTo
    {
        return $this->belongsTo(Reciter::class, 'reciter_id');
    }

}
