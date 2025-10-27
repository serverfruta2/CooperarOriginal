<?php
//session_start();
require_once __DIR__.'/../include/session_check.php';
require_once __DIR__.'/../../models/InstituteFeesModel.php';

// Solo admin de institución o superadmin
if (!isset($_SESSION['id_rol']) || !in_array((int)$_SESSION['id_rol'], [1, 2])) {
    header("Location: ../login.php");
    exit();
}

$id_institution = $_SESSION['id_institution'] ?? null;

// Traer todas las cuotas de esta institución
$fees = obtenerCuotasPorInstitucion($id_institution);

require_once __DIR__.'/../include/header.php';
require_once __DIR__.'/../include/sidebar_admin.php';
?>

<div class="container mt-5">
    <h1 class="h3 mb-4">Listado de Cuotas Generales</h1>

    <div class="mb-3">
        <a href="../institutions/quotas.php" class="btn btn-primary">Nueva Cuota</a>
    </div>

    <div class="table-responsive">
        <table id="feesTable" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>Valor</th>
                    <th>Fecha Inicio</th>
                    <th>Fecha Fin</th>
                    <th>Estado</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($fees)): ?>
                    <?php foreach ($fees as $fee): ?>
                        <tr>
                            <td>$<?= number_format($fee['quots_value'], 2); ?></td>
                            <td><?= date('d/m/Y', strtotime($fee['start_date'])); ?></td>
                            <td><?= $fee['end_date'] ? date('d/m/Y', strtotime($fee['end_date'])) : '-'; ?></td>
                            <td>
                                <?php if ($fee['status'] === 'active'): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Eliminado</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($fee['status'] === 'active'): ?>
                                    <a href="quota_edit.php?id=<?= $fee['id']; ?>" class="btn btn-sm btn-primary">Editar valor</a>
                                <?php endif; ?>

                                <form method="POST" action="../../controllers/InstituteFeesController.php?action=deactivate" style="display:inline;" onsubmit="return confirm('¿Desea eliminar esta cuota?');">
                                    <input type="hidden" name="id_fee" value="<?= $fee['id']; ?>">
                                    <?php if ($fee['status'] === 'active'): ?>
                                        <button type="submit" class="btn btn-sm btn-danger">Eliminar</button>
                                    <?php else: ?>
                                        <span class="text-muted">Sin acciones</span>
                                    <?php endif; ?>
                                </form>
                            </td>

                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center">No hay cuotas registradas.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<script src="../assets/vendor/jquery/jquery.min.js"></script>
<script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function () {
    $('#feesTable').DataTable({
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json'
        },
        pageLength: 5,
        order: [[0, 'asc']],
        searching: false,
        lengthChange: false,
        info: false   
    });
});
</script>

<?php require_once __DIR__.'/../include/footer.php'; ?>
