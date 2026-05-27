<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Gestión de Maestros') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if (auth()->user()->role === 'admin')
                    <div class="flex justify-between items-center mb-4">
                        <form action="{{ route('maestros.index') }}" method="GET" class="w-full max-w-xs md:max-w-md">
                            <input type="text" name="search" placeholder="Buscar por nombre, email o materia..." value="{{ request('search') }}" class="w-full px-4 py-2 border rounded-md bg-purple-100 dark:bg-purple-900 dark:border-purple-800 text-purple-800 dark:text-purple-200 placeholder-purple-400 focus:ring-purple-500 focus:border-purple-500">
                        </form>
                        <a href="{{ route('maestros.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150 ml-4">
                            {{ __('Agregar Nuevo Maestro') }}
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                @if ($message = Session::get('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        {{ $message }}
                    </div>
                @endif
                <div class="overflow-x-auto">
                    @if ($maestros->count())
                    <table class="w-full text-left table-auto border-collapse">
                        <thead>
                            <tr class="bg-gray-200 dark:bg-gray-700">
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">ID</th>
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">Nombre</th>
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">Email</th>
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">Teléfono</th>
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">Materia</th>
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">Localidad</th>
                                <th class="px-4 py-2 text-gray-700 dark:text-gray-200">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($maestros as $maestro)
                                <tr class="border-b dark:border-gray-700">
                                    <td class="px-4 py-2">{{ $maestro->id }}</td>
                                    <td class="px-4 py-2">{{ $maestro->nombre }}</td>
                                    <td class="px-4 py-2">{{ $maestro->email }}</td>
                                    <td class="px-4 py-2">{{ $maestro->telefono }}</td>
                                    <td class="px-4 py-2">{{ $maestro->materia }}</td>
                                    <td class="px-4 py-2">{{ $maestro->localidad }}</td>
                                    <td class="px-4 py-2 flex space-x-2">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('maestros.show', $maestro->id) }}" class="inline-flex items-center justify-center w-36 px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600 focus:bg-blue-600 active:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center">VER PERFIL</a>
                                            <a href="{{ route('maestros.resultados', $maestro->id) }}" class="inline-flex items-center justify-center w-36 px-4 py-2 bg-green-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-600 focus:bg-green-600 active:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center">VER RESULTADOS</a>
                                            <a href="{{ route('maestros.edit', $maestro->id) }}" class="inline-flex items-center justify-center w-36 px-4 py-2 bg-yellow-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-600 focus:bg-yellow-600 active:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition ease-in-out duration-150 text-center">EDITAR</a>
                                            <form id="delete-maestro-form-{{ $maestro->id }}" action="{{ route('maestros.destroy', $maestro->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="showMaestroModal({{ $maestro->id }})" class="inline-flex items-center justify-center w-36 px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500 active:bg-red-700 focus:outline-none focus:border-red-700 focus:ring ring-red-300 disabled:opacity-25 transition ease-in-out duration-150 text-center">ELIMINAR</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <p class="text-gray-500 dark:text-gray-400">No se encontraron maestros con la búsqueda "{{ request('search') }}".</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div id="maestro-confirmation-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-gray-900 bg-opacity-50">
        <div class="bg-white dark:bg-gray-800 p-8 rounded-lg shadow-xl w-full max-w-sm text-center">
            <div class="mb-6 flex justify-center">
                {{-- Ícono de advertencia --}}
                <svg class="h-16 w-16 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">¿Está seguro que desea eliminar este maestro?</h3>
            <p class="text-gray-600 dark:text-gray-400 text-sm mb-6">Esta operación es irreversible.</p>
            <div class="flex justify-center space-x-4">
                <button onclick="hideMaestroModal()" class="px-6 py-2 text-sm font-semibold rounded-md bg-gray-300 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-400 dark:hover:bg-gray-600 transition">Cancelar</button>
                <button onclick="confirmMaestroDeletion()" id="confirm-maestro-delete-btn" class="px-6 py-2 text-sm font-semibold rounded-md bg-red-600 text-white hover:bg-red-700 transition">Eliminar</button>
            </div>
        </div>
    </div>
</x-app-layout>

<script>
    let currentMaestroId;

    function showMaestroModal(maestroId) {
        currentMaestroId = maestroId;
        document.getElementById('maestro-confirmation-modal').classList.remove('hidden');
    }

    function hideMaestroModal() {
        document.getElementById('maestro-confirmation-modal').classList.add('hidden');
    }

    function confirmMaestroDeletion() {
        document.getElementById('delete-maestro-form-' + currentMaestroId).submit();
    }
</script>