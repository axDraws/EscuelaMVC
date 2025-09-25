<?php
class Estudiante {
    private $archivo = 'estudiantes.json'; // guardamos los registros en JSON por simplicidad

    public function obtenerTodos() {
        if (!file_exists($this->archivo)) {
            return [];
        }
        $datos = file_get_contents($this->archivo);
        return json_decode($datos, true);
    }

    public function guardar($nombre, $matricula, $grupo, $materias) {
        $estudiantes = $this->obtenerTodos();

        $estudiantes[] = [
            'nombre' => $nombre,
            'matricula' => $matricula,
            'grupo' => $grupo,
            'materias' => $materias
        ];

        file_put_contents($this->archivo, json_encode($estudiantes, JSON_PRETTY_PRINT));
    }
}

