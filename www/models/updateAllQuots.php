<?php
require_once '../config/config.php';

function actualizarCuotas($quots_value, $id_institution) {
    $db = conectar();
    $db->beginTransaction();

    try {
        // Actualizar las cuotas en la base de datos
        $stmt = $db->prepare("UPDATE dues SET amount = :amount WHERE status = 0 AND id_institutions = :id_institution");
        $stmt->bindParam(':amount', $quots_value);
        $stmt->bindParam(':id_institution', $id_institution);
        $stmt->execute();

        $db->commit();
        return true;
    } catch (PDOException $e) {
        $db->rollBack();
        return false;
    }
}
?>
