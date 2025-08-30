<?php

namespace App\Http\Controllers; // Corrección: agregar backslash

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Agregar esta importación
use Illuminate\Support\Facades\Storage; // Agregar esta importación
use App\Models\User; // Agregar esta importación

class AlumnoController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        return view('alumno.dashboard', compact('user')); // Corrección: punto y coma
    }
    
    public function update(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([ // Corrección: usar corchetes en lugar de llaves
            'name' => 'required',
            'apellido' => 'required', // Corrección: nombre correcto del campo
            'telefono' => 'nullable',
            'url_github' => 'nullable|url', // Corrección: sintaxis correcta
            'url_linkedin' => 'nullable|url', // Corrección: sintaxis correcta
            'comision' => 'required|in:A,B,C', // Corrección: nombre y sintaxis correcta
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:12288' // Corrección: sintaxis correcta
        ]); // Corrección: eliminar paréntesis extra
        
        // Preparar datos para actualización
        $data = $request->except('foto_perfil');
        
        // Procesar imagen si se proporciona
        if ($request->hasFile('foto_perfil')) {
            // Eliminar imagen anterior si existe
            if ($user->foto_perfil) {
                Storage::delete('public/' . $user->foto_perfil); // Corrección: sintaxis correcta
            }
            
            // Guardar nueva imagen
            $imagePath = $request->file('foto_perfil')->store('fotos_perfil', 'public');
            $data['foto_perfil'] = $imagePath;
        }
        
        // Actualizar usuario
        $user->update($data);
        
        return back()->with('success', 'Perfil actualizado!'); // Corrección: comilla simple
    }
}