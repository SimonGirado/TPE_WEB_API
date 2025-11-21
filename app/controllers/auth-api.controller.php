<?php
require_once 'app/models/user.model.php';

require_once 'app/libs/jwt/jwt.php';

class AuthApiController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }
    public function login($request, $response) {
    // Buscar el header Authorization directamente
    $authorization = $_SERVER['HTTP_AUTHORIZATION'] ?? null;

    if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
        $authorization = $_SERVER['HTTP_AUTHORIZATION'];
    } elseif (function_exists('apache_request_headers')) {
        $headers = apache_request_headers();
        if (isset($headers['Authorization'])) {
            $authorization = $headers['Authorization'];
        }
    }

    if (!$authorization) {
        header("WWW-Authenticate: Basic realm='Get a token'");
        return $response->json("No se recibió encabezado Authorization", 401);
    }

    // Chequear que el encabezado sea 'Basic base64(user:pass)'
    $auth = explode(' ', $authorization);
    if (count($auth) != 2 || $auth[0] !== 'Basic') {
        header("WWW-Authenticate: Basic realm='Get a token'");
        return $response->json("Formato de encabezado incorrecto", 401);
    }

    $decoded = base64_decode($auth[1]); // "user:pass"
    $user_pass = explode(':', $decoded);

    if (count($user_pass) != 2) {
        return $response->json("Credenciales mal formateadas", 401);
    }

    $user = $user_pass[0];
    $password = $user_pass[1];

    // Buscar el usuario en la DB
    $userFromDB = $this->userModel->getUserByEmail($user);

    if (!$userFromDB || !password_verify($password, $userFromDB->password)) {
        return $response->json("Usuario o contraseña incorrecta", 401);
    }

    // Crear el token
    $payload = [
        'sub' => $userFromDB->id,
        'usuario' => $userFromDB->email,
        'exp' => time() + 3600
    ];

    return $response->json(createJWT($payload));
}
}
    /*public function login($request, $response) {
        // Leer el ecabezado Authorization
        $authorization = $request->authorization;

        // Chequear que el encabezado sea 'Basic base64(user:pass)'
        $auth = explode(' ', $authorization);
        if (count($auth) != 2 || $auth[0] !== 'Basic') {
            // Si no es correcto, devolver error 401 Unauthorized
            header("WWW-Authenticate: Basic realm='Get a token'");
            return $response->json("Autenticación no valida", 401);
        }

        $auth = base64_decode($auth[1]); // "user:pass"
        $user_pass = explode(":", $auth);
        if (count($user_pass) != 2) {
            // Si no es correcto, devolver error 401 Unauthorized
            return $response->json("Autenticación no valida", 401);
        }

        $user = $user_pass[0];
        $password = $user_pass[1];
        // Buscar el usuario en la DB
        $userFromDB = $this->userModel->getUserByEmail($user);
        
        // verificar la contreaseña con la de la base (hasheada)
        if(!$userFromDB || !password_verify($password, $userFromDB->password)) {
            return $response->json("Usuario o contraseña incorrecta", 401);
        }

        // Si todo está bien, devolvemos un token
        $payload = [
            'sub' => $userFromDB->id,
            'usuario' => $userFromDB->email,
            'exp' => time() + 3600 // Expira en 1 hora
        ];

        return $response->json(createJWT($payload));
    }

}*/