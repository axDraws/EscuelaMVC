<?php
require_once __DIR__ . '/../model/Estudiante.php';

class EstudianteController {
    private $modelo;

    public function __construct() {
        $this->modelo = new Estudiante();
    }

    public function agregarEstudiante($postData) {
        if (!empty($postData['nombre']) && !empty($postData['matricula'])) {
            $this->modelo->guardar(
                $postData['nombre'],
                $postData['matricula'],
                $postData['grupo'] ?? '',
                $postData['materias'] ?? ''
            );
        }
    }

    public function listarEstudiantes() {
        return $this->modelo->obtenerTodos();
    }
}

