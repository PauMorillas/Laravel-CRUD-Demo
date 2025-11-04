<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getHome()
    {
        return view('home');
    }

    public function registrarUsuario(Request $request) {
        $datosFormulario = $request->validate([
            'nombre'=> 'required|string|max:65',
            'correo' => 'required|email',
            'contrasenya' => 'required|string|min:6|max:100'
        ]);
        // Lógica para registrar un usuario
        return "Usuario registrado exitosamente";
    }
}
