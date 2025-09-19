<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Esta clase es la que Laravel usa para ejecutar la migración.
// Extiende la clase base de Migrations de Laravel.
return new class extends Migration
{
    /**
     * El método `up` se ejecuta cuando corres `php artisan migrate`.
     * Contiene la lógica para crear la tabla y sus columnas.
     */
    public function up(): void
    {
        // Usa la fachada `Schema` para crear una nueva tabla llamada 'users'.
        // El Closure (la función anónima) dentro define la estructura de las columnas.
        Schema::create('users', function (Blueprint $table) {
            
            // Crea una columna 'id' que es una clave primaria autoincrementable.
            $table->id();

            // Crea una columna 'name' de tipo string (VARCHAR) para el nombre del usuario.
            $table->string('name');

            // Crea una columna 'email' de tipo string y le añade una restricción `unique()`.
            // Esto asegura que no pueda haber dos usuarios con el mismo correo electrónico.
            $table->string('email')->unique();

            // Añade una columna 'rol' de tipo string para el rol del usuario.
            $table->string('rol');   

            // Crea una columna `email_verified_at` de tipo timestamp.
            // La opción `nullable()` significa que puede quedar vacía, lo cual es útil 
            // para usuarios que aún no han verificado su correo.
            $table->timestamp('email_verified_at')->nullable();

            // Crea una columna `password` de tipo string para almacenar la contraseña.
            // Laravel automáticamente la encriptará, así que debe ser una cadena larga.
            $table->string('password');

            // Añade una columna `remember_token` que se usa para la funcionalidad
            // de "recuérdame" en el inicio de sesión.
            $table->rememberToken();

            // Un atajo de Laravel que crea automáticamente las columnas `created_at` 
            // y `updated_at`. Estas registran cuándo se creó y se actualizó el registro.
            $table->timestamps();
        });
    }

    /**
     * El método `down` se ejecuta cuando corres `php artisan migrate:rollback`.
     * Su propósito es deshacer los cambios realizados por el método `up`.
     */
    public function down(): void
    {
        // Usa la fachada `Schema` para eliminar la tabla 'users' si existe.
        Schema::dropIfExists('users');
    }
};