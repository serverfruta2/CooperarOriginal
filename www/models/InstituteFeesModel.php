<?php
require_once __DIR__ . '/../config/config.php';

function guardarCuotaGeneral($id_institution, $general_fee_value, $start_date, $end_date) {
    $conn = conectar();
    if (!$conn) {
        error_log("No se pudo conectar a la base de datos.");
        return false;
    }
    $status = 1; 
    try {
        $stmt = $conn->prepare("INSERT INTO quots_value (id_institution, quots_value, start_date, end_date, status) VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$id_institution, $general_fee_value, $start_date, $end_date, $status]);
    } catch (PDOException $e) {
        error_log("Error al guardar cuota general: " . $e->getMessage());
        return false;
    }
}
function obtenerCuotaPorId($id) {
    $conn = conectar();
    try {
        $stmt = $conn->prepare("SELECT * FROM quots_value WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener cuota: " . $e->getMessage());
        return false;
    }
}

function actualizarCuotaGeneral($id, $quots_value, $start_date, $end_date) {
    $conn = conectar();
    try {
        $stmt = $conn->prepare("UPDATE quots_value 
                                SET quots_value = ?, start_date = ?, end_date = ?
                                WHERE id = ?");
        return $stmt->execute([$quots_value, $start_date, $end_date, $id]);
    } catch (PDOException $e) {
        error_log("Error al actualizar cuota: " . $e->getMessage());
        return false;
    }
}

function obtenerCuotasPorInstitucion($id_institution) {
    $conn = conectar();
    try {
        $stmt = $conn->prepare("SELECT id, quots_value, start_date, end_date,
                                       CASE WHEN status = 1 THEN 'active' ELSE 'inactive' END AS status
                                  FROM quots_value
                                 WHERE id_institution = ?
                                 ORDER BY id DESC");
        $stmt->execute([$id_institution]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error al obtener cuotas por institución: " . $e->getMessage());
        return [];
    }
}
function desactivarCuota($id) {
    $conn = conectar();
    error_log("Intentando desactivar cuota id=$id"); // para debug
    try {
        $stmt = $conn->prepare("UPDATE quots_value SET status = 0 WHERE id = ?");
        $res = $stmt->execute([$id]);
        return $res;
    } catch (PDOException $e) {
        error_log("Error al desactivar cuota: " . $e->getMessage());
        return false;
    }
}