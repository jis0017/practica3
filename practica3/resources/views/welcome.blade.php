@extends('app.base')
@section('title')
    Welcome
@endsection
@section('content')

<div class="flex min-h-screen w-full items-center justify-center bg-gradient-to-br from-purple-100 via-blue-100 to-pink-100 py-10">
  <!-- Login component -->
  <div class="flex shadow-2xl rounded-xl overflow-hidden">
    <!-- Login form -->
    <div class="flex flex-col justify-center bg-white px-10 py-12" style="width: 24rem; height: 32rem;">
      <!-- Heading -->
      <div class="mb-8 text-center">
        <h1 class="text-2xl font-bold text-gray-700">Welcome back</h1>
        <small class="text-gray-400">Welcome back! Please enter your details</small>
      </div>
      <!-- Form -->
      <form  method="POST" action="{{route('acceso')}}" ,  class="space-y-6">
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

 @if(session('error'))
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
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
          <input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" class="block w-full rounded-md border border-gray-300 focus:border-purple-700 focus:ring-2 focus:ring-purple-200 py-2 px-3 text-gray-700 transition duration-200" />
          @error('email')
        <div class="text-red-500">{{ $message }}</div>
    @enderror
        </div>
        <div>
          <label class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
          <input type="password" name="password" placeholder="*****" class="block w-full rounded-md border border-gray-300 focus:border-purple-700 focus:ring-2 focus:ring-purple-200 py-2 px-3 text-gray-700 transition duration-200" />
        @error('password')
        <div class="text-red-500">{{ $message }}</div>
    @enderror
        </div>
        <div>
          <button type="submit" class="w-full py-3 px-6 rounded-md bg-purple-600 hover:bg-purple-700 text-white font-bold shadow-md transition duration-300">
            Iniciar Sesión
          </button>
        </div>
      </form>
      <div class="mt-6 text-center">
        <span class="text-sm text-gray-500">¿No eres miembro?</span>
        <a href="{{ route('registro') }}" class="ml-2 text-blue-500 hover:text-blue-700 font-semibold transition">Regístrate</a>
      </div>
    </div>
    <!-- Login banner -->
    <div class="flex flex-col items-center justify-center bg-gradient-to-tr from-blue-200 via-purple-200 to-pink-200" style="width: 24rem; height: 32rem;">
      <img class="w-40 h-40 rounded-full shadow-lg mb-8 object-cover" src="https://i.pinimg.com/736x/72/ea/d9/72ead97571b5b0c41407464ad61e2423.jpg" alt="Login Banner">
      <div class="text-center">
        <p class="text-lg text-gray-700 font-semibold mb-2">¡Únete a nuestra comunidad!</p>
        <a href="{{ route('registro') }}" class="inline-block px-6 py-2 rounded-md bg-blue-500 hover:bg-blue-600 text-white font-bold shadow transition duration-300">
          Registrar
        </a>
      </div>
    </div>
  </div>
</div>
@endsection