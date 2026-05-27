<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'maestro_id' => 'required|exists:maestros,id',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        Rating::create([
            'maestro_id' => $request->maestro_id,
            'user_id' => auth()->id(), // Obtiene el ID del usuario autenticado
            'rating' => $request->rating,
        ]);

        return back()->with('success', '¡Gracias por tu calificación!');
    }
}