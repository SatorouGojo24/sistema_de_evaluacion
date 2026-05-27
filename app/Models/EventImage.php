<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventImage extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['cultural_event_id', 'path'];

    /**
     * Get the cultural event that owns the image.
     */
    public function culturalEvent()
    {
        return $this->belongsTo(CulturalEvent::class);
    }
}