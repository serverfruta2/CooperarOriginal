<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
require_once '../../controllers/StatisticsController.php';

// Validar parámetro
$id_scheduled_activity = $_GET['id'] ?? null;
if (!$id_scheduled_activity) {
    echo "<div class='alert alert-danger'>Curso no especificado.</div>";
    exit;
}

// Obtener datos
$detalleCurso = getDetalleCurso($id_scheduled_activity);
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
  <div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">
        Detalle del Curso
    </h1>

    <a href="estadisticas.php" class="btn btn-secondary mb-3">← Volver</a>

    <?php if (!empty($detalleCurso)): ?>
      <div class="card shadow-sm">
        <div class="card-body">
          <table id="tablaAlumnos" class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>Alumno</th>
                <th>DNI</th>
                <th>Cuotas Abonadas</th>
                <th>Total Cuotas</th>
                <th>Porcentaje</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
                <?php foreach ($detalleCurso as $alumno): ?>
                    <tr>
                        <td><?= htmlspecialchars($alumno['alumno']) ?></td>
                        <td><?= htmlspecialchars($alumno['dni']) ?></td>
                        <td><?= $alumno['cuotas_pagadas'] ?></td>
                        <td><?= $alumno['total_cuotas'] ?></td>
                        <td><?= $alumno['porcentaje_pagado'] ?>%</td>
                        <td>
                            <a href="../users/student_debts.php?id=<?= $alumno['id_person'] ?>" class="btn btn-sm btn-info">
                                Consultar cuotas
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>

          </table>
        </div>
      </div>
    <?php else: ?>
      <div class="alert alert-info">No se encontraron alumnos en este curso.</div>
    <?php endif; ?>
  </div>
</div>

<script>
$(document).ready(function() {
  $('#tablaAlumnos').DataTable({
    language: {
      url: "//cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
    },
    pageLength: 10,
  });
});
</script>

<?php require_once '../include/footer.php'; ?>
