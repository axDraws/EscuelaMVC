<?php
require_once 'controller/EstudianteController.php';

$controlador = new EstudianteController();

// Si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controlador->agregarEstudiante($_POST);
}

$estudiantes = $controlador->listarEstudiantes();
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Formulario y Tabla MVC</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <h1 class="text-center mb-4">Registro de Estudiantes</h1>

  <!-- Formulario -->
  <div class="card shadow-sm mb-5">
    <div class="card-body">
      <h5 class="card-title mb-4">Formulario</h5>
      <form method="post" action="">
        <div class="mb-3">
          <label for="nombre" class="form-label">Nombre</label>
          <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingresa tu nombre" required>
        </div>
        <div class="mb-3">
          <label for="matricula" class="form-label">Matrícula</label>
          <input type="text" class="form-control" id="matricula" name="matricula" placeholder="Ingresa tu matrícula" required>
        </div>
        <div class="mb-3">
          <label for="grupo" class="form-label">Grupo</label>
          <input type="text" class="form-control" id="grupo" name="grupo" placeholder="Ej: 7A, 8B">
        </div>
        <div class="mb-3">
          <label for="materias" class="form-label">Materias</label>
          <input type="text" class="form-control" id="materias" name="materias" placeholder="Ej: Matemáticas, Física">
        </div>
        <button type="submit" class="btn btn-primary">Guardar</button>
      </form>
    </div>
  </div>

  <!-- Tabla -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title mb-4">Listado de Estudiantes</h5>
      <div class="table-responsive">
        <?php include 'view/listado.php'; ?>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

