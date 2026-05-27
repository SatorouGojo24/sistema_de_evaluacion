<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Resultados de Encuestas para: ' . $maestro->nombre) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-xl font-bold mb-4">Comentarios y Calificaciones</h3>
                    @if($encuestas->isEmpty())
                        <p>No hay encuestas para este maestro.</p>
                    @else
                        @foreach($encuestas as $encuesta)
                            <div class="border-b border-gray-200 dark:border-gray-700 py-4">
                                <p class="text-lg font-semibold">{{ $encuesta->user->name }}</p>
                                <p class="text-sm text-gray-500">Calificación de Claridad: {{ $encuesta->claridad_profesor_calificacion }} / 5</p>
                                <p class="text-sm text-gray-500">Lo que le gustó: {{ $encuesta->gusto_mas }}</p>
                                <p class="text-sm text-gray-500">Lo que mejoraría: {{ $encuesta->mejorarias }}</p>
                                <a href="{{ route('encuestas.pdf', $encuesta->id) }}" class="mt-2 inline-block px-4 py-2 bg-red-600 text-white rounded-md">Ver PDF</a>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>