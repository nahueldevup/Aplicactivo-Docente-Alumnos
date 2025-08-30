<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            // ===== IDENTIFICACIÓN BÁSICA =====
            $table->id();
            $table->string('name'); // Ya viene en Breeze
            $table->string('apellido', 100); // NUEVO
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            
            // ===== CAMPOS ESPECÍFICOS DE NUESTRO SISTEMA =====
            $table->enum('rol', ['maestro', 'alumno'])->default('alumno');
            $table->string('telefono', 20)->nullable();
            $table->string('url_github')->nullable();
            $table->string('url_linkedin')->nullable();
            $table->string('foto_perfil')->nullable(); // Ruta de la foto
            
            // ===== CAMPOS ESPECÍFICOS POR ROL =====
            $table->enum('comision', ['A', 'B', 'C'])->nullable(); // Solo para alumnos
            $table->string('legajo_de_alta', 50)->nullable(); // Solo para maestros
            
            // ===== CAMPOS DEL SISTEMA =====
            $table->boolean('activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
            
            // ===== ÍNDICES =====
            $table->index(['rol', 'activo']);
            $table->index('comision');
            $table->index(['name', 'apellido']);
            $table->index('legajo_de_alta');
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
};