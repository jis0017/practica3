@extends('app.base')

@section('title')
    Registrarte
@endsection

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 dark:bg-gray-900 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white dark:bg-gray-800 rounded-xl shadow-xl p-8">
        
        <!-- Imagen de perfil -->
        <div class="flex justify-center">
            <div class="w-24 h-24 rounded-full overflow-hidden shadow-md bg-gray-200 dark:bg-gray-700">
                <img src="https://i.pinimg.com/736x/33/8d/c8/338dc8a6c156e2e1579890337b255275.jpg" alt="Imagen de usuario" class="object-cover w-full h-full">
            </div>
        </div>

        <!-- Título -->
        <h2 class="mt-6 text-center text-2xl font-bold text-gray-800 dark:text-white">
            Crear una cuenta
        </h2>

        <!-- Formulario de registro -->
        <form action="{{ route('hacer-registro') }}" method="POST" enctype="multipart/form-data" class="mt-8 space-y-6">
            @csrf
            @if(session('creado'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: "¡Usuario creado!",
            text: "Tu cuenta ha sido registrada exitosamente.",
            icon: "success",
            confirmButtonColor: "#716add",
            background: "#fff url(/images/trees.png)",
            backdrop: `
                rgba(0,0,123,0.4)
                url("/images/nyan-cat.gif")
                left top
                no-repeat
            `
        });
    });
</script>
@endif
            <div class="space-y-4">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Nombre de usuario</label>
                    <input type="text" id="name" name="name" required class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500">
                    @error('name')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Email</label>
                    <input type="email" id="email" name="email" required class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500">
                    @error('email')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Contraseña</label>
                    <input type="password" id="password" name="password" required class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500">
                    @error('password')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Confirmar contraseña</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required class="mt-1 block w-full px-4 py-2 rounded-md bg-gray-50 dark:bg-gray-900 border border-gray-300 dark:border-gray-700 text-gray-900 dark:text-gray-200 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label for="avatar" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Foto de perfil (opcional)</label>
                    <input type="file" id="avatar" name="img" class="mt-1 block w-full text-sm text-gray-700 dark:text-gray-400 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-md cursor-pointer focus:outline-none">
                @error('img')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div>
                <button type="submit" class="w-full flex justify-center py-3 px-6 border border-transparent rounded-md shadow-md text-white bg-blue-600 hover:bg-blue-700 transition duration-300 font-semibold">
                    Registrarse
                </button>
            </div>
        </form>

        <!-- Enlace de login -->
        <div class="text-center mt-4">
            <p class="text-sm text-gray-600 dark:text-gray-300">
                ¿Ya tienes una cuenta?
                <a href="{{ route('registro') }}" class="text-blue-500 hover:text-blue-600 font-medium">Inicia sesión</a>
            </p>
        </div>
    </div>
</div>
@endsection
