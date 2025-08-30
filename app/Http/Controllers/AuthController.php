<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

  public function login(Request $request)
  {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        
        if ($user->rol === 'maestro') {
            return redirect()->route('maestro.dashboard');
        } else {
            return redirect()->route('alumno.dashboard');
        }
    }

    // Redirige de vuelta a la ruta CORRECTA del formulario
    return redirect()->route('login')->withErrors([
        'email' => 'Credenciales inválidas'
    ]);
  }

  public function logout()
{
    Auth::logout();
    return redirect()->route('login'); // Redirige al formulario de login
}
}