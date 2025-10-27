<?php
require_once __DIR__ . '/../config/config.php';

function get_all_payment_methods(PDO $db): array {
    $sql = "SELECT id_payment_method, name, status FROM payment_methods ORDER BY name";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function get_payment_method_by_id(PDO $db, int $id): ?array {
    $stmt = $db->prepare("SELECT id_payment_method, name, status FROM payment_methods WHERE id_payment_method = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function create_payment_method(PDO $db, string $name): bool {
    $normalized = strtolower(trim($name));
    $check = $db->prepare("SELECT COUNT(*) FROM payment_methods WHERE LOWER(TRIM(name)) = :name");
    $check->execute([':name' => $normalized]);

    if ($check->fetchColumn() > 0) {
        return false;
    }

    $stmt = $db->prepare("INSERT INTO payment_methods (name, status) VALUES (:name, 1)");
    return $stmt->execute([':name' => $name]);
}

function update_payment_method(PDO $db, int $id, string $name, int $status): bool {
    $stmt = $db->prepare("UPDATE payment_methods SET name = :name, status = :status WHERE id_payment_method = :id");
    return $stmt->execute([':name' => $name, ':status' => $status, ':id' => $id]);
}

function delete_payment_method(PDO $db, int $id): bool {
    $stmt = $db->prepare("DELETE FROM payment_methods WHERE id_payment_method = :id");
    return $stmt->execute([':id' => $id]);
}
function get_active_payment_methods(PDO $db): array {
    $stmt = $db->prepare("SELECT id_payment_method, name 
                          FROM payment_methods 
                          WHERE status = 1 
                          ORDER BY name");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
