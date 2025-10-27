<?php
require_once '../include/session_check.php';
verificarAcceso([1, 2]);

require_once '../../models/UserModel.php';
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

$id_rol = $_SESSION['id_rol'];
$id_institution = $_SESSION['id_institution'] ?? null;

$datosUsuarios = obtenerDatosUsuarios($id_rol, $id_institution);
?>
<div id="content-wrapper" class="d-flex flex-column min-vh-100">

<link href="../assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

<div class="container-fluid">
    <div class="row">
        <div class="col-sm-8">
            <h1 class="mt-4 text-center">Usuarios</h1>
        </div>
        <div class="text-right mb-3">
            <?php if (in_array($id_rol, [1, 2])): ?>
                <a href="usersAdmin_new.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Agregar Usuario
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Email</th>
                            <!-- <th>ID Institución</th> -->
                            <th>Fecha de creación</th>
                            <th>Rol</th>
                            <th>Estado</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($datosUsuarios)): ?>
                            <?php foreach ($datosUsuarios as $row): 
                                $id_user = $row['id_user'] ?? 'Sin ID';
                                $nombre = $row['name'] ?? 'Sin nombre';
                                $email = $row['email'] ?? 'Sin email';
                                // $id_inst = $row['id_institution'] ?? 'Sin institución';
                                $fecha = $row['creation_date'] ?? 'Sin fecha';

                                if (!empty($fecha) && $fecha !== 'Sin fecha') {
                                    $fechaFormateada = (new DateTime($fecha))->format('d-m-Y');
                                } else {
                                    $fechaFormateada = 'Sin fecha';
                                }
                                
                                $rol = $row['rol_type'] ?? 'Sin email';

                                $status = $row['status'] ?? 0;
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($nombre) ?></td>
                                <td><?= htmlspecialchars($email) ?></td>
                                <!-- <td><= htmlspecialchars($id_inst) ?></td> -->
                                <td><?= htmlspecialchars($fechaFormateada) ?></td>
                                <td><?= htmlspecialchars($rol) ?></td>
                                <td><?= $status == 1 ? 'Activo' : 'Inactivo' ?></td>
                                <td class="text-center align-middle">
                                    <?php if (in_array($id_rol, [1, 2])): ?>
                                        <?php if ($status == 0): ?>
                                            <button type="button" class="btn btn-activate btn-success" title="Activar Usuario" data-id="<?= $id_user ?>">
                                                <i class="fas fa-check-circle"></i>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-deactivate btn-warning" title="Desactivar Usuario" data-id="<?= $id_user ?>">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        <?php endif; ?>

                                        <form method="POST" action="edit_users.php" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $id_user ?>">
                                            <button type="submit" class="btn btn-modificar btn-primary" title="Modificar Usuario">
                                                <i class="fas fa-pencil-alt"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <button type="button"
                                            class="btn btn-reset-password btn-info"
                                            title="Restablecer contraseña"
                                            data-id="<?= (int)$row['id_user'] ?>"
                                            data-email="<?= htmlspecialchars($row['email']) ?>">
                                        <i class="fas fa-key"></i>
                                    </button>

                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="7">No se encontraron usuarios.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Scripts -->
<script src="../assets/vendor/jquery/jquery.min.js"></script> <!-- <-- ¡IMPORTANTE! -->

<script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

<script src="../assets/js/activeUsers.js"></script>

<!--
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
-->
<script>
$(document).ready(function () {
    $('#dataTable').DataTable();
});
</script>
<script>
$(document).ready(function () {
  $(document).on('click', '.btn-reset-password', function () {
    const userId = $(this).data("id");
    const userEmail = $(this).data("email");

    console.log("Botón clickeado, id:", userId, "email:", userEmail);

    if (confirm('¿Seguro que desea restablecer la contraseña a "nueva123" para este usuario?')) {
      $.ajax({
        url: "/controllers/user_reset_password.php",
        type: "POST",
        dataType: "json",
        data: { id: userId, email: userEmail },
        success: function (response) {
          console.log("Respuesta AJAX:", response);
          alert(response.message);
          if (response.status === "success") location.reload();
        },
        error: function (xhr) {
          console.error("Error AJAX:", xhr.responseText);
          alert("Error al restablecer la contraseña.");
        }
      });
    }
  });
});
</script>


<?php require_once '../include/footer.php'; ?>
