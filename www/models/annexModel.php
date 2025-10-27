<?php
require_once __DIR__ . '/../config/config.php';

// Devuelve todos los anexos (annex) asociados a las instituciones
//que están activas y vinculadas al usuario mediante la tabla pivot `user_institutions`.
function obtenerAnexosPorUsuario($id_user) {
    $conn = conectar();
    if (!$conn) {
        error_log("Error de conexión a la base de datos en obtenerAnexosPorUsuario()");
        return [];
    }

    $sql = "
        SELECT a.*, i.name AS institution_name
        FROM annex a
        INNER JOIN institutions i ON a.id_institution = i.id_institution
        INNER JOIN user_institutions ui ON i.id_institution = ui.id_institution
        WHERE ui.id_user = ? AND ui.status = 1
    ";

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([$id_user]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error en obtenerAnexosPorUsuario(): " . $e->getMessage());
        return [];
    }
}


function obtenerInstitucionDelUsuario($id_user) {
    $conn = conectar();
    if (!$conn) {
        error_log("No se pudo conectar a la base de datos.");
        return false;
    }

    $stmt = $conn->prepare("SELECT id_institution FROM user_institutions WHERE id_user = ? AND status = 1 LIMIT 1");
    $stmt->execute([$id_user]);
    return $stmt->fetchColumn();
}

//guardar anexos del formulario
function guardarAnexo($name, $id_institution, $street, $number, $status,$is_main = 0) {
    $conn = conectar();
    if (!$conn) {
        error_log("No se pudo conectar a la base de datos.");
        return false;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO annex (name, id_institution, street, number, status, is_main) VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([$name, $id_institution, $street, $number, $status, $is_main]);
    } catch (PDOException $e) {
        error_log("Error al guardar anexo: " . $e->getMessage());
        return false;
    }
}

//cambiar estado anexo
function cambiarEstadoAnexo($id_annex, $nuevoEstado) {
    $conn = conectar();
    if (!$conn) return false;

    try {
        $stmt = $conn->prepare("UPDATE annex SET status = ? WHERE id_annex = ?");
        return $stmt->execute([$nuevoEstado, $id_annex]);
    } catch (PDOException $e) {
        error_log("Error al cambiar estado del anexo: " . $e->getMessage());
        return false;
    }
}


function actualizarAnexo($id_annex, $name, $street, $number, $is_main) {
    $conn = conectar();
    if (!$conn) return false;

    $sql = "UPDATE annex SET name = ?, street = ?, number = ?, is_main = ?, WHERE id_annex = ?";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([$name, $street, $number, $is_main, $id_annex]);
}

function getAnexoById($id_annex) {
    $conn = conectar();
    if (!$conn) return false;

    $stmt = $conn->prepare("SELECT * FROM annex WHERE id_annex = ?");
    $stmt->execute([$id_annex]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function obtenerAnexosPorInstitucion($id_institution) {
    $conn = conectar();
    if (!$conn) return [];

    $sql = "SELECT * FROM annex WHERE id_institution = ? AND status = 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$id_institution]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}