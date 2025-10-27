<?php
require_once __DIR__ . '/../config/config.php';

function actualizarDatosInstitucion($id, $nombre, $codigo, $calle, $numero, $departamento, $piso){
    $conexion = conectar();
    if (!$conexion) {
        error_log('No se pudo conectar a la base de datos.');
        return false;
    }
    try {
        // Convertir NULL a string vacío para evitar problemas con bindParam
        $departamento = $departamento ?? '';
        $piso = $piso ?? '';

        $sql1 = "UPDATE institutions SET 
                    name = :name,
                    entity_code = :entity_code,
                    street = :street,
                    number = :number,
                    apartment = :apartment,
                    floor = :floor
                WHERE id_institution = :id"; 

        $stmt = $conexion->prepare($sql1);
        $stmt->bindParam(':name', $nombre);
        $stmt->bindParam(':entity_code', $codigo);
        $stmt->bindParam(':street', $calle);
        $stmt->bindParam(':number', $numero);
        $stmt->bindParam(':apartment', $departamento);
        $stmt->bindParam(':floor', $piso);
        $stmt->bindParam(':id', $id);

        $resultado = $stmt->execute();
        cerrarConexion($conexion);
        return $resultado;

    } catch (PDOException $e) {
        error_log('Error al actualizar la institución: ' . $e->getMessage());
        return false;
    }
}
?>