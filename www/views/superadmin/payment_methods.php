<?php
require_once '../include/session_check.php';
// Solo Superadmin (id_role = 1)
verificarAcceso([1]);

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/PaymentMethodsModel.php';

$db = conectar();
$payment_methods = get_all_payment_methods($db);
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
  <div class="container-fluid">

    <div class="row">
      <div class="col-12 mb-3 d-flex justify-content-between">
        <button id="btnNewMethod" class="btn btn-primary" data-toggle="modal" data-target="#modalMethod">
          Nuevo Método de Pago
        </button>
      </div>

      <div class="col-lg-12 mb-4">
        <h1 class="mt-4 text-center">Gestión de Métodos de Pago</h1>
        <div class="card shadow">
          <div class="card-body">
            <div class="table-responsive">
              <table id="dataTable" class="table table-bordered table-striped">
                <thead class="thead-light">
                  <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th>Acción</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (!empty($payment_methods)): ?>
                    <?php foreach ($payment_methods as $method): ?>
                      <?php
                        $id = htmlspecialchars($method['id_payment_method']);
                        $name = htmlspecialchars($method['name']);
                        $status = (int)$method['status'];
                      ?>
                      <tr>
                        <td><?= $id ?></td>
                        <td><?= $name ?></td>
                        <td class="text-center">
                          <?php if ($status === 1): ?>
                            <span class="btn btn-success btn-sm">Activo</span>
                          <?php else: ?>
                            <span class="btn btn-danger btn-sm">Inactivo</span>
                          <?php endif; ?>
                        </td>
                        <td class="text-center align-middle">
                          <button
                            class="btn btn-primary btn-sm btnEditMethod"
                            data-id="<?= $id ?>"
                            data-name="<?= htmlspecialchars($name, ENT_QUOTES) ?>"
                            data-status="<?= $status ?>"
                            title="Modificar Método"
                          >
                            <i class="fas fa-pencil-alt"></i>
                          </button>

                          <form method="POST" action="../../controllers/PaymentMethodsController.php?action=delete" style="display:inline;" onsubmit="return confirm('¿Deseas eliminar este método de pago?');">
                            <input type="hidden" name="id" value="<?= $id ?>">
                            <button type="submit" class="btn btn-danger btn-sm" title="Eliminar Método">
                              <i class="fas fa-trash-alt"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <tr><td colspan="4" class="text-center">No hay métodos de pago registrados.</td></tr>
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

<!-- Modal -->
<div class="modal fade" id="modalMethod" tabindex="-1" role="dialog" aria-labelledby="modalMethodLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formMethod" method="POST" action="../../controllers/PaymentMethodsController.php" novalidate>
      <input type="hidden" name="action" id="action" value="store">
      <input type="hidden" name="id" id="methodId" value="">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalMethodLabel">Registrar Nuevo Método de Pago</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div class="form-group mb-3">
            <label for="methodName">Nombre del Método:</label>
            <input type="text" name="name" id="methodName" class="form-control" maxlength="50" placeholder="Ej: Efectivo, Transferencia, Tarjeta" required>
            <div class="invalid-feedback">El nombre del método es obligatorio.</div>
          </div>
          <input type="hidden" name="status" value="1">

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary" id="btnSaveMethod">Guardar</button>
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
    order: [[0, 'asc']]
  });

  // Nuevo método
  $('#btnNewMethod').on('click', function() {
    $('#modalMethodLabel').text('Registrar Nuevo Método de Pago');
    $('#formMethod').attr('action', '../../controllers/PaymentMethodsController.php?action=store');
    $('#methodId').val('');
    $('#methodName').val('');
    $('#statusActive').prop('checked', true);
    $('#formMethod').removeClass('was-validated');
  });

  // Editar método
  $(document).on('click', '.btnEditMethod', function() {
    const id = $(this).data('id');
    const name = $(this).data('name');
    const status = $(this).data('status');

    $('#modalMethodLabel').text('Editar Método de Pago');
    $('#formMethod').attr('action', '../../controllers/PaymentMethodsController.php?action=update');
    $('#methodId').val(id);
    $('#methodName').val(name);

    if (status === 1) $('#statusActive').prop('checked', true);
    else $('#statusInactive').prop('checked', true);

    $('#statusRadioGroup').show();
    $('#formMethod').removeClass('was-validated');
    $('#modalMethod').modal('show');
  });

  // Validación del formulario
  $('#formMethod').on('submit', function(event) {
    if (this.checkValidity() === false) {
      event.preventDefault();
      event.stopPropagation();
    }
    $(this).addClass('was-validated');
  });
});
</script>

<?php require_once '../include/footer.php'; ?>
