<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    /**
     * Muestra el formulario de registro.
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Maneja la lógica de registro de un nuevo usuario.
     */
    public function register(Request $request)
    {
        // Validamos los datos de entrada del formulario.
        $validator = Validator::make($request->all(), [
            'name' => ['required', 'string', 'max:255', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Si la validación falla, devolvemos un error JSON.
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Creamos el nuevo usuario.
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            // Esta es la línea crucial: encriptamos la contraseña con Hash::make().
            'password' => Hash::make($request->password), 
        ]);

        // Devolvemos una respuesta JSON de éxito.
        return response()->json([
            'success' => '¡Tu cuenta ha sido creada con éxito! Ahora puedes iniciar sesión.',
            'redirect' => route('login.form')
        ], 201);
    }
}
