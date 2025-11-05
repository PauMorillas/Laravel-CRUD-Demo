<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function getHome()
    {
        return view('home');
    }

    public function registrarUsuario(Request $request)
    {
        // TODO: mover lógica de validación y de negocio
        $datosFormulario = $request->validate([
            'nombre' => 'required|max:65',
            'correo' => 'required|email',
            'contrasenya' => 'required|string|min:6|max:100'
        ], [
            'nombre.required' => 'El campo nombre es obligatorio',
            'correo.required' => 'El campo correo es obligatorio',
            'contrasenya.required' => 'El campo contraseña es obligatorio'
        ]);

        $datosFormularioMapeados = [
            'name' => $datosFormulario['nombre'],
            'email' => $request->correo,
            'password' => bcrypt($datosFormulario['contrasenya']),
        ];

        User::create($datosFormularioMapeados);

        // Lógica para registrar un usuario
        return "Usuario registrado exitosamente";
    }
}
