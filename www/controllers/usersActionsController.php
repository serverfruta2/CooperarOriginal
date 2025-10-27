<?php
session_start();

require_once '../config/config.php';
require_once '../models/UserModel.php';

header('Content-Type: application/json');

// Verificar que el usuario tenga permiso (ROL 1 o 2)
if (!isset($_SESSION['id_rol']) || !in_array($_SESSION['id_rol'], [1, 2])) {
    echo json_encode(["success" => false, "message" => "Acceso no autorizado"]);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? null;
    $id = $_POST["id"] ?? null;

    if (!$action || !$id || !is_numeric($id)) {
        echo json_encode(["success" => false, "message" => "Datos inválidos"]);
        exit();
    }

    $resultado = false;
    $error = null;

    try {
        if ($action === "activar") {
            $resultado = activarUsuario((int)$id);
        } elseif ($action === "desactivar") {
            $resultado = desactivarUsuario((int)$id);
        } else {
            echo json_encode(["success" => false, "message" => "Acción no válida"]);
            exit();
        }
    } catch (Exception $e) {
        $error = $e->getMessage();
        // echo 'Excepción capturada: ' . $error; // DEBUG
    }

    if ($resultado) {
        echo json_encode(["success" => true]);
    } else {
        $msg = "No se pudo actualizar el estado";
        if ($error) $msg .= ": " . $error;
        echo json_encode(["success" => false, "message" => $msg]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}
