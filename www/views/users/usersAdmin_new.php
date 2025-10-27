<?php
session_start();

require_once '../include/session_check.php';
verificarAcceso([1, 2]);

require_once '../../models/UserModel.php';
require_once '../../config/config_roles.php'; // Roles permitidos para ROL 2

// Obtener roles e instituciones desde modelo
$roles = getAllRoles();
$institutions = obtenerInstituciones();

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

$id_rol = $_SESSION['id_rol'];
$id_institution = $_SESSION['id_institution'] ?? null;
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">

                <h1 class="h3 mb-4 text-center text-gray-800">Registrar nuevo usuario</h1>

                <!-- Mensajes de éxito o error -->
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success text-center">✅ Usuario registrado correctamente.</div>
                <?php elseif (isset($_GET['error'])): ?>
                    <div class="alert alert-danger text-center">❌ <?= htmlspecialchars($_GET['error']) ?></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="POST" action="../../controllers/UserController.php?action=create">

                            <!-- Nombre -->
                            <div class="mb-3">
                                <input type="text" name="name" class="form-control" placeholder="Nombre" required>
                            </div>

                            <!-- Email -->
                            <div class="mb-3">
                                <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required>
                            </div>

                            <!-- Contraseña -->
                            <div class="mb-3">
                                <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
                            </div>

                            <!-- Selector de Rol -->
                            <div class="mb-3">
                                <select name="id_rol" class="form-control" required>
                                    <option value="">Seleccione un rol</option>
                                    <?php foreach ($roles as $rol): ?>
                                        <?php
                                        // Mostrar según rol de sesión
                                        if ($id_rol == 1) {
                                            $mostrar = true;
                                        } elseif ($id_rol == 2) {
                                            $mostrar = in_array($rol['id_rol'], $rolesPermitidosRol2);
                                        } else {
                                            $mostrar = false;
                                        }
                                        ?>
                                        <?php if ($mostrar): ?>
                                            <option value="<?= $rol['id_rol'] ?>"><?= htmlspecialchars($rol['rol_type']) ?></option>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Selector de Institución -->
                            <?php if ($id_rol == 1): ?>
                                <div class="mb-3">
                                    <select name="id_institution" class="form-control" required>
                                        <option value="">Seleccione una institución</option>
                                        <?php foreach ($institutions as $inst): ?>
                                            <?php
                                            // Solo mostrar instituciones si el rol elegido NO es 1
                                            if (isset($_POST['id_rol']) && $_POST['id_rol'] == 1) continue;
                                            ?>
                                            <option value="<?= $inst['id_institution'] ?>"><?= htmlspecialchars($inst['name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            <?php elseif ($id_rol == 2): ?>
                                <!-- Institución oculta para rol 2 -->
                                <input type="hidden" name="id_institution" value="<?= (int)$id_institution ?>">
                            <?php endif; ?>

                            <!-- Checkbox para requerir cambio de contraseña (comentado) -->
                            <!--
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="must_change_password" value="1" id="mustChangePassword">
                                <label class="form-check-label" for="mustChangePassword">
                                    Requiere cambio de contraseña en el primer inicio
                                </label>
                            </div>
                            -->

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg">Registrar</button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
<script>
    const rolSelect = document.querySelector('select[name="id_rol"]');
    const institutionSelect = document.querySelector('select[name="id_institution"]');

    rolSelect.addEventListener('change', () => {
        if (rolSelect.value == 1) {
            institutionSelect.disabled = true; // Deshabilita select
            institutionSelect.value = "";     // Limpia selección
        } else {
            institutionSelect.disabled = false; // Habilita select
        }
    });
</script>


<?php require_once '../include/footer.php'; ?>
