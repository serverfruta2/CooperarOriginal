<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/DuesModel.php';

function create_receipt($id_institution, $status = 1) {
    $db = conectar();

    // 1️⃣ Obtener el último número de recibo para esa institución
    $stmt = $db->prepare("
        SELECT receipt_number 
        FROM receipts 
        WHERE id_institution = ? 
        ORDER BY id_receipt DESC 
        LIMIT 1
    ");
    $stmt->execute([$id_institution]);
    $last_receipt = $stmt->fetchColumn();

    // 2️⃣ Calcular el siguiente número (por institución)
    if ($last_receipt) {
        // Convertir a entero (elimina ceros a la izquierda)
        $next_number = (int)$last_receipt + 1;
    } else {
        $next_number = 1; // Primer recibo de la institución
    }

    // 3️⃣ Formatear con ceros a la izquierda (9 dígitos)
    $receipt_number = str_pad($next_number, 9, '0', STR_PAD_LEFT);

    // 4️⃣ Insertar el nuevo recibo
    $stmt2 = $db->prepare("
        INSERT INTO receipts (receipt_number, id_institution, status)
        VALUES (?, ?, ?)
    ");
    $stmt2->execute([$receipt_number, $id_institution, $status]);

    // 5️⃣ Retornar el ID del recibo recién creado
    return $db->lastInsertId();
}

function add_receipt_dts($id_receipt, $id_dues, $id_user, $status, $id_payment_method) {
    error_log("datos: " . $id_receipt . "," . $id_dues . "," . $id_user . "," . $status . "," . $id_payment_method);
    $db = conectar();

    try {
        // Iniciar transacción
        $db->beginTransaction();

        // 1️⃣ Insertar el detalle del recibo
        $stmt = $db->prepare("
            INSERT INTO receipt_dts (id_receipt, id_dues, issue_date, id_user, status, id_payment_method)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $id_receipt,
            $id_dues,
            date('Y-m-d'),
            $id_user,
            $status,
            $id_payment_method
        ]);

        // 2️⃣ Actualizar la cuota correspondiente
        $stmt2 = $db->prepare("UPDATE dues SET status = ? WHERE id_dues = ?");
        $stmt2->execute([$status, $id_dues]);

        // 3️⃣ Confirmar todo
        $db->commit();

        return true;
    } catch (Exception $e) {
        // Si algo falla, deshacer los cambios
        $db->rollBack();
        error_log("Error al agregar detalle de recibo: " . $e->getMessage());
        return false;
    }
}

function get_receipt_by_id(PDO $db, int $id_receipt): ?array {
    $stmt = $db->prepare("
        SELECT r.id_receipt, r.receipt_number, r.id_institution, r.status
        FROM receipts r
        WHERE r.id_receipt = :id_receipt
        LIMIT 1
    ");
    $stmt->execute([':id_receipt' => $id_receipt]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}

/**
 * Trae todos los detalles del recibo, incluyendo:
 * - cuota
 * - alumno
 * - método de pago
 * - usuario que procesó
 */
function get_receipt_details(PDO $db, int $id_receipt): array {
    $stmt = $db->prepare("
        SELECT rd.id_receipt_dts, rd.issue_date, rd.id_user, rd.id_payment_method, rd.status AS rd_status,
               d.id_dues, d.amount, d.start_date AS dues_start_date, d.end_date AS dues_end_date,
               s.id_person, p.first_name, p.last_name, p.dni,
               pm.name AS payment_method,
               u.name AS processed_by
        FROM receipt_dts rd
        JOIN dues d ON rd.id_dues = d.id_dues
        JOIN subscriptions s ON d.id_subscription = s.id_subscriptions
        JOIN people p ON s.id_person = p.id_person
        LEFT JOIN payment_methods pm ON rd.id_payment_method = pm.id_payment_method
        LEFT JOIN users u ON rd.id_user = u.id_user
        WHERE rd.id_receipt = :id_receipt
    ");
    $stmt->execute([':id_receipt' => $id_receipt]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
