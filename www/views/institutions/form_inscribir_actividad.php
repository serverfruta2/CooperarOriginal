<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once '../../models/ActivityModel.php';
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

$id_person = $_GET['id_person'] ?? null;
$id_institution = $_SESSION['id_institution'] ?? null;

if (!$id_person || !$id_institution) {
    header('Location: form_inscripcion.php?error=1');
    exit;
}

$model = new ActivityModel();
$actividadesDisponibles = $model->obtenerActividadesDisponiblesPorInstitucion($id_institution);
?>

<!-- CSS DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<div class="container mt-4">
    <h2>Inscribir persona a un curso</h2>

    <form id="inscripcionForm" method="POST" action="../../controllers/inscripcionActividadController.php">
        <input type="hidden" name="id_person" value="<?= htmlspecialchars($id_person) ?>">
        <input type="hidden" name="id_scheduled_activity" id="id_scheduled_activity">

        <table id="tablaActividades" class="display">
            <thead>
                <tr>
                    <th>Curso</th>
                    <th>Turno</th>
                    <th>Inicio</th>
                    <th>Fin</th>
                    <th>Seleccionar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($actividadesDisponibles as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['nombre_actividad'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['turno'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['start_date'] ?? '') ?></td>
                    <td><?= htmlspecialchars($a['end_date'] ?? '') ?></td>
                    <td>
                        <input type="radio" name="id_scheduled_activity" value="<?= $a['id_scheduled_activity'] ?>">
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <button type="submit" class="btn btn-primary mt-3">Inscribir</button>
    </form>
</div>

<!-- JS DataTables -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function () {
    $('#tablaActividades').DataTable();

    $('#inscripcionForm').on('submit', function (e) {
        // Obtenemos el radio seleccionado dentro del formulario
        const seleccionado = $(this).find('input[name="id_scheduled_activity"]:checked').val();

        console.log(seleccionado);

        if (!seleccionado) {
            alert("Por favor selecciona una actividad.");
            e.preventDefault();
        } else {
            $('#id_scheduled_activity').val(seleccionado);
        }
    });
});

</script>

<?php require_once '../include/footer.php'; ?>
