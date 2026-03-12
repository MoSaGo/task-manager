<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Editar Tarea
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{route('tasks.update', $task)}}">
                @csrf
                @method('PUT')

                <div>
                    <label>Titulo: </label>
                    <input type="text" name="title" value="{{$task->title}}">
                </div>

                <div>
                    <label>Descripcion: </label>
                    <textarea name="description">{{ $task->description }}</textarea>
                </div>

                <div>
                    <label>
                        <input type="hidden" name="is_completed" value="0">
                        <input type="checkbox" name="is_completed" value="1" {{ $task->is_completed ? 'checked' : '' }}>
                    </label>
                </div>

                <button type="submit">Actualizar</button>
            </form>

        </div>
    </div>

</x-app-layout>