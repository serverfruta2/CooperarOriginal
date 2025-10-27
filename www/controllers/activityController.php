<?php
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../views/include/session_check.php';
require_once __DIR__ . '/../models/annexModel.php';


verificarAcceso([2, 3]);

$action = $_GET['action'] ?? $_GET['action'] ?? '';
$model = new ActivityModel();

$idInstitution = $_SESSION['id_institution'] ?? null;

$sedes = obtenerAnexosPorInstitucion($idInstitution);

// === 1) CREAR ACTIVIDAD (status = 0) ===
if ($action === 'store' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $idInstitution = $_SESSION['id_institution'] ?? null;

    if ($name === '' || !$idInstitution) {
        $_SESSION['error'] = 'El nombre es obligatorio.';
        header('Location: ../views/institutions/activities_new.php');
        exit;
    }

    try {
        if ($model->exists($name, (int)$idInstitution)) {
            $_SESSION['error'] = "La actividad «{$name}» ya existe.";
        } else {
            $model->create($name, $description, (int)$idInstitution);
            $_SESSION['success'] = 'Actividad guardada como inactiva.';
        }
    } catch (PDOException $e) {
        error_log('Error al crear actividad: ' . $e->getMessage());
        $_SESSION['error'] = 'Error al guardar la actividad.';
    }

    header('Location: ../views/institutions/activities_new.php');
    exit;
}

// === 2) ACTUALIZAR ACTIVIDAD ===
elseif ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (!$id || $name === '') {
        $_SESSION['error'] = 'Nombre obligatorio.';
        header('Location: ../views/institutions/activities_new.php');
        exit;
    }

    try {
        $model->update($id, $name, $description);
        $_SESSION['success'] = 'Actividad actualizada correctamente.';
    } catch (PDOException $e) {
        error_log('Error actualizando actividad: ' . $e->getMessage());
        $_SESSION['error'] = 'Error al actualizar la actividad.';
    }

    header('Location: ../views/institutions/activities_new.php');
    exit;
}

// === 3) PROGRAMAR ACTIVIDAD (AÑADIR CRONOGRAMA) ===
// Esta acción reemplaza la antigua 'activate' y se enfoca en crear entradas en scheduled_activities.
elseif ($action === 'scheduleActivity' && $_SERVER['REQUEST_METHOD'] === 'POST') {

    $idActivity = (int)($_POST['id_activity'] ?? 0);
    $startDate = $_POST['start_date'] ?? '';
    $endDate = $_POST['end_date'] ?? '';
    $turnos = $_POST['turnos'] ?? [];
    $idInstitution = $_SESSION['id_institution'] ?? null;
    $value = isset($_POST['value']) ? (float)$_POST['value'] : 0.00; // Nuevo campo 'value' del formulario
    $idAnnex = (int)($_POST['id_sede'] ?? 0); 

    if (!$idActivity || !$startDate || !$endDate || empty($turnos) || !$idInstitution || !$idAnnex) {
        $_SESSION['error'] = 'Todos los campos de programación son obligatorios (fechas, turnos, valor, sede).';
        header('Location: ../views/institutions/activities_new.php');
        exit;
    }
    // Validación: sede obligatoria
    if ($idAnnex === 0) {
        echo "<script>
                alert('Seleccione una sede válida.');
                window.location.href = '../views/institutions/activities_new.php';
            </script>";
        exit;
    }
    // Validación del valor
    if ($value < 0 || $value > 99999999.99) {
        echo "<script>
                alert('El valor de la actividad debe ser mayor o igual a 0 y no superar 99999999.99.');
                window.location.href = '../views/institutions/activities_new.php';
            </script>";
        exit;
    }

    try {
        // NO se cambia el status de la actividad aquí. Eso se hará con 'toggleActivityStatus'.
        // $model->setStatus($idActivity, 1); // ELIMINADO: Ya no se activa la actividad aquí.


        foreach ($turnos as $idShift) {
            $idShift = (int)$idShift;
            if ($idShift >0) {
                 error_log("Crear scheduled activity: id_activity=$idActivity, id_shift=$idShift, start_date=$startDate, end_date=$endDate, value=$value");
                $model->createScheduledActivity(
                    $idActivity,
                    $idShift,
                    $startDate,
                    $endDate,
                    $value, // Se pasa el valor
                    $idAnnex
                );
            }
        }

        $_SESSION['success'] = 'Actividad programada correctamente.';
    } catch (PDOException $e) {
        error_log('Error al programar actividad: ' . $e->getMessage());
        $_SESSION['error'] = 'Error al programar la actividad.';
    }

    header('Location: ../views/institutions/activities_new.php');
    exit;
}


// === 4) CAMBIAR ESTADO DE ACTIVIDAD (Activar/Desactivar) ===

elseif ($action === 'toggleActivityStatus' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $newStatus = (int)($_POST['status'] ?? 0); // 1 para activar, 0 para desactivar

    if (!$id) {
        $_SESSION['error'] = 'ID de actividad inválido.';
        header('Location: ../views/institutions/activities_new.php');
        exit;
    }

    try {
        // 1. Actualiza el estado de la actividad principal
        $model->setStatus($id, $newStatus); // Asumiendo que setStatus ahora se llama updateStatus o tiene la misma funcionalidad.


        if ($newStatus === 0) { // Si la actividad principal pasa a Inactiva
            $model->updateScheduledActivitiesStatusByActivityId($id, 0); // Desactivar sus cronogramas
            $_SESSION['success'] = 'Estado de la actividad actualizado correctamente. Y los cronogramas asociados han sido desactivados.';
        } else { // Si la actividad principal pasa a Activa
                //activar cronogramas aquí,
            $model->activateNonExpiredScheduledActivities($id);
            $_SESSION['success'] = 'Estado de la actividad actualizado correctamente.';
        }


    } catch (PDOException $e) {
        error_log('Error al actualizar el estado de la actividad o sus cronogramas: ' . $e->getMessage());
        $_SESSION['error'] = 'Error al actualizar el estado de la actividad.';
    }

    header('Location: ../views/institutions/activities_new.php');
    exit;
}


// === 5) ELIMINAR ACTIVIDAD (borrado lógico) ===
elseif ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if (!$id) {
        $_SESSION['error'] = 'ID inválido.';
        header('Location: ../views/institutions/activities_new.php');
        exit;
    }

    try {
        $model->delete($id);
        $_SESSION['success'] = 'Actividad eliminada correctamente.';
    } catch (PDOException $e) {
        error_log('Error eliminando actividad: ' . $e->getMessage());
        $_SESSION['error'] = 'Error al eliminar la actividad.';
    }

    header('Location: ../views/institutions/activities_new.php');
    exit;
}

// === 6) ACCIÓN DESCONOCIDA ===
else {
    header('Location: ../views/institutions/dashboard.php');
    exit;
}