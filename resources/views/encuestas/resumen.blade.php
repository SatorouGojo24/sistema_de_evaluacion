<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Resumen de Calificaciones y Opiniones') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-6">Promedio de Calificaciones por Maestro</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($maestros as $maestro)
                            <div class="bg-gray-100 dark:bg-gray-700 p-6 rounded-lg shadow-md">
                                <h4 class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $maestro->nombre }}</h4>
                                <div class="mt-2 flex items-center space-x-2">
                                    <span class="text-3xl font-bold text-indigo-600">
                                        {{ number_format($maestro->encuestas_avg_claridad_profesor_calificacion, 1) }}
                                    </span>
                                    <span class="text-2xl text-yellow-400">&#9733;</span>
                                    <span class="text-gray-500 dark:text-gray-400">
                                        ({{ $maestro->encuestas_count }} Calificaciones)
                                    </span>
                                </div>
                                
                                <a href="{{ route('maestros.resultados', $maestro->id) }}" class="mt-4 inline-block px-4 py-2 bg-blue-600 text-white font-semibold rounded-md hover:bg-blue-700 transition">
                                    Ver Detalles
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>