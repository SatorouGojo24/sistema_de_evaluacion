<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200">Crear Nuevo Evento Cultural</h1>
        
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">¡Ups!</strong>
                <span class="block sm:inline">Hubo algunos problemas con tu envío.</span>
                <ul class="mt-3 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('cultural-events-crud.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-4">
                <label for="event_type" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Tipo de Evento:</label>
                <select name="event_type" id="event_type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="dia_de_la_independencia">Día de la Independencia</option>
                    <option value="dia_de_muertos">Día de Muertos</option>
                    <option value="navidad">Navidad</option>
                    <option value="ano_nuevo">Año Nuevo</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="title" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Título:</label>
                <input type="text" name="title" id="title" value="{{ old('title') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Descripción:</label>
                <textarea name="description" id="description" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="event_date" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Fecha del Evento:</label>
                <input type="date" name="event_date" id="event_date" value="{{ old('event_date') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label for="video_url" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">URL del Video (opcional):</label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-6">
                <label for="images" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Imágenes:</label>
                <input type="file" name="images[]" id="images" class="w-full" multiple required>
            </div>

            <div class="flex items-center gap-4"> {{-- Usamos 'gap-4' para separar los botones --}}
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Crear Evento
                </button>
                <a href="{{ route('cultural-events-crud.index') }}" class="bg-pink-500 hover:bg-pink-600 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</x-app-layout>