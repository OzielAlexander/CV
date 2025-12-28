<?php
// services/SessionManager.php

class SessionManager
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($userData)
    {
        self::start();

        // ⭐️ CORRECCIÓN: Guardamos nombres y apellidos por separado
        $_SESSION['user'] = [
            'id_personal' => $userData->id_personal ?? null,
            'nombres' => $userData->nombres ?? '',
            'apellido_paterno' => $userData->apellido_paterno ?? '',
            'apellido_materno' => $userData->apellido_materno ?? '',
            
            // ⭐️ NUEVO: Agregar número de empleado
            'num_empleado' => $userData->num_empleado ?? '',
            
            // Mantenemos el nombre completo por compatibilidad con otros módulos
            'nombre' => trim(($userData->nombres ?? '') . ' ' . ($userData->apellido_paterno ?? '')),
            
            'correo' => $userData->correo ?? '',
            'rol_id' => $userData->rol_id ?? null,
            'rol' => $userData->nombre_rol ?? '',
            'id_region' => $userData->id_region ?? null
        ];
    }

    public static function logout()
    {
        self::start();
        session_unset();
        session_destroy();
    }

    public static function isLoggedIn()
    {
        self::start();
        return isset($_SESSION['user']);
    }

    public static function getUser()
    {
        self::start();
        $raw = $_SESSION['user'] ?? null;

        // SI ES OBJETO → CONVERTIR A ARRAY
        if (is_object($raw)) {
            return (array) $raw;
        }

        // SI ES ARRAY → DEVOLVER
        if (is_array($raw)) {
            return $raw;
        }

        return null;
    }

    public static function getRole()
    {
        self::start();
        return $_SESSION['user']['rol_id'] ?? null;
    }

    public static function requireRole($roles)
    {
        self::start();
        if (!self::isLoggedIn() || !in_array(self::getRole(), (array)$roles)) {
            header('Location: login.php');
            exit;
        }
    }

    // ⭐️ NUEVO: Método para obtener el número de empleado
    public static function getNumEmpleado()
    {
        self::start();
        return $_SESSION['user']['num_empleado'] ?? null;
    }
}