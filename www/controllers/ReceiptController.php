<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/print_receipt.php';
require_once __DIR__ . '/../models/student_debts.php';
require_once __DIR__ . '/../models/InstitutionsModel.php';
require_once __DIR__ . '/../models/StatisticsModel.php';


session_start();

$action = $_GET['action'] ?? '';

try {
    if ($action === 'print') {

        // ✅ Recibir el id_dues desde la URL
        $id_dues = $_GET['id_dues'] ?? null;
        if (!$id_dues) {
            echo "<div style='color:red;'>Cuota no especificada</div>";
            exit;
        }

        $db = conectar();

        // ✅ Obtener id_receipt usando la función del modelo
        $receiptRow = get_receipt_by_dues($db, $id_dues);
        if (!$receiptRow || empty($receiptRow['id_receipt'])) {
            echo "<div style='color:red;'>No se encontró recibo para esta cuota</div>";
            exit;
        }
        $id_receipt = $receiptRow['id_receipt'];

        // ✅ Obtener id_person desde la cuota
        $id_person = getPersonByDues($db, $id_dues);
        if (!$id_person) {
            echo "<div style='color:red;'>No se encontró el alumno para esta cuota</div>";
            exit;
        }

        // ✅ Validar que exista el recibo
        $receipt = get_receipt_by_id($db, $id_receipt);
        if (!$receipt) {
            echo "<div style='color:red;'>Recibo no encontrado</div>";
            exit;
        }

        // ✅ Validar que haya detalles del recibo
        $details = get_receipt_details($db, $id_receipt);
        if (empty($details)) {
            echo "<div style='color:red;'>No hay detalles para este recibo</div>";
            exit;
        }

        // ✅ Traer datos del estudiante
        $student = get_student_by_id($db, $id_person);
        if (!$student) {
            echo "<div style='color:red;'>Estudiante no encontrado</div>";
            exit;
        }

        // Ya obtuviste $id_receipt
        $id_receipt = $receiptRow['id_receipt'];


        // ✅ Incluir la vista para imprimir
        include __DIR__ . '/../views/users/print_receipt.php';
        exit;
    }
    if ($action === 'print_detailed') {
        $id_dues = $_GET['id_dues'] ?? null;
        if (!$id_dues) { 
            exit('Cuota no especificada'); 
        }

        $db = conectar();

        $receiptRow = get_receipt_by_dues($db, $id_dues);
        $id_receipt = $receiptRow['id_receipt'] ?? null;
        if (!$id_receipt) { 
            exit('Recibo no encontrado'); 
        }

        $details = get_receipt_details($db, $id_receipt);

        $student = get_student_by_id($db, $details[0]['id_person']);

        $institution = obtenerInstitucionPorId($details[0]['id_institution'] ?? 1); // default 1

        include __DIR__ . '/../views/users/print_receipt_dts.php';
        exit;
    }
 if ($action === 'print_all') {
    $id_person = $_GET['id_person'] ?? null;
    if (!$id_person) exit("Alumno no especificado.");

    $db = conectar();
    $paid_dues = get_paid_dues_by_person($db, $id_person);

    if (empty($paid_dues)) exit("No hay cuotas pagadas.");

    $student = [
        'first_name' => $paid_dues[0]['first_name'],
        'last_name'  => $paid_dues[0]['last_name'],
        'dni'        => $paid_dues[0]['dni']
    ];

    $total = array_sum(array_column($paid_dues, 'amount'));

    include __DIR__ . '/../views/users/print_receipt_all.php';
    exit;
    }
if ($action === 'print_institution') {
    $id_institution = $_GET['id_institution'] ?? null;
    if (!$id_institution) exit("Institución no especificada.");

    $db = conectar();

    // Filtros opcionales
    $turno = $_GET['turno'] ?? null;
    $startDate = $_GET['start_date'] ?? null;
    $endDate = $_GET['end_date'] ?? null;

    // Traer datos de la institución
    $institution = getInstitutionById($id_institution);

    // Traer los cursos y pagos filtrados
    require_once __DIR__ . '/../models/StatisticsModel.php';
    $pagosPorCurso = getCursosConPagosByInstitution($id_institution);

    // Aplicar filtros manualmente si existen
    if ($turno || $startDate || $endDate) {
        $pagosPorCurso = array_filter($pagosPorCurso, function($curso) use ($turno, $startDate, $endDate) {
            $rowTurno = $curso['turno'] ?? '';
            $rowFecha = $curso['start_date'] ?? null;

            if ($turno && $rowTurno !== $turno) return false;
            if ($startDate && $rowFecha < $startDate) return false;
            if ($endDate && $rowFecha > $endDate) return false;

            return true;
        });
    }

    $porcentajeInstitucion = getPorcentajeTotalPagadoInstitucion($id_institution);

    include __DIR__ . '/../views/institutions/print_institution.php';
    exit;
}



    echo "<div style='color:red;'>Acción no válida</div>";
} catch (Exception $e) {
    error_log("❌ Error en ReceiptController: " . $e->getMessage());
    echo "<div style='color:red;'>Error inesperado: " . htmlspecialchars($e->getMessage()) . "</div>";
}
