<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once __DIR__ . '/../../models/StudentModel.php';
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
require_once '../../models/student_debts.php';
require_once '../../models/PaymentMethodsModel.php';

$db = conectar();
$methods = get_active_payment_methods($db);


$model = new StudentModel();
$id_person = $_GET['id'] ?? null;

if (!$id_person) {
    echo "<div class='alert alert-danger'>Estudiante no especificado</div>";
    exit;
}
$debtsWithReceipt = getInstallmentsWithReceipt($id_person);
$id_scheduled_activity = $_GET['id_curso'] ?? null;
$debts = getInstallments($id_person);
?>

<div class="col-lg-12 mb-4">
  <h2 class="h4 mb-3 text-gray-800 text-center">Cuotas / Cursos</h2>
  <div class="col-lg-12 mb-4">
  <!-- Botón Volver -->
  <button class="btn btn-secondary mb-3" onclick="history.back()">
    ← Volver
</button>

  <div class="card shadow">
    <div class="card-body">
      <div class="table-responsive">
        <table id="dataTable" class="table table-bordered table-striped">
          <thead class="thead-light">
            <tr>
              <th>Persona</th>
              <th>DNI</th>
              <th>Institución</th>
              <th>Actividad</th>
              <th>Fecha inicio</th>
              <th>Fecha fin</th>
              <th>Monto</th>
              <th>Estado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!empty($debts)): ?>
              <?php foreach ($debtsWithReceipt as $row): ?>
                <?php
                  // Sanitización y formateos
                  $persona   = htmlspecialchars($row['p_first_name'] ?? '');
                  $dni       = htmlspecialchars((string)($row['p_dni'] ?? ''));
                  $instNom   = htmlspecialchars($row['i_name'] ?? '');
                  $actNom    = htmlspecialchars($row['a_name'] ?? '');
                  $inicio    = htmlspecialchars($row['dues_start_date'] ?? '');
                  $fin       = htmlspecialchars($row['dues_end_date'] ?? '');
                  $montoVal  = (float)($row['dues_amount'] ?? 0);
                  $montoFmt  = '$ ' . number_format($montoVal, 2, ',', '.');
                  $statusVal = (int)($row['dues_status'] ?? 0); // 0 pendiente, 1 abonado
                ?>
                <tr>
                  <td><?= $persona ?></td>
                  <td><?= $dni ?></td>
                  <td><?= $instNom ?></td>
                  <td><?= $actNom ?></td>
                  <td data-order="<?= $inicio ?>"><?= $inicio ? date('d/m/Y', strtotime($inicio)) : '—' ?></td>
                  <td data-order="<?= $fin ?>"><?= $fin ? date('d/m/Y', strtotime($fin)) : '—' ?></td>
                  <td class="text-end" data-order="<?= $montoVal ?>"><?= $montoFmt ?></td>
                  <td class="text-center" data-order="<?= $statusVal ?>">
                    <?php if ($statusVal === 1): ?>
                      <span class="badge bg-success">Abonado</span>
                    <?php else: ?>
                      <span class="badge bg-warning text-dark">Pendiente</span>
                    <?php endif; ?>
                  </td>
                  <td class="text-center">
                    <!-- Botón Pagar (sin lógica por ahora) -->
                    <?php if ($statusVal === 0): ?>
                      <button type="button" class="btn btn-sm btn-primary btn-pagar" data-id="<?= $row['dues_id_dues'] ?>">
                          <i class="fas fa-credit-card"></i> Abonar
                      </button>
                    <?php else: ?>
                    <?php endif; ?>
                    <!-- Botón Imprimir Recibo -->
                      <?php if ($statusVal === 1): ?>
                      <a href="../../controllers/ReceiptController.php?action=print_detailed&id_dues=<?= $row['dues_id_dues'] ?>" 
                      target="_blank" class="btn btn-sm btn-success mt-1">
                        <i class="fas fa-print"></i> Descargar comprobante
                    </a>
                      <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="9" class="text-center">No hay cuotas registradas para esta persona.</td></tr>
            <?php endif; ?>
          </tbody>
            <a href="../../controllers/ReceiptController.php?action=print_all&id_person=<?= $id_person ?>" 
              target="_blank" class="btn btn-sm btn-info mt-1">
              <i class="fas fa-print"></i> Descargar cuotas pagas
            </a>
        </table>
      </div>
    </div>
  </div>
</div>
<!-- ✅ MODAL SELECCIÓN DE MÉTODO DE PAGO (ESTILO IGUAL AL DE ACTIVIDAD) -->
<div class="modal fade" id="modalPago" tabindex="-1" role="dialog" aria-labelledby="modalPagoLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formPago" method="POST" novalidate>
      <input type="hidden" id="modal_id_dues" name="id_dues" value="">

      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalPagoLabel">Seleccionar Método de Pago</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="payment_method_select" class="form-label">Método de pago:</label>
            <select id="payment_method_select" class="form-control" required>
              <option value="">Seleccione un método...</option>
              <?php foreach ($methods as $m): ?>
                <option value="<?= $m['id_payment_method'] ?>">
                  <?= htmlspecialchars($m['name']) ?>
                </option>
              <?php endforeach; ?>
            </select>
            <div class="invalid-feedback">Debe seleccionar un método de pago.</div>
          </div>

          <div id="payment_feedback" class="alert d-none" role="alert"></div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="confirm_pago_btn">Confirmar Pago</button>
        </div>
      </div>
    </form>
  </div>
</div>

<?php require_once '../include/footer.php'; ?>

<!-- ✅ SCRIPT -->
<script>
$(document).ready(function () {
    console.log("✅ Modal de pago listo");

    // Abrir modal
    $(document).on('click', '.btn-pagar', function() {
        const id_dues = $(this).data('id');
        $('#modal_id_dues').val(id_dues);
        $('#payment_feedback').addClass('d-none').text('');
        $('#payment_method_select').val('');
        $('#modalPago').modal('show');
    });

    // Confirmar pago
    $('#confirm_pago_btn').off('click').on('click', function() {
        const id_dues = $('#modal_id_dues').val();
        const id_payment_method = $('#payment_method_select').val();
        const feedback = $('#payment_feedback');

        if (!id_payment_method) {
            feedback.removeClass('d-none alert-success')
                    .addClass('alert-danger')
                    .text('Debe seleccionar un método de pago.');
            return;
        }

        const btn = $(this);
        btn.prop('disabled', true).text('Procesando...');

        $.ajax({
            url: '../../controllers/DuesController.php?action=pay',
            type: 'POST',
            dataType: 'json',
            data: { id_dues, id_payment_method },
            success: function(res) {
                if (res.success) {
                    feedback.removeClass('d-none alert-danger')
                            .addClass('alert-success')
                            .text(res.message || 'Pago registrado con éxito.');
                    setTimeout(() => {
                        $('#modalPago').modal('hide');
                        location.reload();
                    }, 1000);
                } else {
                    feedback.removeClass('d-none alert-success')
                            .addClass('alert-danger')
                            .text(res.message || 'Ocurrió un error al procesar el pago.');
                }
            },
            error: function(xhr, status, error) {
                feedback.removeClass('d-none alert-success')
                        .addClass('alert-danger')
                        .text('Error inesperado: ' + error);
                console.error(xhr.responseText);
            },
            complete: function() {
                btn.prop('disabled', false).text('Confirmar Pago');
            }
        });
    });
});
</script>
