<?php
require_once __DIR__ . '/../config/config.php';

/**
 * Trae la cabecera del recibo
 */
function get_receipt_by_id(PDO $db, int $id_receipt): ?array {
    $stmt = $db->prepare("
        SELECT r.id_receipt, r.receipt_number, r.id_institution, r.status
        FROM receipts r
        WHERE r.id_receipt = :id_receipt
        LIMIT 1
    ");
    $stmt->execute([':id_receipt' => $id_receipt]);
    $receipt = $stmt->fetch(PDO::FETCH_ASSOC);
    return $receipt ?: null;
}

/**
 * Trae todos los detalles del recibo incluyendo:
 * - datos de la cuota
 * - alumno
 * - método de pago
 * - usuario que procesó
 */
function get_receipt_details(PDO $db, int $id_receipt): array {
    $stmt = $db->prepare("

                    SELECT
                        rd.id_receipt_dts,
                        rd.issue_date,
                        rd.id_user,
                        rd.id_payment_method,
                        rd.status AS rd_status,
                        d.id_dues,
                        d.amount,
                        d.start_date AS dues_start_date,
                        d.end_date AS dues_end_date,
                        s.id_person,
                        p.first_name,
                        p.last_name,
                        p.dni,
                        pm.name AS payment_method,
                        u.name AS processed_by,
                        a.name AS activity_name
                    FROM receipt_dts rd
                    JOIN dues d ON rd.id_dues = d.id_dues
                    JOIN subscriptions s ON d.id_subscription = s.id_subscriptions
                    JOIN scheduled_activities sc ON s.id_scheduled_activity = sc.id_scheduled_activity 
                    JOIN activities a ON sc.id_activity = a.id_activity
                    JOIN people p ON s.id_person = p.id_person
                    LEFT JOIN payment_methods pm ON rd.id_payment_method = pm.id_payment_method
                    LEFT JOIN users u ON rd.id_user = u.id_user
                    WHERE rd.id_receipt = :id_receipt


    ");
    $stmt->execute([':id_receipt' => $id_receipt]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/**
 * Trae los datos del alumno por ID
 * Puedes usar tu función existente si estás usando StudentModel
 */
function get_student_by_id(PDO $db, int $id_person): ?array {
    $stmt = $db->prepare("
        SELECT id_person, dni, first_name, last_name, street, number, postal_code, id_contact_type, contact_value, status
        FROM people
        WHERE id_person = :id_person
        LIMIT 1
    ");
    $stmt->execute([':id_person' => $id_person]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
/**
 * Trae el id_person asociado a una cuota (id_dues)
 */
function getPersonByDues(PDO $db, int $id_dues): ?int {
    $stmt = $db->prepare("
        SELECT s.id_person
        FROM dues d
        JOIN subscriptions s ON s.id_subscriptions = d.id_subscription
        WHERE d.id_dues = :id_dues
        LIMIT 1
    ");
    $stmt->execute([':id_dues' => $id_dues]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result['id_person'] ?? null;
}

/**
 * Trae los recibos de un alumno
 * (para listar todos los recibos si alguna vez se necesita)
 */
function get_paid_dues_by_person(PDO $db, int $id_person): array {
    $stmt = $db->prepare("
SELECT 
    d.id_dues,
    d.amount,
    d.start_date AS dues_start_date,
    d.end_date AS dues_end_date,
    d.status AS dues_status,
    
    s.id_person,
    p.first_name,
    p.last_name,
    p.dni,
    
    a.id_activity,
    a.name AS activity_name,
    
    r.id_receipt,
    r.receipt_number,
    rd.issue_date,
    rd.id_user,
    rd.id_payment_method,
    
    i.id_institution AS id_institution_receipt,
    i.name AS institution_name_receipt,
    i.street AS street_receipt,
    i.number AS number_receipt,
    
    i_dues.id_institution AS id_institution_dues,
    i_dues.name AS institution_name_dues,
    i_dues.street AS street_dues,
    i_dues.number AS number_dues
FROM dues d
JOIN subscriptions s ON d.id_subscription = s.id_subscriptions
JOIN scheduled_activities sa ON s.id_scheduled_activity = sa.id_scheduled_activity
JOIN activities a ON sa.id_activity = a.id_activity
JOIN people p ON s.id_person = p.id_person
LEFT JOIN receipt_dts rd ON rd.id_dues = d.id_dues
LEFT JOIN receipts r ON r.id_receipt = rd.id_receipt
LEFT JOIN institutions i ON r.id_institution = i.id_institution
LEFT JOIN institutions i_dues ON d.id_institutions = i_dues.id_institution
WHERE s.id_person = :id_person
  AND d.status = 1
ORDER BY r.id_receipt, d.start_date;

    ");
    $stmt->execute([':id_person' => $id_person]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function get_receipt_by_dues(PDO $db, int $id_dues): ?array {
    $stmt = $db->prepare("
        SELECT rd.id_receipt
        FROM receipt_dts rd
        WHERE rd.id_dues = :id_dues
        LIMIT 1
    ");
    $stmt->execute([':id_dues' => $id_dues]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
function existeRecibo($id_dues) {
    global $db; // tu conexión PDO
    $stmt = $db->prepare("SELECT COUNT(*) FROM receipts WHERE id_dues = ?");
    $stmt->execute([$id_dues]);
    $count = $stmt->fetchColumn();
    return $count > 0;
}
