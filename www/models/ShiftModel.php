<?php
require_once __DIR__ . '/../config/config.php';

function obtenerTodosLosTurnosActivos(): array {
    $db = conectar();
    $sql = "SELECT id_shift, detail FROM shifts WHERE status = 1";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_all_shifts(PDO $db): array { // Se eliminó el parámetro $id_institution
    $sql = "SELECT id_shift, detail, status
            FROM shifts
            ORDER BY detail";
    // Ya no hay parámetros ni WHERE para id_institution
    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

//Obtener un turno por ID.
function get_shift_by_id(PDO $db, int $id): ?array {
    $stmt = $db->prepare("SELECT id_shift, detail, status FROM shifts WHERE id_shift = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

//Crear un nuevo turno.

function create_shift(PDO $db, string $detail): bool { // Se eliminó el parámetro $id_institution
    // Verificar si el turno ya existe globalmente
    $existingShift = $db->prepare("SELECT COUNT(*) FROM shifts WHERE detail = :detail"); // Condición simplificada
    $existingShift->execute([':detail' => $detail]);
    if ($existingShift->fetchColumn() > 0) {
        return false; // El turno ya existe
    }

    // Se eliminó la columna id_institution de la inserción
    $sql = "INSERT INTO shifts (detail, status) VALUES (:detail, 1)";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':detail' => $detail
    ]);
}
// Actualizar un turno existente.

function update_shift(PDO $db, int $id, string $detail, int $status): bool { // Se eliminó el parámetro $id_institution
    // Se eliminó la actualización de id_institution
    $sql = "UPDATE shifts SET detail = :detail, status = :status WHERE id_shift = :id";
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':detail' => $detail,
        ':status' => $status,
        ':id' => $id
    ]);
}

// Eliminar un turno.
function delete_shift(PDO $db, int $id): bool {
    try {
        $sql = "DELETE FROM shifts WHERE id_shift = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    } catch (PDOException $e) {
        error_log("Error al eliminar turno con ID $id: " . $e->getMessage());
        return false; // Retorna false si hay un error (ej. FK constraint)
    }
}

// Obtener turnos activos, opcionalmente filtrando por institución (incluye globales).
function get_active_shifts(PDO $db): array { // Se eliminó el parámetro $id_institution
    $sql = "SELECT id_shift, detail FROM shifts WHERE status = 1";
    // Ya no hay parámetros ni WHERE para id_institution
    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}