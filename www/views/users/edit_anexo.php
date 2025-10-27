<?php
session_start();

require_once '../include/session_check.php';
verificarAcceso([1, 2]);

require_once '../../models/annexModel.php';

// Validar que venga el ID por POST
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header('Location: annex_list.php?error=' . urlencode('ID inválido'));
    exit();
}

$id_annex = intval($_POST['id']);

// Obtener datos del anexo a editar
$anexo = getAnexoById($id_annex);

if (!$anexo) {
    header('Location: annex_list.php?error=' . urlencode('Anexo no encontrado'));
    exit();
}

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<div class="container mt-4">
    <h2>Editar Sede: <?= htmlspecialchars($anexo['name'] ?? '') ?></h2>

    <form method="POST" action="../../controllers/annexActions.php" autocomplete="off">
        <input type="hidden" name="id" value="<?= $id_annex ?>">
        <input type="hidden" name="edit_annex" value="1">

        <div class="mb-3">
            <label for="name" class="form-label">Nombre de la sede</label>
            <input id="name" type="text" name="name" class="form-control" value="<?= htmlspecialchars($anexo['name'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="street" class="form-label">Calle</label>
            <input id="street" type="text" name="street" class="form-control" value="<?= htmlspecialchars($anexo['street'] ?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="number" class="form-label">Número</label>
            <input id="number" type="text" name="number" class="form-control" value="<?= htmlspecialchars($anexo['number'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="annex_list.php" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>

<?php
require_once '../include/footer.php';
?>
