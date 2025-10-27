<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
require_once '../../models/ActivityModel.php';
require_once __DIR__ . '/../../config/config.php'; // Para acceder a la función conectar()
require_once __DIR__ . '/../../models/ShiftModel.php'; // Para acceder a get_active_shifts()
require_once '../../models/annexModel.php';
$db = conectar();

$modeloActividad = new ActivityModel();
$actividades = $modeloActividad->obtenerActividadesPorInstitucion($_SESSION['id_institution']);

$turnos_disponibles = get_active_shifts($db, $_SESSION['id_institution']);

$sedes = obtenerAnexosPorInstitucion($_SESSION['id_institution']);
// Para editar: si viene POST con id, traemos datos para llenar el modal
$actividadEditar = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $idEditar = (int)$_POST['id'];
    $actividadEditar = $modeloActividad->getById($idEditar);
}
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
  <div class="container-fluid">

    <!-- Page Heading -->
<!-- Page Heading -->
<div class="row">
  <div class="col-12 mb-3 d-flex justify-content-between">
    <button id="btnNuevaActividad" class="btn btn-primary" data-toggle="modal" data-target="#modalActividad">
      Nuevo curso
    </button>
    <a href="scheduled_activities.php" class="btn btn-info">Ver cronograma de cursos</a>
  </div>
</div>
      <div class="col-lg-12 mb-4">
        <h2 class="h4 mb-3 text-gray-800 text-center">Cursos registrados</h2>
        <div class="card shadow">
          <div class="card-body">
            <div class="table-responsive">
              <table id="dataTable" class="table table-bordered table-striped">
                <thead class="thead-light">
                  <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($actividades)): ?>
                    <?php foreach ($actividades as $actividad): ?>
                      <?php
                        $id = htmlspecialchars($actividad['id_activity']);
                        $estado = (int)$actividad['status'];
                      ?>
                      <tr>
                        <td><?= htmlspecialchars($actividad['name']) ?></td>
                        <td><?= htmlspecialchars($actividad['description']) ?></td>
                        <td class="text-center">
                          <?php if ($estado === 1): ?>
                            <span class="btn btn-success btn-sm">Activo</span>
                          <?php else: ?>
                            <span class="btn btn-danger btn-sm">Inactivo</span>
                          <?php endif; ?>
                        </td>
                        <td class="text-center align-middle">
                          <button
                            class="btn btn-primary btn-sm btnEditarActividad"
                            data-id="<?= $id ?>"
                            data-name="<?= htmlspecialchars($actividad['name'], ENT_QUOTES) ?>"
                            data-description="<?= htmlspecialchars($actividad['description'], ENT_QUOTES) ?>"
                            title="Modificar curso"
                            >
                            <i class="fas fa-pencil-alt"></i>
                          </button>

                          <?php if ($estado === 0): ?>
                              <form method="POST" action="../../controllers/activityController.php?action=toggleActivityStatus" style="display:inline;" onsubmit="return confirm('¿Deseas activar esta actividad?');">
                                  <input type="hidden" name="id" value="<?= $id ?>">
                                  <input type="hidden" name="status" value="1"> <button type="submit" class="btn btn-success btn-sm" title="Activar Curso">
                                      <i class="fas fa-check-circle"></i>
                                  </button>
                              </form>
                          <?php else: ?>
                              <form method="POST" action="../../controllers/activityController.php?action=toggleActivityStatus" style="display:inline;" onsubmit="return confirm('¿Deseas desactivar esta actividad? Ten en cuenta que esto podría afectar programas activos.');">
                                  <input type="hidden" name="id" value="<?= $id ?>">
                                  <input type="hidden" name="status" value="0"> <button type="submit" class="btn btn-danger btn-sm" title="Desactivar Curso">
                                      <i class="fas fa-times-circle"></i>
                                  </button>
                              </form>
                          <?php endif; ?>

                          <?php if ($estado === 1): ?> <button
                                  type="button"
                                  class="btn btn-info btn-sm programar-actividad-btn"
                                  data-id="<?= $id ?>"
                                  title="Programar Curso (añadir cronograma)"
                              >
                                  <i class="fas fa-calendar-plus"></i>
                              </button>
                          <?php endif; ?>

                          <form method="POST" action="../../controllers/activityController.php?action=delete" style="display:inline;" onsubmit="return confirm('¿Deseás eliminar esta actividad?');">
                              <input type="hidden" name="id" value="<?= $id ?>">
                              <button type="submit" class="btn btn-danger btn-sm" title="Eliminar Curso">
                                <i class="fas fa-trash-alt"></i>
                              </button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="4" class="text-center">No hay cursos registrados.</td></tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<div class="modal fade" id="modalActividad" tabindex="-1" role="dialog" aria-labelledby="modalActividadLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formActividad" method="POST" action="../../controllers/activityController.php?action=store" novalidate>
      <input type="hidden" name="action" id="action" value="store"> <input type="hidden" name="id" id="actividadId" value="">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalActividadLabel">Registrar Nueva Actividad</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <input type="text" name="name" id="actividadNombre" class="form-control" maxlength="100" placeholder="Nombre de la actividad" required>
            <div class="invalid-feedback">El nombre es obligatorio.</div>
          </div>
          <div class="mb-3">
            <textarea name="description" id="actividadDescripcion" class="form-control" placeholder="Descripción (opcional)"></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" id="btnGuardarModal">Guardar</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- modal para cronograma-->

<div class="modal fade" id="modalActivarActividad" tabindex="-1" role="dialog" aria-labelledby="modalActivarLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formActivarActividad" method="POST" action="../../controllers/activityController.php?action=scheduleActivity" onsubmit="return validarTurnosModal() && validarValor();">
      <input type="hidden" name="id_activity" id="modalIdActividad">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalActivarLabel">Programar Actividad</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div class="form-group">
            <label for="modalFechaInicio">Fecha de inicio:</label>
            <input type="date" class="form-control" name="start_date" id="modalFechaInicio" required>
          </div>

          <div class="form-group">
            <label for="modalFechaFin">Fecha de fin:</label>
            <input type="date" class="form-control" name="end_date" id="modalFechaFin" required>
          </div>

          <label>Turnos:</label>
          <div class="mb-3">
            <?php if (!empty($turnos_disponibles)): ?>
              <?php foreach ($turnos_disponibles as $turno): ?>
                <div class="form-check">
                  <input
                    type="checkbox"
                    class="form-check-input"
                    name="turnos[]"
                    value="<?= htmlspecialchars($turno['id_shift']) ?>"
                    id="modalTurno<?= htmlspecialchars($turno['id_shift']) ?>"
                    >
                    <label class="form-check-label" for="modalTurno<?= htmlspecialchars($turno['id_shift']) ?>">
                      <?= htmlspecialchars($turno['detail']) ?>
                    </label>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p class="text-muted">No hay turnos activos registrados para esta institución o globalmente.</p>
            <?php endif; ?>
          </div>
          <div class="form-group">
              <label for="id_sede">Sede</label>
              <select name="id_sede" id="id_sede" class="form-control">
                  <option value="" disabled selected>-- Seleccione una sede --</option>
                  <?php foreach($sedes as $sede): ?>
                      <option value="<?= $sede['id_annex'] ?>"><?= htmlspecialchars($sede['name']) ?></option>
                  <?php endforeach; ?>
              </select>
          </div>
          <div class="form-group">
            <input type="hidden" step="0.01" class="form-control" name="value" id="modalValor" required min="0" max="99999999.99">
          </div>
        </div>
        
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Confirmar Programación</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script>
  $(document).ready(function () {
    // Inicializar DataTable
    $('#dataTable').DataTable({
      language: {
        url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
      },
      pageLength: 5
    });

  // Eliminar el manejador de clic del antiguo '.activar-btn' si todavía existe,
  // ya que ese botón ahora se maneja con un submit de formulario para el estado.
  // $(document).off('click', '.activar-btn');

  // NUEVO: Manejador para el botón 'Programar Actividad'
  $(document).on('click', '.programar-actividad-btn', function () {
    const idActividad = $(this).data('id');
    $('#modalIdActividad').val(idActividad); // Pasa el ID de la actividad al modal

    // Establece la acción del formulario del modal para la nueva acción de programación
    $('#formActivarActividad').attr('action', '../../controllers/activityController.php?action=scheduleActivity');

    // Reinicia los campos del formulario del modal (fechas, turnos, sede, valor)
    $('#modalFechaInicio').val('');
    $('#modalFechaFin').val('');
    $('input[name="turnos[]"]').prop('checked', false);
    $('#id_sede').val(''); // O deja en blanco si quieres que el usuario siempre seleccione
    $('#modalValor').val('0.00'); // Valor por defecto

    // Muestra el modal
    $('#modalActivarActividad').modal('show');
  });

  // Validar que al menos un turno esté seleccionado
  function validarTurnosModal() {
    const checkboxes = document.querySelectorAll('#formActivarActividad input[name="turnos[]"]');
    const algunoMarcado = Array.from(checkboxes).some(cb => cb.checked);
    if (!algunoMarcado) {
      alert('Debés seleccionar al menos un turno.');
      return false;
    }
    return true;
  }

  $('#btnNuevaActividad').on('click', function() {
    $('#modalActividadLabel').text('Registrar Nueva Actividad');
    $('#formActividad').attr('action', '../../controllers/activityController.php?action=store');
    $('#actividadId').val('');
    $('#actividadNombre').val('');
    $('#actividadDescripcion').val('');
    $('#formActividad').removeClass('was-validated');
    $('#modalActividad').modal('show');
  });

  // Abrir modal para editar actividad
  $('.btnEditarActividad').on('click', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const description = $(this).data('description');

    $('#modalActividadLabel').text('Editar Actividad');
    $('#formActividad').attr('action', '../../controllers/activityController.php?action=update');
    $('#actividadId').val(id);
    $('#actividadNombre').val(name);
    $('#actividadDescripcion').val(description);
    $('#formActividad').removeClass('was-validated');
    $('#modalActividad').modal('show');
  });

  // Validación Bootstrap del formulario
  $('#formActividad').on('submit', function(event) {
    if (this.checkValidity() === false) {
      event.preventDefault();
      event.stopPropagation();
    }
    $(this).addClass('was-validated');
  });
});
</script>
<script>
function validarValor() {
  const input = document.getElementById('modalValor');
  const value = parseFloat(input.value);

  if (isNaN(value) || value < 0 || value > 99999999.99) {
    alert("El valor de la actividad debe ser mayor o igual a 0 y no superar 99999999.99");
    input.focus();
    return false;
  }
  return true;
}
</script>

<?php require_once '../include/footer.php'; ?>