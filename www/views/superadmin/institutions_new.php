<?php
session_start();
if (isset($_SESSION)) {
    if (($_SESSION['id_rol']) == "" or $_SESSION['id_rol'] != '1') {
        echo '<script type="text/javascript">';
        echo 'window.location.href="../login.php";';
        echo '</script>';
        exit();
    }
} else {
    echo '<script type="text/javascript">';
    echo 'window.location.href="../login.php";';
    echo '</script>';
    exit();
}
require_once '../../models/InstitutionsModel.php';
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="h3 mb-4 text-center text-gray-800">Registrar nueva institución</h1>

            <?php if (isset($_GET['error'])): ?>
                <?php
                    switch ($_GET['error']) {
                        case 'number_invalid':
                            $msg = "El número de la calle debe ser un número entero positivo.";
                            break;
                        case '1':
                            $msg = "Error al registrar la institución. Por favor verifique los datos.";
                            break;
                        case '2':
                            $msg = "Debe completar los campos obligatorios (Nombre y Código de entidad).";
                            break;
                        case 'email_exists':
                            $msg = "El correo ya está registrado. Por favor, elige otro.";
                            break;
                        case 'postal_invalid':
                            $msg = "El código postal debe tener hasta 4 dígitos numéricos.";
                            break;
                        default:
                            $msg = "Ocurrió un error inesperado.";
                    }
                ?>
                <div class="alert alert-danger"><?= htmlspecialchars($msg) ?></div>
            <?php elseif (isset($_GET['success'])): ?>
                <div class="alert alert-success">Institución registrada exitosamente.</div>
            <?php endif; ?>


            <div class="card shadow mb-4">
                <div class="card-body">
                    <form method="POST" action="../../controllers/institutionsController.php">
                        <div class="mb-3">
                            <input type="text" name="name" class="form-control" placeholder="Nombre de la institución" required>
                        </div>

                        <div class="mb-3">
                            <input type="number" name="entity_code" class="form-control" placeholder="Código de entidad (CUE-CUIT)" required>
                        </div>

                        <div class="mb-3">
                            <input type="text" name="street" class="form-control" placeholder="Calle">
                        </div>

                        <div class="mb-3">
                            <input type="number" name="number" class="form-control" placeholder="Número">
                        </div>

                        <div class="mb-3">
                            <input type="number" name="postal_code" class="form-control" placeholder="Código postal">
                        </div>

                        <div class="mb-3">
                            <input type="text" name="floor" class="form-control" placeholder="Piso (opcional)">
                        </div>

                        <div class="mb-3">
                            <input type="text" name="apartment" class="form-control" placeholder="Departamento (opcional)">
                        </div>
                        <div class="mb-3">
                            <input type="text" name="email" class="form-control" placeholder="Correo">
                        </div>

                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="Contraseña">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Registrar</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
require_once '../include/footer.php';
?>
