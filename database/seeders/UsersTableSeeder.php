<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Alumnos (20)
        $alumnos = [
            ['name' => 'Juan', 'apellido' => 'Pérez', 'comision' => 'A'],
            ['name' => 'María', 'apellido' => 'Gómez', 'comision' => 'A'],
            ['name' => 'Carlos', 'apellido' => 'López', 'comision' => 'B'],
            ['name' => 'Ana', 'apellido' => 'Martínez', 'comision' => 'B'],
            ['name' => 'Luis', 'apellido' => 'Rodríguez', 'comision' => 'C'],
            ['name' => 'Sofía', 'apellido' => 'Fernández', 'comision' => 'C'],
            ['name' => 'Diego', 'apellido' => 'Silva', 'comision' => 'A'],
            ['name' => 'Lucía', 'apellido' => 'Torres', 'comision' => 'B'],
            ['name' => 'Fernando', 'apellido' => 'Ruiz', 'comision' => 'C'],
            ['name' => 'Valentina', 'apellido' => 'Díaz', 'comision' => 'A'],
            ['name' => 'Miguel', 'apellido' => 'Castro', 'comision' => 'B'],
            ['name' => 'Camila', 'apellido' => 'Vargas', 'comision' => 'C'],
            ['name' => 'Jorge', 'apellido' => 'Jiménez', 'comision' => 'A'],
            ['name' => 'Paula', 'apellido' => 'Núñez', 'comision' => 'B'],
            ['name' => 'Andrés', 'apellido' => 'Morales', 'comision' => 'C'],
            ['name' => 'Carla', 'apellido' => 'Ortega', 'comision' => 'A'],
            ['name' => 'Raúl', 'apellido' => 'Peña', 'comision' => 'B'],
            ['name' => 'Elena', 'apellido' => 'Soto', 'comision' => 'C'],
            ['name' => 'Tomas', 'apellido' => 'Ríos', 'comision' => 'A'],
            ['name' => 'Natalia', 'apellido' => 'Mendoza', 'comision' => 'B'],
        ];

        foreach ($alumnos as $alumno) {
            // Crear email simple y fácil de recordar
            $email = strtolower($alumno['name']) . '@alumno.com';
            
            User::create([
                'name' => $alumno['name'],
                'apellido' => $alumno['apellido'],
                'email' => $email,
                'password' => Hash::make('password'), // Todos usan "password" como contraseña
                'rol' => 'alumno',
                'telefono' => '11' . rand(10000000, 99999999),
                'url_github' => 'https://github.com/' . strtolower($alumno['name'] . $alumno['apellido']),
                'url_linkedin' => 'https://linkedin.com/in/' . strtolower($alumno['name'] . $alumno['apellido']),
                'foto_perfil' => null, // Sin foto por defecto
                'comision' => $alumno['comision'],
                'activo' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Maestros (10)
        $maestros = [
            ['name' => 'Roberto', 'apellido' => 'Alvarez', 'legajo' => 'MA-001'],
            ['name' => 'Claudia', 'apellido' => 'Herrera', 'legajo' => 'MA-002'],
            ['name' => 'Daniel', 'apellido' => 'Paredes', 'legajo' => 'MA-003'],
            ['name' => 'Gabriela', 'apellido' => 'Méndez', 'legajo' => 'MA-004'],
            ['name' => 'Hugo', 'apellido' => 'Cabrera', 'legajo' => 'MA-005'],
            ['name' => 'Silvia', 'apellido' => 'Rojas', 'legajo' => 'MA-006'],
            ['name' => 'Eduardo', 'apellido' => 'Santos', 'legajo' => 'MA-007'],
            ['name' => 'Verónica', 'apellido' => 'Guerrero', 'legajo' => 'MA-008'],
            ['name' => 'Mauricio', 'apellido' => 'Vega', 'legajo' => 'MA-009'],
            ['name' => 'Adriana', 'apellido' => 'Flores', 'legajo' => 'MA-010'],
        ];

        foreach ($maestros as $maestro) {
            // Crear email simple y fácil de recordar
            $email = strtolower($maestro['name']) . '@maestro.com';
            
            User::create([
                'name' => $maestro['name'],
                'apellido' => $maestro['apellido'],
                'email' => $email,
                'password' => Hash::make('password'), // Todos usan "password" como contraseña
                'rol' => 'maestro',
                'telefono' => '11' . rand(10000000, 99999999),
                'url_github' => 'https://github.com/' . strtolower($maestro['name'] . $maestro['apellido']),
                'url_linkedin' => 'https://linkedin.com/in/' . strtolower($maestro['name'] . $maestro['apellido']),
                'foto_perfil' => null, // Sin foto por defecto
                'legajo_de_alta' => $maestro['legajo'],
                'activo' => true,
                'email_verified_at' => now(),
            ]);
        }

        // Crear un admin de prueba con acceso a ambos roles
        User::create([
            'name' => 'Admin',
            'apellido' => 'Sistema',
            'email' => 'admin@admin.com',
            'password' => Hash::make('password'),
            'rol' => 'maestro', // O el rol que prefieras
            'telefono' => '1112345678',
            'url_github' => 'https://github.com/admin',
            'url_linkedin' => 'https://linkedin.com/in/admin',
            'foto_perfil' => null,
            'legajo_de_alta' => 'ADMIN-001',
            'activo' => true,
            'email_verified_at' => now(),
        ]);
    }
}