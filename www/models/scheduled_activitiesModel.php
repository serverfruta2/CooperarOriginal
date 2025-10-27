<?php
require_once __DIR__ . '/../config/config.php';

function obtenerCronogramaPorInstitucion($id_institution): array {
    $db = conectar();
    $sql = "
        SELECT 
            a.name AS nombre_actividad, 
            s.detail AS turno, 
            sa.start_date, 
            sa.end_date,
            annex.name AS sede
        FROM scheduled_activities sa
        JOIN activities a ON sa.id_activity = a.id_activity
        JOIN shifts s ON sa.id_shift = s.id_shift
        JOIN annex ON sa.id_annex= annex.id_annex
        WHERE sa.status = 1 AND a.id_institution = ?
        ORDER BY sa.start_date DESC
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute([$id_institution]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
