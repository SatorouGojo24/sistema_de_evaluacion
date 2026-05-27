<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Formulario de Opinión del Curso') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-gray-100 dark:bg-gray-900">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            @if (session('success') && session('winner'))
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong>¡Felicidades!</strong> {{ session('success') }}
                </div>
            @elseif (session('status'))
                <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded relative mb-4" role="alert">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8 lg:p-10 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('encuestas.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div class="text-center mb-8">
                            <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Encuesta de Satisfacción</h3>
                            <p class="text-gray-500 dark:text-gray-400 mt-2">Ayúdanos a mejorar tu experiencia.</p>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-sm">
                            <label class="block text-lg font-semibold text-gray-700 dark:text-gray-200">1. ¿Cuál es tu nivel de español?</label>
                            <div class="mt-4 flex flex-wrap space-x-8">
                                @foreach (['A1', 'A2', 'B1', 'B2', 'C1', 'C2'] as $level)
                                    <label class="inline-flex items-center text-gray-700 dark:text-gray-200 cursor-pointer">
                                        <span class="mr-6 text-base font-medium">{{ $level }}</span>
                                        <input type="radio" name="nivel_espanol" value="{{ $level }}" class="form-radio text-indigo-600 focus:ring-indigo-500" required>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-sm">
                            <label for="maestro_id" class="block text-lg font-semibold text-gray-700 dark:text-gray-200">2. ¿Cómo se llama tu profesor/a?</label>
                            <select name="maestro_id" id="maestro_id" class="form-select mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required>
                                <option value="" disabled selected>Selecciona un profesor</option>
                                @foreach($maestros as $maestro)
                                    <option value="{{ $maestro->id }}">{{ $maestro->nombre }}</option>
                                @endforeach
                            </select>
                        </div>

                        @php
                            $questions = [
                                'clases_dinamicas_calificacion' => '3. ¿Las clases fueron dinámicas y comunicativas?',
                                'claridad_profesor_calificacion' => '4. Claridad y preparación del profesor.',
                                'servicios_calificacion' => '5. Servicios, aulas y equipamiento.',
                                'atencion_administrativa_calificacion' => '6. Atención administrativa.',
                                'actividades_calificacion' => '7. Actividades culturales/sociales.',
                            ];
                        @endphp

                        @foreach ($questions as $name => $question)
                            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-sm">
                                <label class="block text-lg font-semibold text-gray-700 dark:text-gray-200">{{ $question }} <span class="text-sm font-normal text-gray-500 dark:text-gray-400">Escala: 1 = Muy insatisfecho / 5 = Muy satisfecho.</span></label>
                                <div class="mt-4 flex flex-wrap space-x-8">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <label class="inline-flex items-center text-gray-700 dark:text-gray-200 cursor-pointer">
                                            <span class="mr-6 text-base font-medium">{{ $i }}</span>
                                            <input type="radio" name="{{ $name }}" value="{{ $i }}" class="form-radio text-indigo-600 focus:ring-indigo-500" required>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                        @endforeach

                        <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-lg shadow-sm">
                            <div class="space-y-4">
                                <label for="gusto_mas" class="block text-lg font-semibold text-gray-700 dark:text-gray-200">8. ¿Qué te gustó más del curso?</label>
                                <textarea name="gusto_mas" id="gusto_mas" rows="4" class="form-textarea mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required></textarea>
                            </div>
                            <div class="space-y-4 mt-6">
                                <label for="mejorarias" class="block text-lg font-semibold text-gray-700 dark:text-gray-200">9. ¿Qué mejorarías?</label>
                                <textarea name="mejorarias" id="mejorarias" rows="4" class="form-textarea mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required></textarea>
                            </div>
                            <div class="space-y-4 mt-6">
                                <label for="recomendarias" class="block text-lg font-semibold text-gray-700 dark:text-gray-200">10. ¿Recomendarías nuestra escuela? ¿Por qué?</label>
                                <textarea name="recomendarias" id="recomendarias" rows="4" class="form-textarea mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-200 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50" required></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-center mt-8">
                            <x-primary-button>
                                {{ __('Enviar Encuesta') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>