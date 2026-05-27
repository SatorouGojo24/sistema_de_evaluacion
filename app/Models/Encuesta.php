<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Encuesta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'maestro_id',
        'nivel_espanol',
        'clases_dinamicas_calificacion',
        'claridad_profesor_calificacion',
        'servicios_calificacion',
        'atencion_administrativa_calificacion',
        'actividades_calificacion',
        'gusto_mas',
        'mejorarias',
        'recomendarias',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function maestro()
    {
        return $this->belongsTo(Maestro::class);
    }
}