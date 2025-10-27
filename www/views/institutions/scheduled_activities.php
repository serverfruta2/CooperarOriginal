<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]); // Roles permitidos, adaptá si necesitás

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

require_once '../../models/scheduled_activitiesModel.php';

$cronograma = obtenerCronogramaPorInstitucion($_SESSION['id_institution']);
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
  <div class="col-12 mb-3 d-flex justify-content-between">
      <a href="activities_new.php" class="btn btn-info">volver atras</a>
  </div>
  <div class="container-fluid">
    <h1 class="mt-4 text-center">Cronograma de Cursos</h1>

    <div class="card shadow">
      <div class="card-body">
        <div class="table-responsive">
          <table id="dataTable" class="table table-bordered table-striped">
            <thead class="thead-light">
              <tr>
                <th>Curso</th>
                <th>Turno</th>
                <th>Fecha inicio</th>
                <th>Fecha fin</th>
                <th>Sede</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($cronograma)): ?>
                <?php foreach ($cronograma as $fila): ?>
                  <tr>
                    <td><?= htmlspecialchars($fila['nombre_actividad']) ?></td>
                    <td><?= htmlspecialchars($fila['turno']) ?></td>
                    <td><?= date('d/m/Y',strtotime($fila['start_date'])) ?></td>
                    <td><?= date('d/m/Y',strtotime($fila['end_date'])) ?></td>
                    <td><?= htmlspecialchars($fila['sede'] ?? '-') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="5" class="text-center">No hay cronograma disponible.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts DataTables (misma ruta que usaste antes) -->
<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script>
$(document).ready(function () {
  $('#dataTable').DataTable({
    language: {
      url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
    },
    pageLength: 5
  });
});
</script>

<?php require_once '../include/footer.php'; ?>
