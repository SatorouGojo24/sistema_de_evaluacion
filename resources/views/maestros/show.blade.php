<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Perfil del Maestro') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-lg font-semibold">{{ $maestro->nombre }}</h3>
                    <p class="text-sm text-gray-500">{{ $maestro->email }}</p>
                    <p class="mt-4">Materia: {{ $maestro->materia }}</p>
                    <p>Localidad: {{ $maestro->localidad }}</p>

                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative my-4" role="alert">
                            {{ $message }}
                        </div>
                    @endif

                    <hr class="my-6">

                    <div class="mt-8">
                        <h4 class="text-md font-semibold">Califica a este maestro</h4>
                        <form action="{{ route('ratings.store') }}" method="POST" class="mt-4">
                            @csrf
                            <input type="hidden" name="maestro_id" value="{{ $maestro->id }}">
                            <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Calificación:</label>
                                <div class="flex items-center mt-1">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="rating-{{ $i }}" name="rating" value="{{ $i }}" class="hidden peer">
                                        <label for="rating-{{ $i }}" class="cursor-pointer text-gray-400 peer-hover:text-yellow-500 peer-checked:text-yellow-500 transition-colors duration-200 text-2xl">★</label>
                                    @endfor
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="comment" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Comentarios (opcional):</label>
                                <textarea name="comment" id="comment" rows="4" class="form-textarea mt-1 block w-full rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                            </div>

                            <x-primary-button>
                                {{ __('Enviar Calificación') }}
                            </x-primary-button>
                        </form>
                    </div>

                    <hr class="my-6">

                    <div class="mt-8">
                        <h4 class="text-md font-semibold mb-4">Porcentaje de Calificaciones</h4>
                        <div class="w-1/2 mx-auto">
                            <canvas id="ratingsChart"></canvas>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('ratingsChart').getContext('2d');
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Maestros Buenos', 'Otros Maestros'],
                    datasets: [{
                        data: [{{ $goodRatingsPercentage }}, {{ $otherRatingsPercentage }}],
                        backgroundColor: ['#4ade80', '#ef4444'],
                        borderColor: ['#fff', '#fff'],
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom',
                        },
                        title: {
                            display: true,
                            text: 'Porcentaje de Maestros por Desempeño'
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>