<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

$id_person = $_GET['id_person'] ?? null;
?>

<div class="container mt-5">
    <div class="alert alert-success">
        Persona registrada correctamente.
    </div>

    <div class="card">
        <div class="card-body">
            <h5>¿Desea inscribir a esta persona en una actividad?</h5>

            <a href="form_inscribir_actividad.php?id_person=<?= htmlspecialchars($id_person) ?>" class="btn btn-primary mt-3">
                Sí, inscribir a actividad
            </a>

            <a href="form_inscripcion.php" class="btn btn-secondary mt-3">
                No, volver al formulario
            </a>
        </div>
    </div>
</div>

<?php require_once '../include/footer.php'; ?>
