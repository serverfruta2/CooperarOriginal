<?php
require_once '../config/config.php';

function getEndDate($id_institution) {
    // Conectar a la base de datos
    $db = conectar(); // Asegúrate de que la función conectar() devuelva la conexión correcta
    
    try {
        // Iniciar transacción
        $db->beginTransaction();

        // Consulta SQL para obtener la última fecha fin
        $query = "SELECT end_date FROM quots_value WHERE id_institution = :id_institution AND status = 1 ORDER BY end_date DESC LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->execute(['id_institution' => $id_institution]);

        // Obtener la última fecha fin registrada
        $last_end_date = $stmt->fetchColumn();

        // Commit de la transacción
        $db->commit();
        
        // Retornar la fecha obtenida o null si no se encuentra
        return $last_end_date;

    } catch (Exception $e) {
        // En caso de error, hacer rollback
        $db->rollBack();
        // Opcional: Registrar el error para depuración
        error_log("Error en getEndDate: " . $e->getMessage());
        return null; // Retornar null si ocurre un error
    }
}
?>
