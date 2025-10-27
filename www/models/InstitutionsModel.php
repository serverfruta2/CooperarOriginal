<?php
require_once __DIR__ . '/../config/config.php';

function obtenerDatosInstitucion() {
    $conecction = conectar();
    if ($conecction) { 
        $sql = "SELECT * FROM institutions";
        $stmt = $conecction->prepare($sql);
        $stmt->execute();
        $instituciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
        cerrarConexion($conecction); 
        return $instituciones;
    } else {
        echo "No se pudo establecer la conexión a la base de datos.<br>";
        return null;
    }
}

function obtenerInstitucionPorId($id) {
    $conexion = conectar();
    if ($conexion) {
        $sql = "SELECT * FROM institutions WHERE id_institution = :id";
        $stmt = $conexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $institucion = $stmt->fetch(PDO::FETCH_ASSOC);
        cerrarConexion($conexion);
        return $institucion;
    }
    return null;
}

function guardarInstitucion($name, $entity_code, $street, $number, $postal_code, $floor, $apartment, $creation_date, $status) {
    $conexion = conectar();
    if ($conexion) {
        $sql = "INSERT INTO institutions (name, entity_code, street, number, postal_code, floor, apartment, creation_date, status) 
                VALUES (:name, :entity_code, :street, :number, :postal_code, :floor, :apartment, :creation_date, :status)";
        
        $stmt = $conexion->prepare($sql);
        
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':entity_code', $entity_code);
        $stmt->bindValue(':street', $street);
        $stmt->bindValue(':number', $number);
        $stmt->bindValue(':postal_code', $postal_code);
        $stmt->bindValue(':floor', $floor);
        $stmt->bindValue(':apartment', $apartment);
        $stmt->bindValue(':creation_date', $creation_date);
        $stmt->bindValue(':status', $status, PDO::PARAM_INT);
        
        $resultado = $stmt->execute();
        cerrarConexion($conexion);
        return $resultado;
    } else {
        return false;
    }
}

function obtenerUltimaInstitucionId() {
    $conn = conectar();
    $stmt = $conn->query("SELECT MAX(id_institution) AS id FROM institutions");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    cerrarConexion($conn);
    return $row['id'] ?? null;
}
function get_all_institutions(PDO $db): array {
    $stmt = $db->query("SELECT id_institution, name FROM institutions ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}