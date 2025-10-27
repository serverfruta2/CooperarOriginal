<?php
session_start();
require_once '../config/config_roles.php';
require_once __DIR__ . '/../models/getLastDate.php';

require_once __DIR__ . '/../models/InstituteFeesModel.php';
require_once __DIR__ . '/../models/updateAllQuots.php';


// Verificar permisos de acceso (solo admins)
if (!isset($_SESSION['id_rol']) || !in_array((int)$_SESSION['id_rol'], [1, 2])) {
    header("Location: ../login.php");
    exit();
}

$action = $_GET['action'] ?? $_POST['action'] ?? null;
$id_institution = $_SESSION['id_institution'] ?? null;

if ($action === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
// Capturar los datos del formulario
//$id_institution = $_POST['id_institution'] ?? null;
$general_fee_value = $_POST['general_fee_value'] ?? null;
$start_date = $_POST['start_date'] ?? null;
$end_date = $_POST['end_date'] ?? null;
$status = 'active';  // Default 'active' if not provided

// Llamar a la función para obtener la última fecha de fin
$last_end_date = getEndDate($id_institution);

//valiacion para la fecha fin y fecha inicio
if (empty($end_date)) {
    echo "<script>
        alert('Por favor, ingrese la fecha de fin.');
        window.location.href = '../views/institutions/quota_list.php';
    </script>";
    exit();
}

// Validar la fecha de inicio
if ($last_end_date && $start_date <= $last_end_date) {
    echo "<script>
        alert('La fecha de inicio debe ser posterior a la última fecha fin registrada ($last_end_date).');
        window.location.href = '../views/institutions/quota_list.php';
    </script>";
    exit();
}

if ($end_date < $start_date) {
    echo "<script>
        alert('La fecha fin no puede ser anterior a la fecha inicio.');
        window.location.href = '../views/institutions/quota_list.php';
    </script>";
    exit();
}


// Validación simple de los datos (puedes agregar más validaciones según sea necesario)
if (!$id_institution || !$general_fee_value || !$start_date || !$status) {
    $_SESSION['error'] = 'Por favor, complete todos los campos requeridos.';
    header("Location: ../views/institutions/quotas.php"); // Redirige al formulario si hay error
    exit();
}

// Guardar la cuota general
if (guardarCuotaGeneral($id_institution, $general_fee_value, $start_date, $end_date)) {
    actualizarCuotas($general_fee_value, $id_institution);
    $_SESSION['success'] = 'Cuota general guardada exitosamente.';
    header("Location: ../views/institutions/quota_list.php"); // Redirige a una página de éxito
    exit();
} else {
    $_SESSION['error'] = 'Error al guardar la cuota general. Intente nuevamente.';
    header("Location: ../views/institutions/quotas.php"); // Redirige al formulario si hay error
    exit();
}

}
// EDITAR CUOTA
if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_fee'] ?? null;
    $quots_value = $_POST['general_fee_value'] ?? null;
    $start_date  = $_POST['start_date'] ?? null;
    $end_date    = $_POST['end_date'] ?? null;

    if (!$id || $quots_value === null || $quots_value === '' || !$start_date) {
        $_SESSION['error'] = 'Complete todos los campos requeridos.';
        header("Location: ../views/institutions/quota_edit.php?id=$id");
        exit();
    }

    $quots_value = floatval($quots_value);

    if (actualizarCuotaGeneral($id, $quots_value, $start_date, $end_date)) {
        actualizarCuotas($quots_value, $id_institution);
        $_SESSION['success'] = 'Cuota actualizada correctamente.';
        header("Location: ../views/institutions/quota_list.php");
        exit();
    } else {
        $_SESSION['error'] = 'Error al actualizar la cuota.';
        header("Location: ../views/institutions/quota_edit.php?id=$id");
        exit();
    }
}

// LISTAR CUOTAS
if ($action === 'list' || !$action) {
    $fees = obtenerCuotasPorInstitucion($id_institution);
    require_once '../views/institutions/quota_list.php';
    exit();
}

// ELIMINAR CUOTA lógico
if ($action === 'deactivate' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_fee'] ?? null;

    error_log("Entrando a deactivate, id_fee recibido: " . ($id ?? 'NULL'));

    if ($id) {
        // Llamamos a la función del modelo para desactivar
        $resultado = desactivarCuota($id);
        error_log("Resultado de desactivarCuota para id=$id: " . ($resultado ? "ok" : "fallo"));
    } else {
        error_log("No se recibió id_fee en POST");
    }

    header("Location: ../views/institutions/quota_list.php");
    exit();
}

?>
