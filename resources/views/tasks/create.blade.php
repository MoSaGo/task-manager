<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Crear Tarea
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{route('tasks.store')}}">
                @csrf

                <div>
                    <label>Titulo: </label>
                    <input type="text" name="title">
                </div>

                <div>
                    <label>Descripcion: </label>
                    <textarea name="description"></textarea>
                </div>

                <div>
                    <label>
                        <input type="checkbox" name="is_completed">
                        Completada
                    </label>
                </div>

                <button type="submit">Guardar</button>
            </form>

        </div>
    </div>

</x-app-layout>