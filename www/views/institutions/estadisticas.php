<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
require_once '../../controllers/StatisticsController.php';

// --- Calcular totales ---
$totalPagadoInstitucion = 0;
$totalCursos = !empty($pagosPorCurso) ? count($pagosPorCurso) : 0;

if (!empty($pagosPorCurso)) {
    foreach ($pagosPorCurso as $curso) {
        $totalPagadoInstitucion += $curso['total_pagado_pesos'];
    }
}
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h1 class="h3 text-gray-800">Estadísticas de Pagos por Curso</h1>
        <h5 class="text-muted mb-0">
          <?= htmlspecialchars($institucion['name'] ?? 'Institución sin nombre') ?>
        </h5>
      </div>
      <style>
        .badge-grande {
            font-size: 1.5rem;
            padding: 0.8em 1.2em;
            border-radius: 0.5rem;
            color: #fff;
        }
      </style>
      <div class="text-end">
        <span class="badge bg-success badge-grande me-2">
          <?= $porcentajeInstitucion['porcentaje_total'] ?>% Abonado
        </span>
        <span class="badge bg-primary badge-grande me-2">
          <?= $totalCursos ?> cursos
        </span>
        <span class="badge bg-info badge-grande">
          $<?= number_format($totalPagadoInstitucion, 2, ',', '.') ?> total abonado
        </span>
      </div>
    </div>

    <div class="mb-3 d-flex justify-content-end">
      <a id="btnPrintInstitution" href="#" target="_blank" class="btn btn-sm btn-info">
        <i class="fas fa-print"></i> Imprimir detalles de la institución
      </a>
    </div>


<?php
$turnos = [];
foreach ($pagosPorCurso as $curso) {
    if (!in_array($curso['turno'], $turnos)) {
        $turnos[] = $curso['turno'];
    }
}
sort($turnos);
?>

<div class="row mb-3">
  <div class="col-md-3">
      <select id="filterShift" class="form-control">
          <option value="">Todos los turnos</option>
          <?php foreach ($turnos as $turno): ?>
              <option value="<?= htmlspecialchars($turno) ?>"><?= htmlspecialchars($turno) ?></option>
          <?php endforeach; ?>
      </select>
  </div>
  <div class="col-md-3">
      <input type="date" id="startDate" class="form-control" placeholder="Desde">
  </div>
  <div class="col-md-3">
      <input type="date" id="endDate" class="form-control" placeholder="Hasta">
  </div>
  <div class="col-md-3">
      <button id="filterBtn" class="btn btn-primary">Filtrar</button>
  </div>
</div>

<?php if (!empty($pagosPorCurso)): ?>
<div class="card shadow-sm">
  <div class="card-body">
    <table id="tablaCursos" class="table table-bordered table-striped">
      <thead>
        <tr>
          <th style="display:none;">Fecha inicio</th>
          <th>Curso</th>
          <th>Turno</th>
          <th>Total Inscriptos</th>
          <th>Cuotas Abonadas</th>
          <th>Total Cuotas</th>
          <th>% Abonado</th>
          <th>Total Abonado ($)</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($pagosPorCurso as $curso): ?>
        <tr>
          <td style="display:none;"><?= $curso['start_date'] ?? '' ?></td>
          <td><?= htmlspecialchars($curso['curso']) ?></td>
          <td><?= htmlspecialchars($curso['turno'] ?? '-') ?></td>
          <td><?= $curso['total_inscriptos'] ?></td>
          <td><?= $curso['total_cuotas_pagadas'] ?></td>
          <td><?= $curso['total_cuotas'] ?></td>
          <td><?= $curso['porcentaje_pagado'] ?>%</td>
          <td>$<?= number_format($curso['total_pagado_pesos'], 2, ',', '.') ?></td>
          <td>
            <a href="detalle_curso.php?id=<?= $curso['id_scheduled_activity'] ?>" class="btn btn-sm btn-primary">
              Ver detalle
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php else: ?>
  <div class="alert alert-info">No se encontraron cursos registrados para esta institución.</div>
<?php endif; ?>

  </div>
</div>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables CSS y JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- DataTables CSS y JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
jQuery(document).ready(function($) {
    var table = $('#tablaCursos').DataTable({
        language: {
            url: "https://cdn.datatables.net/plug-ins/1.10.25/i18n/Spanish.json"
        },
        pageLength: 10,
        order: [[1, 'asc']]
    });

    // Filtro personalizado
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var turno = $('#filterShift').val().trim().toLowerCase();
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();

        var rowTurno = (data[2] || '').trim().toLowerCase();
        var rowFecha = data[0];

        var rowFechaDate = rowFecha ? new Date(rowFecha) : null;
        var startDateDate = startDate ? new Date(startDate) : null;
        var endDateDate = endDate ? new Date(endDate) : null;

        if (turno && rowTurno !== turno) return false;
        if (startDateDate && (!rowFechaDate || rowFechaDate < startDateDate)) return false;
        if (endDateDate && (!rowFechaDate || rowFechaDate > endDateDate)) return false;

        return true;
    });

    // Función para actualizar el link del botón de imprimir según filtros
    function updatePrintLink() {
        var turno = $('#filterShift').val();
        var startDate = $('#startDate').val();
        var endDate = $('#endDate').val();

        var url = '../../controllers/ReceiptController.php?action=print_institution&id_institution=<?= $id_institution ?>';

        if (turno) url += '&turno=' + encodeURIComponent(turno);
        if (startDate) url += '&start_date=' + encodeURIComponent(startDate);
        if (endDate) url += '&end_date=' + encodeURIComponent(endDate);

        $('#btnPrintInstitution').attr('href', url);
    }

    // Llamar cada vez que cambien los filtros
    $('#filterShift, #startDate, #endDate').on('change', function() {
        table.draw();
        updatePrintLink();
    });

    // Llamar al presionar el botón de filtrar
    $('#filterBtn').on('click', function(e) {
        e.preventDefault();
        table.draw();
        updatePrintLink();
    });

    // Inicializar el link del botón al cargar la página
    updatePrintLink();
});
</script>


<?php require_once '../include/footer.php'; ?>
