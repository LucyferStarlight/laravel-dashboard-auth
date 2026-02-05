<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        // Validar método (Laravel ya lo hace por ruta, pero respetamos tu lógica)
        if (!$request->isMethod('post')) {
            return response()->json([
                'success' => false,
                'message' => 'Método no permitido'
            ], 405);
        }

        $user = $request->input('username');
        $pass = $request->input('password');

        if (empty($user) || empty($pass)) {
            return response()->json([
                'success' => false,
                'message' => 'Todos los campos son obligatorios.'
            ], 422);
        }

        // Reutilizamos modelo de Apartado-Salas
        $userModel = new User();
        $authResult = $userModel->authenticate($user, $pass);

        if (!$authResult) {
            return response()->json([
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos.'
            ], 401);
        }

        // Crear sesión (equivalente a Session::create)
        session([
            'user' => $authResult
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Login correcto',
            'user' => $authResult
        ]);
    }

    public function logout(Request $request){
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true
        ]);
    }

}
