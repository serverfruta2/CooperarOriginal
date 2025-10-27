<?php
session_start(); // Inicia la sesión para mensajes de éxito/error
require_once '../config/config.php'; // Incluye la conexión a la base de datos
require_once '../models/ShiftModel.php'; // Incluye las funciones del modelo

$db = conectar(); // Obtiene la conexión PDO

$action = $_GET['action'] ?? $_POST['action'] ?? ''; // Determina la acción a realizar

switch ($action) {
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $detail = trim($_POST['detail'] ?? '');
            // Si el id_institution viene vacío, se guarda como NULL (turno global)
           // $id_institution = !empty($_POST['id_institution']) ? (int)$_POST['id_institution'] : null;

            if (empty($detail)) {
                $_SESSION['error'] = 'El detalle del turno es obligatorio.';
            } else {
                try {
                    if (create_shift($db, $detail)) {
                        $_SESSION['success'] = 'Turno "' . htmlspecialchars($detail) . '" creado correctamente.';
                    } else {
                        $_SESSION['error'] = 'Error al crear el turno. Puede que ya exista un turno con ese detalle.';
                    }
                } catch (PDOException $e) {
                    if ($e->getCode() == '23000') { // Código SQLSTATE para violación de unicidad (duplicado)
                        $_SESSION['error'] = 'Ya existe un turno con el detalle "' . htmlspecialchars($detail) . '".';
                    } else {
                        error_log("Error al crear turno: " . $e->getMessage());
                        $_SESSION['error'] = 'Error inesperado al crear el turno.';
                    }
                }
            }
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $detail = trim($_POST['detail'] ?? '');
            $status = (int)($_POST['status'] ?? 0);
            // Si el id_institution viene vacío, se guarda como NULL (turno global)
           // $id_institution = !empty($_POST['id_institution']) ? (int)$_POST['id_institution'] : null;

            if (empty($detail) || $id === 0) {
                $_SESSION['error'] = 'ID y detalle del turno son obligatorios para actualizar.';
            } else {
                try {
                    if (update_shift($db, $id, $detail, $status)) {
                        $_SESSION['success'] = 'Turno "' . htmlspecialchars($detail) . '" actualizado correctamente.';
                    } else {
                        $_SESSION['error'] = 'Error al actualizar el turno. Puede que el turno no exista o el detalle ya esté en uso.';
                    }
                } catch (PDOException $e) {
                    if ($e->getCode() == '23000') { // Código SQLSTATE para violación de unicidad (duplicado)
                        $_SESSION['error'] = 'Ya existe otro turno con el detalle "' . htmlspecialchars($detail) . '".';
                    } else {
                        error_log("Error al actualizar turno: " . $e->getMessage());
                        $_SESSION['error'] = 'Error inesperado al actualizar el turno.';
                    }
                }
            }
        }
        break;

    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id === 0) {
                $_SESSION['error'] = 'ID de turno inválido para eliminar.';
            } else {
                if (delete_shift($db, $id)) {
                    $_SESSION['success'] = 'Turno eliminado correctamente.';
                } else {
                    $_SESSION['error'] = 'Error al eliminar el turno. Asegúrate de que no esté siendo usado en actividades programadas.';
                }
            }
        }
        break;

    default:
        // Si no hay acción específica, no hacemos nada (se carga la vista)
        break;
}

// Siempre redirigir a la vista de gestión de turnos después de una acción
header('Location: ../views/superadmin/shift.php');
exit;