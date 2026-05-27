<?php

namespace App\Models;

use App\Models\Maestro;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model; // ESTA LÍNEA FALTABA
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Rating extends Model
{
    use HasFactory;

    protected $fillable = [
        'maestro_id',
        'user_id',
        'rating',
    ];

    public function maestro(): BelongsTo
    {
        return $this->belongsTo(Maestro::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}