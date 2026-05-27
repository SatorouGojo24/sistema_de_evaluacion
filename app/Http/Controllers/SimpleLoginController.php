<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SimpleLoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.simple-login');
    }

    public function loginByName(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Busca el usuario. Si no lo encuentra, lo crea con un email único
        $user = User::firstOrCreate(
            ['name' => $validatedData['name']],
            [
                'email' => str_replace(' ', '', strtolower($validatedData['name'])) . '@student.com',
                'password' => '', // La contraseña puede estar vacía o ser un valor por defecto
                'role' => 'student',
            ]
        );

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('login')->with('status', 'Has cerrado sesión.');
    }
}