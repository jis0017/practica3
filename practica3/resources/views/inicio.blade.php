
@extends('app.base')

@section('title')
    Inicio
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-200 via-blue-100 to-pink-100 py-10">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-10 max-w-lg w-full flex flex-col items-center border border-blue-200">
        <!-- Imagen de usuario -->
        <div class="w-32 h-32 rounded-full overflow-hidden shadow-lg border-4 border-blue-400 mb-6 bg-gray-100">
            <img src="{{ asset($rutaImagen) }}" alt="Imagen de usuario" class="object-cover w-full h-full">
        </div>
        <!-- Nombre y correo -->
        <h2 class="text-3xl font-extrabold text-gray-800 dark:text-white mb-2">{{ $persona->name }}</h2>
        <p class="text-lg text-gray-500 dark:text-gray-300 mb-6">{{ $persona->email }}</p>
        <!-- Botón de cerrar sesión -->
        <form action="{{ route('logout') }}" method="POST" class="w-full flex justify-center">
            @csrf
            <button type="submit" class="bg-gradient-to-r from-blue-500 via-purple-500 to-pink-500 hover:from-blue-600 hover:via-purple-600 hover:to-pink-600 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition duration-300">
                Cerrar sesión
            </button>
        </form>
    </div>
</div>
@endsection