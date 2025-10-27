<?php
require_once '../include/session_check.php';
// Asumiendo que el rol de Superadmin tiene id_role = 1
verificarAcceso([1]);

require_once '../include/header.php';
require_once '../include/sidebar_admin.php'; // Asegúrate que esta sidebar tiene el enlace para superadmin

require_once __DIR__ . '/../../config/config.php'; // o donde tengas la conexión
require_once __DIR__ . '/../../models/ShiftModel.php'; // Funciones para la gestión de turnos
require_once __DIR__ . '/../../models/InstitutionsModel.php'; // Funciones para obtener instituciones

$db = conectar(); // Obtiene la conexión PDO

// Obtener todos los turnos para mostrarlos en la tabla
$shifts = get_all_shifts($db);

// Obtener todas las instituciones para el selector en el modal
$institutions = get_all_institutions($db);

// Para precargar el modal en caso de edición si se redirige con un ID (menos común en CRUD modernos con JS)
// Generalmente la carga del modal para editar se hace 100% con JS.
$shiftToEdit = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_edit'])) {
    $idEdit = (int)$_POST['id_edit'];
    $shiftToEdit = get_shift_by_id($db, $idEdit);
}
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
  <div class="container-fluid">

    <div class="row">
      <div class="col-12 mb-3 d-flex justify-content-between">
        <button id="btnNewShift" class="btn btn-primary" data-toggle="modal" data-target="#modalShift">
        Nuevo Turno
        </button>
      </div>

      <div class="col-lg-12 mb-4">
        <h1 class="mt-4 text-center">Gestión de Turnos</h1>
        <div class="card shadow">
          <div class="card-body">
            <div class="table-responsive">
              <table id="dataTable" class="table table-bordered table-striped">
                <thead class="thead-light">
                  <tr>
                    <th>ID</th>
                    <th>Detalle</th>
                    <th>Institución</th>
                    <th>Estado</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($shifts)): ?>
                    <?php foreach ($shifts as $shift): ?>
                      <?php
                        $id = htmlspecialchars($shift['id_shift']);
                        $detail = htmlspecialchars($shift['detail']);
                        $status = (int)$shift['status'];
                        //$id_institution_val = $shift['id_institution'];
                        $institution_name = htmlspecialchars($shift['institution_name'] ?? 'Global (Sin institución)');
                      ?>
                      <tr>
                        <td><?= $id ?></td>
                        <td><?= $detail ?></td>
                        <td><?= $institution_name ?></td>
                        <td class="text-center">
                          <?php if ($status === 1): ?>
                            <span class="btn btn-success btn-sm">Activo</span>
                          <?php else: ?>
                            <span class="btn btn-danger btn-sm">Inactivo</span>
                          <?php endif; ?>
                        </td>
                        <td class="text-center align-middle">
                          <button
                            class="btn btn-primary btn-sm btnEditShift"
                            data-id="<?= $id ?>"
                            data-detail="<?= htmlspecialchars($shift['detail'], ENT_QUOTES) ?>"
                            data-status="<?= $status ?>"
                            data-id-institution="<?= htmlspecialchars($id_institution_val ?? '', ENT_QUOTES) ?>"
                            title="Modificar Turno"
                            >
                            <i class="fas fa-pencil-alt"></i>
                          </button>

                          <form method="POST" action="../../controllers/shiftController.php?action=delete" style="display:inline;" onsubmit="return confirm('¿Deseas eliminar este turno? Ten en cuenta que esto puede afectar la integridad de los datos si está siendo usado.');">
                              <input type="hidden" name="id" value="<?= $id ?>">
                              <button type="submit" class="btn btn-danger btn-sm" title="Eliminar Turno">
                                <i class="fas fa-trash-alt"></i>
                              </button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="5" class="text-center">No hay turnos registrados.</td></tr>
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

<div class="modal fade" id="modalShift" tabindex="-1" role="dialog" aria-labelledby="modalShiftLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formShift" method="POST" action="../../controllers/shiftController.php" novalidate>
      <input type="hidden" name="action" id="action" value="store"> <input type="hidden" name="id" id="shiftId" value="">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalShiftLabel">Registrar Nuevo Turno</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group mb-3">
            <label for="shiftDetail">Detalle del Turno:</label>
            <input type="text" name="detail" id="shiftDetail" class="form-control" maxlength="50" placeholder="Ej: Mañana, Tarde, Vespertino" required>
            <div class="invalid-feedback">El detalle del turno es obligatorio.</div>
          </div>

          <div class="form-group mb-3">
            <label for="shiftInstitution">Asignar a Institución:</label>
            <select name="id_institution" id="shiftInstitution" class="form-control">
              <option value="">Global (Sin institución)</option> <?php foreach ($institutions as $inst): ?>
                <option value="<?= htmlspecialchars($inst['id_institution']) ?>">
                  <?= htmlspecialchars($inst['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group mb-3" id="statusRadioGroup">
            <label>Estado:</label><br>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="status" id="statusActive" value="1" checked>
              <label class="form-check-label" for="statusActive">Activo</label>
            </div>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="status" id="statusInactive" value="0">
              <label class="form-check-label" for="statusInactive">Inactivo</label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" id="btnSaveShift">Guardar</button>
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
    pageLength: 5,
    order: [[0, 'asc']] // Ordenar por ID por defecto
  });

  // Manejador para el botón "Nuevo Turno"
  $('#btnNewShift').on('click', function() {
    $('#modalShiftLabel').text('Registrar Nuevo Turno');
    $('#formShift').attr('action', '../../controllers/shiftController.php?action=store');
    $('#shiftId').val(''); // Limpiar ID
    $('#shiftDetail').val(''); // Limpiar detalle
    $('#shiftInstitution').val(''); // Seleccionar opción "Global"
    $('#statusActive').prop('checked', true); // Estado por defecto activo
    $('#statusRadioGroup').hide(); // Ocultar opciones de estado al crear
    $('#formShift').removeClass('was-validated'); // Limpiar validación
  });

  // Manejador para los botones "Editar Turno"
  $(document).on('click', '.btnEditShift', function() {
    const id = $(this).data('id');
    const detail = $(this).data('detail');
    const status = $(this).data('status');
    const idInstitution = $(this).data('id-institution'); // Podría ser null o vacío

    $('#modalShiftLabel').text('Editar Turno');
    $('#formShift').attr('action', '../../controllers/shiftController.php?action=update');
    $('#shiftId').val(id);
    $('#shiftDetail').val(detail);
    
    // Seleccionar la institución correcta o 'Global'
    if (idInstitution) {
        $('#shiftInstitution').val(idInstitution);
    } else {
        $('#shiftInstitution').val(''); // Vacío para 'Global (Sin institución)'
    }

    // Establecer el estado correcto (activo/inactivo)
    if (status === 1) {
      $('#statusActive').prop('checked', true);
    } else {
      $('#statusInactive').prop('checked', true);
    }
    $('#statusRadioGroup').show(); // Mostrar opciones de estado al editar

    $('#formShift').removeClass('was-validated'); // Limpiar validación
    $('#modalShift').modal('show');
  });

  // Validación Bootstrap del formulario
  $('#formShift').on('submit', function(event) {
    if (this.checkValidity() === false) {
      event.preventDefault();
      event.stopPropagation();
    }
    $(this).addClass('was-validated');
  });
});
</script>

<?php require_once '../include/footer.php'; ?>