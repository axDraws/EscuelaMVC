<?php
// $estudiantes debe ser un arreglo pasado desde el controller
?>

<table class="table table-bordered table-striped text-center align-middle">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Nombre</th>
            <th>Matrícula</th>
            <th>Grupo</th>
            <th>Materias</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($estudiantes)): ?>
            <?php foreach ($estudiantes as $index => $est): ?>
                <tr>
                    <td><?= $index + 1 ?></td>
                    <td><?= htmlspecialchars($est['nombre']) ?></td>
                    <td><?= htmlspecialchars($est['matricula']) ?></td>
                    <td><?= htmlspecialchars($est['grupo']) ?></td>
                    <td><?= htmlspecialchars($est['materias']) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5">No hay estudiantes registrados</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

