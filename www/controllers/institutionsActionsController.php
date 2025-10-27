<?php 
session_start();
require_once '../config/config.php';
//require_once 'login.php';

if (isset($_SESSION) && isset($_SESSION['id_rol'])) {
    if ($_SESSION['id_rol'] != '1') {
        echo '<script type="text/javascript">';
        echo 'window.location.href="../views/login.php";';
        echo '</script>';
        exit();
    }
} else {
    echo '<script type="text/javascript">';
    echo 'window.location.href="../views/login.php";';
    echo '</script>';
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = $_POST["action"] ?? null;
    $id = $_POST["id"] ?? null;

    if ($action && $id) {
        $conn = conectar();

        if ($action === "activar") {
            $sql = "UPDATE institutions SET status = 1 WHERE id_institution = ?";
        } elseif ($action === "desactivar") {
            $sql = "UPDATE institutions SET status = 0 WHERE id_institution = ?";
        } else {
            echo json_encode(["success" => false, "message" => "Acción no válida"]);
            exit;
        }

        $stmt = $conn->prepare($sql);
        $resultado = $stmt->execute([$id]);

        if ($resultado) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Error al ejecutar la consulta"]);
        }

        cerrarConexion($conn);
    } else {
        echo json_encode(["success" => false, "message" => "Datos incompletos"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Método no permitido"]);
}
?>
