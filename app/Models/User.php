<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class User
{
    /**
     * Autentica un usuario por username y contraseña
     *
     * @param string $username
     * @param string $password
     * @return array|false
     */
    public function authenticate(string $username, string $password)
    {
        $user = DB::selectOne(
            '
            SELECT id, username, email, password, role
            FROM users
            WHERE username = :username
            LIMIT 1
            ',
            ['username' => $username]
        );

        // Si no existe el usuario
        if (!$user) {
            return false;
        }

        // DB::selectOne devuelve stdClass → lo convertimos a array
        $user = (array) $user;

        // Verificar contraseña
        if (!password_verify($password, $user['password'])) {
            return false;
        }

        // Nunca devolver la contraseña
        unset($user['password']);

        return $user;
    }
}
