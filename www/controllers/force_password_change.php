<?php
session_start();
unset($_SESSION['error']);  // Limpiar error viejo
require_once '../models/UserModel.php';

if (empty($_SESSION['id_user']) || empty($_SESSION['must_change_password'])) {
    header('Location: ../views/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../views/change_password.php');
    exit;
}

// Contraseñas sin filtro obsoleto
$newPassword = trim($_POST['new_password'] ?? '');
$confirmPassword = trim($_POST['confirm_password'] ?? '');

// Validaciones
if ($newPassword === '' || $confirmPassword === '') {
    $_SESSION['error'] = "Debe completar ambos campos.";
    header('Location: ../views/change_password.php');
    exit;
}

if ($newPassword !== $confirmPassword) {
    $_SESSION['error'] = "Las contraseñas no coinciden.";
    header('Location: ../views/change_password.php');
    exit;
}

if (mb_strlen($newPassword) < 6) {
    $_SESSION['error'] = "La contraseña debe tener al menos 6 caracteres.";
    header('Location: ../views/change_password.php');
    exit;
}

// Actualizar en BD
$idUser = $_SESSION['id_user'];
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

$actualizado = actualizarPasswordUsuario($idUser, $hashedPassword);
$flagActualizado = actualizarMustChangePassword($idUser, 0);

if ($actualizado && $flagActualizado) {
    unset($_SESSION['must_change_password']);

    $rol = $_SESSION['id_rol'] ?? null;
    switch ($rol) {
        case 1:
            header('Location: ../views/superadmin/dashboardAdmin.php');
            break;
        case 2:
        case 3:
            header('Location: ../views/institutions/dashboard.php');
            break;
        default:
            session_destroy();
            header('Location: ../views/login.php');
            break;
    }
    exit;
} else {
    $_SESSION['error'] = "Error al actualizar la contraseña. Intente nuevamente.";
    header('Location: ../views/change_password.php');
    exit;
}
