<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'apellido' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'rol' => 'required|in:maestro,alumno',
            'telefono' => 'nullable',
            'url_github' => 'nullable|url',
            'url_linkedin' => 'nullable|url',
            'comision' => 'required_if:rol,alumno|in:A,B,C',
            'legajo_de_alta' => 'required_if:rol,maestro'
        ]);

        $data['password'] = Hash::make($data['password']);

        // Limpiar campos según rol
        if ($data['rol'] === 'alumno') {
            $data['legajo_de_alta'] = null;
        } else {
            $data['comision'] = null;
        }

        User::create($data);

        return redirect()->route('login')->with('success', 'Registro exitoso!');
    }
}