<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\AuditoriaService;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Si el login falla
        if (!Auth::attempt($request->only('email', 'password'))) {
            AuditoriaService::security(
                'LOGIN_FALLIDO',
                'warning',
                [
                    'email_intento' => $request->email
                ]
            );

            return back()->withErrors([
                'email' => 'Credenciales incorrectas.'
            ])->withInput();
        }

        // Si el login fue exitoso
        AuditoriaService::log(
            'LOGIN_EXITOSO',
            [
                'email' => $request->email
            ]
        );

        return redirect('/perfil');
    }
}