<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200">Editar Evento Cultural: {{ $event->title }}</h1>
        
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

        <form action="{{ route('cultural-events-crud.update', ['event' => $event->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="event_type" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Tipo de Evento:</label>
                <select name="event_type" id="event_type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline">
                    <option value="dia_de_la_independencia" @if($event->event_type === 'dia_de_la_independencia') selected @endif>Día de la Independencia</option>
                    <option value="dia_de_muertos" @if($event->event_type === 'dia_de_muertos') selected @endif>Día de Muertos</option>
                    <option value="navidad" @if($event->event_type === 'navidad') selected @endif>Navidad</option>
                    <option value="ano_nuevo" @if($event->event_type === 'ano_nuevo') selected @endif>Año Nuevo</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="title" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Título:</label>
                <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Descripción:</label>
                <textarea name="description" id="description" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline" required>{{ old('description', $event->description) }}</textarea>
            </div>

            <div class="mb-4">
                <label for="event_date" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Fecha del Evento:</label>
                <input type="date" name="event_date" id="event_date" value="{{ old('event_date', $event->event_date) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-4">
                <label for="video_url" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">URL del Video (opcional):</label>
                <input type="url" name="video_url" id="video_url" value="{{ old('video_url', $event->video_url) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 dark:text-gray-300 leading-tight focus:outline-none focus:shadow-outline">
            </div>

            <div class="mb-6">
                <label for="images" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nuevas Imágenes (opcional):</label>
                <input type="file" name="images[]" id="images" class="w-full" multiple>
            </div>
            
            @if($event->images->count() > 0)
                <div class="mb-6" id="seccion-imagenes-actuales">
                    <p class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Imágenes actuales:</p>
                    <div class="flex flex-wrap gap-4">
                        @foreach($event->images as $image)
                            <div class="relative group w-24 h-24" id="imagen-contenedor-{{ $image->id }}">
                                <img src="{{ asset('storage/' . $image->path) }}" alt="Imagen actual" class="w-24 h-24 object-cover rounded">
                                <button type="button" onclick="marcarParaEliminar({{ $image->id }})" class="absolute top-0 right-0 bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-0 group-hover:opacity-100 transition-opacity" title="Eliminar imagen">
                                    &#x2715; 
                                </button>
                            </div>
                        @endforeach
                    </div>
                    <!-- Contenedor vacío donde JavaScript pondrá los inputs ocultos -->
                    <div id="imagenes-a-eliminar"></div>
                </div>

                <script>
                    function marcarParaEliminar(id) {
                        // 1. Ocultamos el contenedor de la imagen visualmente
                        let contenedor = document.getElementById('imagen-contenedor-' + id);
                        contenedor.style.display = 'none';
                        contenedor.classList.add('eliminada');
                        
                        // 2. Creamos el input oculto que enviará el ID al controlador
                        let input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'delete_images[]'; // Mismo nombre que ya usa tu controlador
                        input.value = id;
                        
                        // 3. Lo agregamos al formulario
                        document.getElementById('imagenes-a-eliminar').appendChild(input);
                        
                        // 4. Si se borraron todas, ocultar toda la sección para limpiar la vista
                        let totales = document.querySelectorAll('[id^="imagen-contenedor-"]').length;
                        let eliminadas = document.querySelectorAll('.eliminada').length;
                        if (totales === eliminadas) {
                            document.getElementById('seccion-imagenes-actuales').style.display = 'none';
                        }
                    }
                </script>
            @endif

            <div class="flex items-center justify-end">
                <a href="{{ route('cultural-events-crud.index') }}" class="mr-4 inline-flex items-center px-4 py-2 bg-teal-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-teal-600 focus:bg-teal-600 active:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-teal-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Cancelar
                </a>

                <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 dark:bg-gray-200 dark:hover:bg-white dark:focus:bg-white dark:active:bg-gray-300 dark:text-gray-800">
                    Actualizar Evento
                </button>
            </div>
        </form>
    </div>
</x-app-layout>