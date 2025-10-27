<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once __DIR__ . '/../../models/StudentModel.php';
require_once '../include/header.php';
require_once '../include/sidebar_admin.php';

$model = new StudentModel();
$id_person = $_GET['id'] ?? null;
$id_institution = $_SESSION['id_institution'] ?? null;

if (!$id_person) {
    echo "<div class='alert alert-danger'>Estudiante no especificado</div>";
    exit;
}

$student = $model->getStudentById($id_person);
if (!$student) {
    echo "<div class='alert alert-danger'>Estudiante no encontrado</div>";
    exit;
}

// Obtener nombre del tipo de contacto
$contactTypes = $model->obtenerTiposContacto();
$contactTypeName = '';
foreach ($contactTypes as $type) {
    if ($type['id'] == $student['id_contact_type']) {
        $contactTypeName = $type['type'];
        break;
    }
}

// Badge color según estado
$statusBadge = $student['status'] ? 'badge bg-success' : 'badge bg-danger';
$statusText = $student['status'] ? 'Activo' : 'Suspendido';

// Obtener actividades del estudiante
$activities = $model->getStudentActivities($student['id_person']); // <- método en el modelo
?>

<div class="container my-5">
    <div class="card shadow-lg mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Ficha del Estudiante</h3>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6"><i class="fas fa-id-card me-2"></i> <strong>DNI:</strong> <?= htmlspecialchars($student['dni']) ?></div>
                <div class="col-md-6"><i class="fas fa-user"></i> <strong>Nombre:</strong> <?= htmlspecialchars($student['first_name']) ?></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><i class="fas fa-user"></i> <strong>Apellido:</strong> <?= htmlspecialchars($student['last_name']) ?></div>
                <div class="col-md-6"><i class="fas fa-envelope"></i> <strong>Tipo de Contacto:</strong> <span class="badge bg-info"><?= htmlspecialchars($contactTypeName) ?></span></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><i class="fas fa-phone"></i> <strong>Contacto:</strong> <?= htmlspecialchars($student['contact_value']) ?></div>
                <div class="col-md-6"><i class="fas fa-home"></i> <strong>Calle y Número:</strong> <?= htmlspecialchars($student['street']) ?> <?= htmlspecialchars($student['number']) ?></div>
            </div>
            <div class="row mb-3">
                <div class="col-md-6"><i class="fas fa-mail-bulk"></i> <strong>Código Postal:</strong> <?= htmlspecialchars($student['postal_code']) ?></div>
                <div class="col-md-6"><i class="fas fa-check-circle"></i> <strong>Estado:</strong> <span class="<?= $statusBadge ?>"><?= $statusText ?></span></div>
            </div>

            <?php if (!empty($activities)): ?>
            <div class="mt-4">
                <h5>Actividades del Estudiante</h5>
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Actividad</th>
                            <th>Turno</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($activities as $act): ?>
                        <tr>
                            <td><?= htmlspecialchars($act['activity_name']) ?></td>
                            <td><?= htmlspecialchars($act['shift']) ?></td>
                            <td><?= htmlspecialchars($act['start_date']) ?></td>
                            <td><?= htmlspecialchars($act['end_date']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between mt-4">
                <a href="edit_student.php?id=<?= $student['id_person'] ?>&from_card=1" class="btn btn-warning">
                    <i class="fas fa-pencil-alt"></i> Editar
                </a>

                <?php if ($student['status']): ?>
                    <!-- Estudiante ACTIVO → botón Suspender -->
                    <button class="btn btn-danger" id="toggleBtn" data-id="<?= $student['id_person'] ?>" data-action="suspend">
                        <i class="fas fa-ban"></i> Suspender
                    </button>
                <?php else: ?>
                    <!-- Estudiante SUSPENDIDO → botón Activar -->
                    <button class="btn btn-success" id="toggleBtn" data-id="<?= $student['id_person'] ?>" data-action="activate">
                        <i class="fas fa-check"></i> Activar
                    </button>
                <?php endif; ?>

                <a href="../institutions/form_inscribir_actividad.php?id_person=<?= htmlspecialchars($id_person) ?>" class="btn btn-success">
                    <i class="fas fa-user-plus"></i> Inscribir
                </a>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="search_students.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al buscador
        </a>
    </div>
</div>

<script>
document.getElementById('toggleBtn')?.addEventListener('click', function() {
    const id = this.dataset.id;
    const action = this.dataset.action;
    const msg = action === 'suspend' 
        ? '¿Deseás suspender a este estudiante?' 
        : '¿Deseás activar a este estudiante?';

    if (confirm(msg)) {
        fetch(`../../controllers/studentActions.php?action=${action}&id=${id}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert(`Estudiante ${action === 'suspend' ? 'suspendido' : 'activado'}`);
                    window.location.href = `student_card.php?id=${id}`;
                } else {
                    alert(data.message || 'Error en la operación');
                }
            })
            .catch(err => console.error(err));
    }
});
</script>

<?php require_once '../include/footer.php'; ?>
