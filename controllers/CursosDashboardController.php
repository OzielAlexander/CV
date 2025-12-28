<?php
// controllers/CursosDashboardController.php

require_once __DIR__ . '/../models/CursosModel.php';
require_once __DIR__ . '/../services/SessionManager.php';

class CursosDashboardController
{
    private $cursosModel;

    public function __construct()
    {
        // Aseguramos que la sesión esté iniciada 
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->cursosModel = new CursosModel();
    }

    /**
     * Obtiene los cursos asignados al usuario logueado.
     * @return array
     */
    private function getCursosAsignados()
    {
        $user = SessionManager::getUser();
        $id_personal = $user['id_personal'] ?? 0;

        if ($id_personal == 0) {
            return [];
        }

        return $this->cursosModel->getCursosByPersonalId($id_personal);
    }

    /**
     * Prepara y muestra la vista del Dashboard (ya sea Perito o Bodega).
     * @param string $role Nombre del rol ('perito' o 'bodega').
     */
    public function index($role)
    {
        $cursos_asignados = $this->getCursosAsignados();
        
        // El nombre de usuario se define aquí para el header/sidebar
        $user = SessionManager::getUser();
        $nombre_usuario = ($user['nombres'] ?? '') . ' ' . ($user['apellido_paterno'] ?? '');
        $rol_usuario = $user['rol'] ?? 'Invitado';

        // Dependiendo del rol, incluimos la vista de Dashboard específica
        if ($role === 'perito') {
            // Pasamos $cursos_asignados y $nombre_usuario a la vista
            require __DIR__ . '/../views/dashboard/perito_dashboard.php';
        } elseif ($role === 'bodega') {
            // Pasamos $cursos_asignados y $nombre_usuario a la vista
            require __DIR__ . '/../views/dashboard/bodega_dashboard.php';
        } else {
            // Manejo de error o redirección si no es un rol válido
            header('Location: index.php?controller=login');
            exit;
        }
    }
}