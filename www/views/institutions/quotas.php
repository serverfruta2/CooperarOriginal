<?php
session_start();
require_once '../include/session_check.php';

// Solo admin de institución o superadmin puede acceder
if (!isset($_SESSION['id_rol']) || !in_array((int)$_SESSION['id_rol'], [1, 2])) {
    header("Location: ../login.php");
    exit();
}

// Para admin de institución, usamos su propia institución
$id_institution = $_SESSION['id_institution'] ?? null;

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<div class="container mt-5">
    <h1 class="h3 mb-4">Crear Nueva Cuota General</h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <form action="../../controllers/InstituteFeesController.php?action=create" method="POST" class="needs-validation" novalidate>
        
        <!-- ID de la institución oculto -->
        <input type="hidden" name="id_institution" value="<?= $id_institution; ?>">

        <!-- Valor de la cuota -->
        <div class="mb-3">
            <label for="general_quota_value" class="form-label">Valor de la Cuota</label>
            <input type="number" step="0.01" name="general_fee_value" id="general_quota_value" class="form-control" placeholder="Ej: 1000.00" required>
            <div class="invalid-feedback">Ingrese un valor válido para la cuota.</div>
        </div>

        <!-- Fecha de inicio -->
        <div class="mb-3">
            <label for="start_date" class="form-label">Fecha de Inicio</label>
            <input type="date" name="start_date" id="start_date" class="form-control" required>
            <div class="invalid-feedback">Ingrese la fecha de inicio.</div>
        </div>

        <!-- Fecha de fin -->
        <div class="mb-3">
            <label for="end_date" class="form-label">Fecha de Fin</label>
            <input type="date" name="end_date" id="end_date" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cuota General</button>
    </form>
</div>

<script>
// Validación de Bootstrap 5
(function () {
  'use strict'
  var forms = document.querySelectorAll('.needs-validation')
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
