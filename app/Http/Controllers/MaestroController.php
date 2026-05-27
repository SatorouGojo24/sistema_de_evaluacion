<?php

namespace App\Http\Controllers;

use App\Models\Maestro;
use Illuminate\Http\Request;

class MaestroController extends Controller
{
    /**
     * Muestra una lista de maestros.
     */
    public function index(Request $request)
    {
        $query = Maestro::query();

        if ($request->has('search')) {
            $search = $request->search;
            $query->where('nombre', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('materia', 'like', "%{$search}%");
        }

        $maestros = $query->get();

        return view('maestros.index', compact('maestros'));
    }

    /**
     * Muestra el formulario para crear un nuevo maestro.
     */
    public function create()
    {
        return view('maestros.create');
    }

    /**
     * Guarda un nuevo maestro en la base de datos.
     */
    public function store(Request $request)
    {
        // Validación de los datos
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:maestros,email',
            'telefono' => 'nullable|string|max:20',
            'materia' => 'required|string|max:255',
            'localidad' => 'required|string|max:255',
        ]);

        Maestro::create($validatedData);

        return redirect()->route('maestros.index')->with('success', 'Maestro creado exitosamente.');
    }

    /**
     * Muestra el perfil de un maestro con sus estadísticas de calificación.
     */
    public function show(Maestro $maestro)
    {
        // Obtiene todas las calificaciones del maestro
        $ratings = $maestro->ratings;
        
        // Calcula el porcentaje de calificaciones buenas (4 y 5 estrellas)
        $totalRatings = $ratings->count();
        $goodRatings = $ratings->filter(fn($rating) => $rating->rating >= 4)->count();
        
        $goodRatingsPercentage = $totalRatings > 0 ? round(($goodRatings / $totalRatings) * 100) : 0;
        $otherRatingsPercentage = 100 - $goodRatingsPercentage;
        
        return view('maestros.show', compact('maestro', 'goodRatingsPercentage', 'otherRatingsPercentage'));
    }

    /**
     * Muestra el formulario para editar un maestro.
     */
    public function edit(Maestro $maestro)
    {
        return view('maestros.edit', compact('maestro'));
    }

    /**
     * Actualiza un maestro en la base de datos.
     */
    public function update(Request $request, Maestro $maestro)
    {
        // Validación de los datos
        $validatedData = $request->validate([
            'nombre' => 'required|string|max:255',
            'email' => 'required|email|unique:maestros,email,' . $maestro->id,
            'telefono' => 'nullable|string|max:20',
            'materia' => 'required|string|max:255',
            'localidad' => 'required|string|max:255',
        ]);

        $maestro->update($validatedData);

        return redirect()->route('maestros.index')->with('success', 'Maestro actualizado exitosamente.');
    }

    /**
     * Elimina un maestro de la base de datos.
     */
    public function destroy(Maestro $maestro)
    {
        $maestro->delete();
        return redirect()->route('maestros.index')->with('success', 'Maestro eliminado exitosamente.');
    }
}