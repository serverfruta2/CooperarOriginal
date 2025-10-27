<?php
header('Content-Type: application/json');

require_once '../models/DuesModel.php';
require_once '../models/ReceiptModel.php';
session_start();

$action = $_GET['action'] ?? '';

try {
    if ($action === 'pay') {

        // 1️⃣ Validación de POST
        $id_dues = $_POST['id_dues'] ?? null;
        $id_payment_method = $_POST['id_payment_method'] ?? null;
        $id_user = $_SESSION['id_user'] ?? 1;

        if (!$id_dues) {
            echo json_encode(['success' => false, 'message' => 'ID de cuota no especificado']);
            exit;
        }

        if (!$id_payment_method) {
            echo json_encode(['success' => false, 'message' => 'Método de pago no especificado']);
            exit;
        }

        // 2️⃣ Obtener cuota
        $dues = get_dues_by_id($id_dues);
        if (!$dues) {
            echo json_encode(['success' => false, 'message' => 'Cuota no encontrada']);
            exit;
        }

        if ((int)$dues['status'] === 1) {
            echo json_encode(['success' => false, 'message' => 'La cuota ya está pagada']);
            exit;
        }

        // 3️⃣ Crear recibo
        $id_receipt = create_receipt($dues['id_institutions'], 1);
        if (!$id_receipt) {
            echo json_encode(['success' => false, 'message' => 'No se pudo crear el recibo']);
            exit;
        }

        // 4️⃣ Crear detalle de recibo con método de pago
        $detailOk = add_receipt_dts($id_receipt, $id_dues, $id_user, 1, $id_payment_method);
        if (!$detailOk) {
            echo json_encode(['success' => false, 'message' => 'No se pudo crear el detalle del recibo']);
            exit;
        }

        // 5️⃣ Marcar cuota como pagada
        $paidOk = mark_dues_as_paid($id_dues);
        if (!$paidOk) {
            echo json_encode(['success' => false, 'message' => 'No se pudo actualizar el estado de la cuota']);
            exit;
        }

        // 6️⃣ Devolver respuesta JSON
        echo json_encode([
            'success' => true,
            'message' => 'Pago registrado correctamente',
            'id_receipt' => $id_receipt
        ]);
        exit;

    } else {
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error inesperado: ' . $e->getMessage()]);
    exit;
}
