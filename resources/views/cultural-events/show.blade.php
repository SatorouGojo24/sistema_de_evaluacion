<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold mb-6 text-center text-gray-800 dark:text-gray-200">{{ $title }}</h1>
        <p class="text-center text-gray-600 dark:text-gray-400 mb-10">
            Aquí encontrarás talleres, imágenes, videos e información relacionada con {{ strtolower($title) }}.
        </p>

        @forelse ($events as $event)
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-6 mb-8 flex flex-col md:flex-row items-start">
            
            <div class="w-full md:w-1/2 mb-4 md:mb-0 md:mr-6 flex flex-col items-center">
                
                @if ($event->images->count() > 0)
                <div x-data="{ activeImage: 0 }" class="w-full relative mb-4">
                    <div class="relative overflow-hidden rounded-lg">
                        @foreach ($event->images as $index => $image)
                        <img x-show="activeImage === {{ $index }}" 
                             src="{{ asset('storage/' . $image->path) }}" 
                             alt="Imagen de {{ $event->title }}" 
                             class="w-full h-auto object-cover transition-opacity duration-300">
                        @endforeach
                    </div>
                    <button @click="activeImage = (activeImage === 0) ? {{ $event->images->count() - 1 }} : activeImage - 1" 
                            class="absolute top-1/2 left-2 -translate-y-1/2 bg-gray-800 bg-opacity-50 text-white p-2 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </button>
                    <button @click="activeImage = (activeImage === {{ $event->images->count() - 1 }}) ? 0 : activeImage + 1" 
                            class="absolute top-1/2 right-2 -translate-y-1/2 bg-gray-800 bg-opacity-50 text-white p-2 rounded-full">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
                @endif
                
                @if ($event->video_url)
                <div class="w-full mt-4">
                    <iframe class="w-full h-64 rounded-lg" src="{{ $event->video_url }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                </div>
                @endif
            </div>

            <div class="flex-grow w-full md:w-1/2 md:ml-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-2">{{ $event->title }}</h2>
                <p class="text-gray-700 dark:text-gray-300 mb-4">{{ $event->description }}</p>
                @if ($event->event_date)
                <p class="text-sm text-gray-500 dark:text-gray-400">Fecha: {{ \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') }}</p>
                @endif
            </div>
        </div>
        @empty
        <div class="text-center text-gray-500 dark:text-gray-400">
            <p>Aún no hay talleres o actividades programadas para {{ strtolower($title) }}.</p>
        </div>
        @endforelse
    </div>
</x-app-layout>