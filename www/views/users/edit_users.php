<?php
session_start();

require_once '../include/session_check.php';
verificarAcceso([1, 2]);

require_once '../../models/UserModel.php';
require_once '../../config/config_roles.php'; // para $rolesPermitidosRol2
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
// Validar que venga el ID por POST
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header('Location: users_list.php?error=' . urlencode('ID inválido'));
    exit();
}

$id_user = intval($_POST['id']);

// Obtener datos del usuario a editar
$usuario = getUserById($id_user);

if (!$usuario) {
    header('Location: users_list.php?error=' . urlencode('Usuario no encontrado'));
    exit();
}

// Obtener rol y institución de la sesión
$id_rol = intval($_SESSION['id_rol']);
$id_institution = $_SESSION['id_institution'] ?? null;

// Validaciones para ROL 2
if ($id_rol === 2) {
    if ($usuario['id_institution'] != $id_institution) {
        header('Location: users_list.php?error=' . urlencode('No tienes permiso para editar este usuario'));
        exit();
    }
}

// Obtener roles, filtrando si es ROL 2
$roles = getAllRoles();
if ($id_rol === 2) {
    $roles = array_filter($roles, fn($rol) => in_array($rol['id_rol'], $rolesPermitidosRol2));
}

// Obtener instituciones, filtrando si es ROL 2
$institutions = obtenerInstituciones();
if ($id_rol === 2) {
    $institutions = array_filter($institutions, fn($inst) => $inst['id_institution'] == $id_institution);
}


?>

<div class="container mt-4">
    <h2>Editar usuario: <?= htmlspecialchars($usuario['name']?? '') ?></h2>

    <form method="POST" action="../../controllers/UserController.php?action=update" autocomplete="off">
        <input type="hidden" name="id_user" value="<?= $id_user ?>">

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input id="name" type="text" name="name" class="form-control" value="<?= htmlspecialchars($usuario['name']?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input id="email" type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']?? '') ?>" required>
        </div>

        <div class="mb-3">
            <label for="id_rol" class="form-label">Rol</label>
            <select id="id_rol" name="id_rol" class="form-control" required>
                <?php foreach ($roles as $rol): ?>
                    <option value="<?= $rol['id_rol'] ?>" <?= ($rol['id_rol'] == $usuario['id_rol']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($rol['rol_type']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="id_institution" class="form-label">Institución</label>
            <?php if ($id_rol === 2): ?>
                <input type="text" class="form-control" value="<?= htmlspecialchars($institutions[array_key_first($institutions)]['name'] ?? '') ?>" disabled>
                <input type="hidden" name="id_institution" value="<?= (int)$id_institution ?>">
            <?php else: ?>
                <select id="id_institution" name="id_institution" class="form-control" required>
                    <?php foreach ($institutions as $inst): ?>
                        <option value="<?= $inst['id_institution'] ?>" <?= ($inst['id_institution'] == $usuario['id_institution']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($inst['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" id="status" name="status" value="1" class="form-check-input" <?= ($usuario['status'] == 1) ? 'checked' : '' ?>>
            <label for="status" class="form-check-label">Activo</label>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="users_list.php" class="btn btn-secondary ms-2">Cancelar</a>
    </form>
</div>

<?php
require_once '../include/footer.php';
?>
