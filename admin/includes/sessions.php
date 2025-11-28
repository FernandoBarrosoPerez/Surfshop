<?php
class Sessions{
    public function __construct(){
        if (session_status() === PHP_SESSION_NONE) session_start();
    }

    public function comprobarSesion(){
        return isset($_SESSION['user_id']);
    }

    public function crearSesion($user){
        $_SESSION['user_id'] = $user['id'] ?? $user['id_usuario'] ?? null;
        $_SESSION['user_name'] = $user['nombre'];
        $_SESSION['user_email'] = $user['email'];
        $role = $user['rol'] ?? 'editor';
        $_SESSION['user_role']  = strtolower(trim($role));
    }

    public function cerrarSesion(){
        session_destroy();
    }
}
