<x-app-layout>
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-200">Lista de Eventos Culturales</h1>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('cultural-events-crud.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded-md mb-4 inline-block">
            Crear Nuevo Evento
        </a>

        @if ($events->count())
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
                    <thead class="bg-gray-200 dark:bg-gray-700">
                        <tr>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Título</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Tipo de Evento</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Fecha</th>
                            <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach ($events as $event)
                        <tr>
                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">{{ $event->title }}</td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ ucfirst(str_replace('_', ' ', $event->event_type)) }}</td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">{{ $event->event_date ? \Carbon\Carbon::parse($event->event_date)->format('d/m/Y') : 'N/A' }}</td>
                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium">
                                <a href="{{ route('cultural-events-crud.edit', $event->id) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-md mr-2">Editar</a>
                                <form id="delete-form-{{ $event->id }}" action="{{ route('cultural-events-crud.destroy', $event->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" onclick="showModal({{ $event->id }})" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-md">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-gray-500 dark:text-gray-400">No hay eventos culturales registrados.</p>
        @endif
    </div>

    {{-- MODAL DE CONFIRMACIÓN CON ESTILO PERSONALIZADO --}}
    <div id="confirmation-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
        <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-xl w-full max-w-sm text-center">
            <div class="mb-6 flex justify-center">
                {{-- Ícono de advertencia: Puedes usar un SVG si no tienes Font Awesome --}}
                <svg class="h-16 w-16 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">¿Está seguro que desea eliminar este registro?</h3>
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-6">Esta operación es irreversible</p>
            <div class="flex justify-center space-x-4">
                <button onclick="hideModal()" class="px-6 py-2 text-sm font-semibold rounded-md bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-600 transition">Cancelar</button>
                <button onclick="confirmDeletion()" id="confirm-delete-btn" class="px-6 py-2 text-sm font-semibold rounded-md bg-red-600 text-white hover:bg-red-700 transition">Eliminar</button>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    let currentEventId;

    function showModal(eventId) {
        currentEventId = eventId;
        document.getElementById('confirmation-modal').classList.remove('hidden');
    }

    function hideModal() {
        document.getElementById('confirmation-modal').classList.add('hidden');
    }

    function confirmDeletion() {
        document.getElementById('delete-form-' + currentEventId).submit();
    }
</script>