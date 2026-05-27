<?php

namespace App\Http\Controllers;

use App\Models\Encuesta;
use App\Models\Maestro;
use App\Models\User; // Añadido para poder usar el modelo User
use App\Notifications\NewSurveySubmitted; // Añadido para usar la clase de notificación
use Illuminate\Http\Request;
use PDF;
use Carbon\Carbon;

class EncuestaController extends Controller
{
    public function create()
    {
        $maestros = Maestro::all();
        return view('encuestas.create', compact('maestros'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'maestro_id' => 'required|exists:maestros,id',
            'nivel_espanol' => 'required|string',
            'clases_dinamicas_calificacion' => 'required|integer|between:1,5',
            'claridad_profesor_calificacion' => 'required|integer|between:1,5',
            'servicios_calificacion' => 'required|integer|between:1,5',
            'atencion_administrativa_calificacion' => 'required|integer|between:1,5',
            'actividades_calificacion' => 'required|integer|between:1,5',
            'gusto_mas' => 'required|string',
            'mejorarias' => 'required|string',
            'recomendarias' => 'required|string',
        ]);

        $encuesta = Encuesta::create([
            'user_id' => auth()->id(),
            'maestro_id' => $request->maestro_id,
            'nivel_espanol' => $request->nivel_espanol,
            'clases_dinamicas_calificacion' => $request->clases_dinamicas_calificacion,
            'claridad_profesor_calificacion' => $request->claridad_profesor_calificacion,
            'servicios_calificacion' => $request->servicios_calificacion,
            'atencion_administrativa_calificacion' => $request->atencion_administrativa_calificacion,
            'actividades_calificacion' => $request->actividades_calificacion,
            'gusto_mas' => $request->gusto_mas,
            'mejorarias' => $request->mejorarias,
            'recomendarias' => $request->recomendarias,
        ]);

        // Lógica para enviar la notificación al administrador
        $admin = User::where('role', 'admin')->first();
        if ($admin) {
            $admin->notify(new NewSurveySubmitted($encuesta));
        }

        $giveawayResult = $this->checkAndAwardPrize($encuesta);

        return back()->with($giveawayResult);
    }

    public function resumen()
    {
        $maestros = \App\Models\Maestro::withAvg('encuestas', 'claridad_profesor_calificacion')
                                       ->withCount('encuestas')
                                       ->get();

        return view('encuestas.resumen', compact('maestros'));
    }

    public function adminDashboard()
    {
        $maestros = \App\Models\Maestro::withAvg('encuestas', 'claridad_profesor_calificacion')
                                       ->withCount('encuestas')
                                       ->get();

        $labels = $maestros->pluck('nombre');
        $data = $maestros->pluck('encuestas_avg_claridad_profesor_calificacion');

        return view('encuestas.admin-dashboard', compact('maestros', 'labels', 'data'));
    }

    public function resultados(Maestro $maestro)
    {
        $encuestas = Encuesta::where('maestro_id', $maestro->id)->with('user')->get();

        return view('encuestas.resultados', compact('maestro', 'encuestas'));
    }

    public function generarPdf(Encuesta $encuesta)
    {
        $pdf = PDF::loadView('encuestas.pdf', compact('encuesta'));

        return $pdf->download('encuesta-'.$encuesta->id.'.pdf');
    }

    public function graficas()
    {
        $maestros = \App\Models\Maestro::withAvg('encuestas', 'claridad_profesor_calificacion')->get();

        $labels = $maestros->pluck('nombre');
        $data = $maestros->pluck('encuestas_avg_claridad_profesor_calificacion');

        // Generar un arreglo de colores dinámicos para cada maestro
        $backgroundColors = $maestros->map(function ($maestro) {
            return '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT);
        });

        return view('encuestas.graficas', compact('maestros', 'labels', 'data', 'backgroundColors'));
    }

    protected function checkAndAwardPrize(Encuesta $currentEncuesta)
    {
        // Busca si hay alguna encuesta anterior enviada en las últimas 2 horas.
        $previousEncuestasCount = Encuesta::where('created_at', '>=', Carbon::now()->subHours(2))
                                         ->where('id', '<', $currentEncuesta->id)
                                         ->count();

        // Si no se encuentra ninguna, significa que la encuesta actual es la primera del ciclo.
        if ($previousEncuestasCount === 0) {
            return ['success' => '¡Felicidades! Has ganado un premio. Ponte en contacto con la administración.', 'winner' => true];
        }

        return ['status' => '¡Encuesta enviada! Sigue participando para ganar un premio.'];
    }
}