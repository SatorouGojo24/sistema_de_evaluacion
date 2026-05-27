<?php

namespace App\Http\Controllers;

use App\Models\CulturalEvent;
use Illuminate\Http\Request;

class CulturalEventController extends Controller
{
    /**
     * Muestra la lista de eventos culturales para un tipo específico.
     */
    public function show(string $type)
    {
        // Define un mapa de tipos de evento para mostrar títulos amigables
        $eventTitles = [
            'dia_de_la_independencia' => 'Día de la Independencia',
            'dia_de_muertos' => 'Día de Muertos',
            'navidad' => 'Navidad',
            'ano_nuevo' => 'Año Nuevo',
        ];

        // Valida que el tipo de evento recibido sea uno de los esperados
        if (!isset($eventTitles[$type])) {
            abort(404, 'Tipo de evento no válido.');
        }

        // Obtiene todos los eventos culturales que coinciden con el tipo
        // y carga sus imágenes relacionadas (NUEVO: with('images'))
        $events = CulturalEvent::where('event_type', $type)
                               ->with('images')
                               ->get();

        // Pasa los datos a la vista
        return view('cultural-events.show', [
            'events' => $events,
            'title' => $eventTitles[$type] // Título amigable para la vista
        ]);
    }
}