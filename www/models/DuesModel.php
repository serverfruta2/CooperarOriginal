<?php
require_once __DIR__ . '/../config/config.php';

function get_dues_by_id($id_dues) {
    $db = conectar();
    $stmt = $db->prepare("SELECT * FROM dues WHERE id_dues = ?");
    $stmt->execute([$id_dues]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function mark_dues_as_paid($id_dues) {
    $db = conectar();
    $stmt = $db->prepare("UPDATE dues SET status = 1 WHERE id_dues = ?");
    return $stmt->execute([$id_dues]);
}
