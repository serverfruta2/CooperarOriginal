<?php
session_start();
require_once '../config/config.php';
require_once '../models/PaymentMethodsModel.php';

$db = conectar();
if (!$db) {
    $_SESSION['error'] = 'No se pudo conectar a la base de datos.';
    header('Location: ../views/superadmin/payment_methods.php');
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');

            if ($name === '') {
                $_SESSION['error'] = 'El nombre del método de pago es obligatorio.';
            } else {
                $resultado = create_payment_method($db, $name);
                if ($resultado) {
                    $_SESSION['success'] = 'Método de pago "' . htmlspecialchars($name) . '" creado correctamente.';
                } else {
                    $_SESSION['error'] = 'Ya existe un método de pago con ese nombre.';
                }
            }
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $status = (int)($_POST['status'] ?? 1);

            if ($id === 0 || $name === '') {
                $_SESSION['error'] = 'ID y nombre del método de pago son obligatorios.';
            } else {
                $resultado = update_payment_method($db, $id, $name, $status);
                if ($resultado) {
                    $_SESSION['success'] = 'Método de pago actualizado correctamente.';
                } else {
                    $_SESSION['error'] = 'Error al actualizar el método de pago.';
                }
            }
        }
        break;

    case 'delete':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);

            if ($id === 0) {
                $_SESSION['error'] = 'ID de método de pago inválido.';
            } else {
                $resultado = delete_payment_method($db, $id);
                if ($resultado) {
                    $_SESSION['success'] = 'Método de pago eliminado correctamente.';
                } else {
                    $_SESSION['error'] = 'No se pudo eliminar el método de pago.';
                }
            }
        }
        break;

    default:
        // No hace nada, se carga la vista
        break;
}

header('Location: ../views/superadmin/payment_methods.php');
exit;
