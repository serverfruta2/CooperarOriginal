<?php
error_reporting(0);
session_start();

require_once '../include/session_check.php';
require_once '../../models/InstitutionsModel.php';
require_once '../../models/UserModel.php';

// Solo superadmin puede acceder
if (!isset($_SESSION['id_rol']) || (int)$_SESSION['id_rol'] !== 1) {
    header("Location: ../login.php");
    exit();
}

// Obtener ID de la institución
$idInstitucion = $_POST['id'] ?? $_GET['id'] ?? null;
if (!$idInstitucion) {
    header("Location: institutions_list.php?error=missing_id");
    exit();
}

// Obtener datos de la institución
$institucion = obtenerInstitucionPorId($idInstitucion);
if (!$institucion) {
    header("Location: institutions_list.php?error=id_not_found");
    exit();
}

// Obtener usuario principal de la institución
$primerUsuario = getPrimerUsuarioPorInstitucion ($idInstitucion);
$email = $primerUsuario['email'] ?? '';

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<div class="container mt-5 form-container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">Editar Institución</h1>
        <a href="../superadmin/institutions_list.php" class="btn btn-primary">Ver Instituciones</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (isset($_GET['actualizado'])): ?>
                <div class="alert alert-success">¡Datos actualizados con éxito!</div>
            <?php elseif (isset($_GET['error'])): ?>
                <div class="alert alert-danger">Ocurrió un error al actualizar los datos.</div>
            <?php endif; ?>

            <form method="POST" action="../../controllers/updateInstitutionController.php">
                <input type="hidden" name="id" value="<?= htmlspecialchars($institucion['id_institution'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                <div class="form-group mb-3">
                    <label for="name">Nombre de la institución</label>
                    <input type="text" class="form-control form-control-sm" id="name" name="name"
                           value="<?= htmlspecialchars($institucion['name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="form-group mb-3">
                    <label for="entity_code">Código de la entidad (CUE-CUIT)</label>
                    <input type="text" class="form-control form-control-sm validar-numeros" id="entity_code" name="entity_code"
                           maxlength="11"
                           value="<?= htmlspecialchars($institucion['entity_code'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" required>
                    <div class="mensaje-error">Debe ser un número de hasta 11 dígitos y no comenzar con 0</div>
                </div>

                <div class="form-group mb-3">
                    <label for="email">Correo electrónico (usuario principal)</label>
                    <input type="email" class="form-control form-control-sm" id="email" name="email"
                           value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>" readonly>
                </div>

                <div class="form-group mb-3">
                    <label for="street">Calle</label>
                    <input type="text" class="form-control form-control-sm" id="street" name="street"
                           value="<?= htmlspecialchars($institucion['street'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group mb-3">
                    <label for="number">Número</label>
                    <input type="text" class="form-control form-control-sm validar-numeros" id="number" name="number"
                           maxlength="8"
                           value="<?= htmlspecialchars($institucion['number'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="mensaje-error">Debe ser un número de hasta 8 dígitos y no comenzar con 0</div>
                </div>

                <div class="form-group mb-3">
                    <label for="apartment">Departamento</label>
                    <input type="text" class="form-control form-control-sm" id="apartment" name="apartment"
                           value="<?= htmlspecialchars($institucion['apartment'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="form-group mb-4">
                    <label for="floor">Piso</label>
                    <input type="text" class="form-control form-control-sm" id="floor" name="floor"
                           value="<?= htmlspecialchars($institucion['floor'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success">Guardar cambios</button>
                    <a href="institutions_list.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once '../include/footer.php'; ?>
<script src="../assets/js/editInstitutions.js"></script>
