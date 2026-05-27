<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CulturalEvent extends Model
{
    use HasFactory;

    // AÑADIDO: 'video_url'
    protected $fillable = ['event_type', 'title', 'description', 'image_path', 'event_date', 'video_url'];

    /**
     * Get the images for the cultural event.
     */
    public function images()
    {
        return $this->hasMany(EventImage::class);
    }
}