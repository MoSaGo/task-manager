<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TaskMaster') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased bg-gray-50 text-gray-900">

    <nav class="p-6 flex justify-between items-center max-w-7xl mx-auto">
        <div class="text-2xl font-bold text-indigo-600">
            {{ config('app.name', 'TaskMaster') }}
        </div>
        <div>
            @if (Route::has('login'))
            <div class="space-x-4">
                @auth
                <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900 focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500">Dashboard</a>
                @else
                <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900">Iniciar Sesión</a>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="ml-4 px-4 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">Registrarse</a>
                @endif
                @endauth
            </div>
            @endif
        </div>
    </nav>

    <header class="py-16 px-6 max-w-7xl mx-auto text-center">
        <h1 class="text-5xl md:text-6xl font-extrabold tracking-tight text-gray-900 mb-6">
            Gestiona tus tareas con <span class="text-indigo-600">Precisión</span>
        </h1>
        <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-10">
            Un sistema robusto construido con Laravel, validaciones avanzadas y políticas de seguridad para mantener tu productividad al máximo nivel.
        </p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('register') }}" class="px-8 py-3 bg-indigo-600 text-white rounded-xl font-bold shadow-lg hover:shadow-indigo-200 hover:bg-indigo-700 transition-all">
                Empezar Gratis
            </a>
            <a href="#features" class="px-8 py-3 bg-white text-gray-700 border border-gray-200 rounded-xl font-bold hover:bg-gray-50 transition-all">
                Saber más
            </a>
        </div>
    </header>

    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <h2 class="text-3xl font-bold text-center mb-16 text-gray-800">Arquitectura de Alto Nivel</h2>

            <div class="grid md:grid-cols-3 gap-12">
                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-indigo-200 transition">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Seguridad con Policies</h3>
                    <p class="text-gray-600">Control de acceso granular. Solo los dueños de las tareas pueden editarlas o eliminarlas.</p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-indigo-200 transition">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Form Requests</h3>
                    <p class="text-gray-600">Validaciones limpias y centralizadas para asegurar que los datos siempre sean correctos.</p>
                </div>

                <div class="p-8 rounded-2xl bg-gray-50 border border-gray-100 hover:border-indigo-200 transition">
                    <div class="w-12 h-12 bg-indigo-100 rounded-lg flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3">Stack Moderno</h3>
                    <p class="text-gray-600">Desarrollado con Laravel Breeze y Tailwind CSS para una interfaz reactiva y rápida.</p>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-10 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} {{ config('app.name') }}. Todos los derechos reservados.
    </footer>
</body>

</html>