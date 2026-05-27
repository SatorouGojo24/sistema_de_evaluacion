<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('INTERNATIONAL HOUSE MÉXICO') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-0 text-gray-900 dark:text-gray-100">
                    <div class="carousel-container relative w-full overflow-hidden shadow-xl">
                        <div class="carousel-slide flex transition-transform duration-500 ease-in-out">
                            <img src="{{ asset('images/international-house-1.jpg') }}" alt="International House Mexico 1" class="w-full h-full object-contain">
                            <img src="{{ asset('images/international-house-2.webp') }}" alt="International House Mexico 2" class="w-full h-full object-contain">
                            <img src="{{ asset('images/international-house-3.jpg') }}" alt="International House Mexico 3" class="w-full h-full object-contain">
                        </div>
                        <button id="prevBtn" class="carousel-btn absolute top-1/2 left-4 transform -translate-y-1/2 bg-gray-800 text-white p-3 rounded-full opacity-50 hover:opacity-100 z-10">
                            &#10094;
                        </button>
                        <button id="nextBtn" class="carousel-btn absolute top-1/2 right-4 transform -translate-y-1/2 bg-gray-800 text-white p-3 rounded-full opacity-50 hover:opacity-100 z-10">
                            &#10095;
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->role === 'admin')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <h3 class="text-2xl font-bold mb-6">Resumen de Calificaciones y Opiniones</h3>
                    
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

                    <hr class="my-8 border-gray-300 dark:border-gray-600">

                    <h3 class="text-2xl font-bold mb-6">Gráfica de Rendimiento</h3>
                    
                    <div class="w-full md:w-3/4 mx-auto">
                        <canvas id="ratingsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</x-app-layout>

<style>
    .carousel-container {
        height: 600px;
        max-width: 100%;
    }
    .carousel-slide {
        width: 300%;
        height: 100%;
    }
    .carousel-slide img {
        width: 33.33%;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Lógica del carrusel
        const carouselSlide = document.querySelector('.carousel-slide');
        const images = document.querySelectorAll('.carousel-slide img');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        let currentImage = 0;
        let slideInterval;

        function updateCarousel() {
            carouselSlide.style.transform = `translateX(-${currentImage * 100 / images.length}%)`;
        }
        
        function startSlideShow() {
            slideInterval = setInterval(() => {
                currentImage++;
                if (currentImage >= images.length) {
                    currentImage = 0;
                }
                updateCarousel();
            }, 3000);
        }
        
        function resetSlideShow() {
            clearInterval(slideInterval);
            startSlideShow();
        }

        nextBtn.addEventListener('click', () => {
            currentImage++;
            if (currentImage >= images.length) {
                currentImage = 0;
            }
            updateCarousel();
            resetSlideShow();
        });

        prevBtn.addEventListener('click', () => {
            currentImage--;
            if (currentImage < 0) {
                currentImage = images.length - 1;
            }
            updateCarousel();
            resetSlideShow();
        });

        startSlideShow();

        // Lógica de las gráficas (solo si el usuario es admin)
        @if(auth()->check() && auth()->user()->role === 'admin')
            const ctx = document.getElementById('ratingsChart').getContext('2d');
            const maestros = @json($maestros->pluck('nombre'));
            const data = @json($maestros->pluck('encuestas_avg_claridad_profesor_calificacion'));
            
            // Generar un arreglo de colores dinámicos para cada maestro
            const backgroundColors = data.map(() => '#' + Math.floor(Math.random()*16777215).toString(16).padStart(6, '0'));
            
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: maestros,
                    datasets: [{
                        label: 'Calificación Promedio',
                        data: data,
                        backgroundColor: backgroundColors,
                        borderColor: backgroundColors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 5
                        }
                    }
                }
            });
        @endif
    });
</script>