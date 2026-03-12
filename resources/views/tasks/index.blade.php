<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Mis Tareas
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            {{-- Success Message --}}
            @if (session('success'))
            <div class="mb-6 p-4 rounded-lg bg-green-100 text-green-700 border border-green-200">
                {{ session('success') }}
            </div>
            @endif

            {{-- Top Bar --}}
            <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">

                {{-- Dashboard --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

                    <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-500 text-sm">Total de Tareas</h4>
                        <p class="text-3xl font-bold text-indigo-600 mt-2">
                            {{ $totalTasks }}
                        </p>
                    </div>

                    <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-500 text-sm">Completadas</h4>
                        <p class="text-3xl font-bold text-green-600 mt-2">
                            {{ $completedTasks }}
                        </p>
                    </div>

                    <div class="bg-white shadow-md rounded-xl p-6 border border-gray-100">
                        <h4 class="text-gray-500 text-sm">Pendientes</h4>
                        <p class="text-3xl font-bold text-yellow-500 mt-2">
                            {{ $pendingTasks }}
                        </p>
                    </div>

                </div>

                <a href="{{ route('tasks.create') }}"
                    class="px-5 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition shadow">
                    + Nueva Tarea
                </a>
                <!-- Search Form -->
                <form method="GET" action="{{ route('tasks.index') }}" class="flex gap-2">
                    <input type="text"
                        name="search"
                        placeholder="Buscar por título..."
                        value="{{ request('search') }}"
                        class="border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200 focus:outline-none">

                    <button type="submit"
                        class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition">
                        Buscar
                    </button>
                </form>

            </div>

            {{-- Filtros --}}
            <div class="flex gap-4 mb-6 text-sm">
                <a href="{{ route('tasks.index') }}"
                    class="px-3 py-1 rounded-full {{ request('status') == null ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Todas
                </a>

                <a href="{{ route('tasks.index', ['status' => 'completed']) }}"
                    class="px-3 py-1 rounded-full {{ request('status') == 'completed' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Completadas
                </a>

                <a href="{{ route('tasks.index', ['status' => 'pending']) }}"
                    class="px-3 py-1 rounded-full {{ request('status') == 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-200 text-gray-700' }}">
                    Pendientes
                </a>
            </div>

            {{-- Task Cards --}}
            <div class="grid gap-4">
                @forelse ($tasks as $task)
                <div class="bg-white shadow-md rounded-xl p-5 border border-gray-100 hover:shadow-lg transition">

                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                {{ $task->title }}
                            </h3>

                            @if ($task->description)
                            <p class="text-sm text-gray-500 mt-1">
                                {{ $task->description }}
                            </p>
                            @endif
                        </div>

                        <span class="px-3 py-1 text-xs font-medium rounded-full
                                {{ $task->is_completed
                                    ? 'bg-green-100 text-green-700'
                                    : 'bg-yellow-100 text-yellow-700' }}">
                            {{ $task->is_completed ? 'Completada' : 'Pendiente' }}
                        </span>
                    </div>

                    <div class="flex gap-3 mt-4">

                        <a href="{{ route('tasks.edit', $task) }}"
                            class="px-4 py-1 text-sm bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                            Editar
                        </a>

                        <form action="{{ route('tasks.destroy', $task) }}"
                            method="POST"
                            onsubmit="return confirm('¿Eliminar esta tarea?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="px-4 py-1 text-sm bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                Eliminar
                            </button>
                        </form>

                    </div>

                </div>
                @empty
                <div class="text-center py-12 text-gray-500">
                    No tienes tareas aún.
                </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $tasks->links() }}
            </div>

        </div>
    </div>

</x-app-layout>