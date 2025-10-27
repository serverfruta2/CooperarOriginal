<?php
session_start();
require_once '../include/session_check.php';
require_once '../../models/InstituteFeesModel.php';

// Solo admin de institución o superadmin
if (!isset($_SESSION['id_rol']) || !in_array((int)$_SESSION['id_rol'], [1, 2])) {
    header("Location: ../login.php");
    exit();
}

// Obtener ID de la cuota desde GET
$id = $_GET['id'] ?? null;

if (!$id || !is_numeric($id)) {
    $_SESSION['error'] = "ID de cuota inválido.";
    header("Location: quota_list.php");
    exit();
}

// Obtener datos de la cuota
$fee = obtenerCuotaPorId($id);
if (!$fee) {
    $_SESSION['error'] = "No se encontró la cuota.";
    header("Location: quota_list.php");
    exit();
}

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<div class="container mt-5">
    <h1 class="h3 mb-4">Readecuar Cuota</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="../../controllers/InstituteFeesController.php?action=update" method="POST" class="needs-validation" novalidate>
        <input type="hidden" name="id_fee" value="<?= htmlspecialchars($fee['id']); ?>">

        <!-- Valor de la cuota -->
        <div class="mb-3">
            <label for="general_fee_value" class="form-label">Valor de la Cuota</label>
            <input type="number" step="0.01" name="general_fee_value" id="general_fee_value"
                   value="<?= htmlspecialchars($fee['quots_value']); ?>" class="form-control" required>
            <div class="invalid-feedback">Ingrese un valor válido.</div>
        </div>

        <!-- Fecha de inicio -->
        <div class="mb-3">
            <label for="start_date" class="form-label">Fecha de Inicio</label>
            <input type="date" name="start_date" id="start_date"
                   value="<?= htmlspecialchars($fee['start_date']); ?>" class="form-control" required>
            <div class="invalid-feedback">Ingrese la fecha de inicio.</div>
        </div>

        <!-- Fecha de fin -->
        <div class="mb-3">
            <label for="end_date" class="form-label">Fecha de Fin</label>
            <input type="date" name="end_date" id="end_date"
                   value="<?= htmlspecialchars($fee['end_date']); ?>" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="quota_list.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<script>
// Validación de Bootstrap 5
(function () {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.prototype.slice.call(forms).forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>

<?php require_once '../include/footer.php'; ?>
