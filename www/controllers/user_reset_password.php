<?php
require_once __DIR__ . '/../views/include/session_check.php';

verificarAcceso([1, 2]);

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Método no permitido']);
    exit;
}

if (!isset($_POST['id'], $_POST['email']) || empty($_POST['id']) || empty($_POST['email'])) {
    echo json_encode(['status' => 'error', 'message' => 'Datos incompletos']);
    exit;
}

$id_user = intval($_POST['id']);
$email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo json_encode(['status' => 'error', 'message' => 'Email inválido']);
    exit;
}

require_once '../models/UserModel.php';
require_once __DIR__ . '/send.php'; // Aquí está la función enviarActivacion

$nuevaContrasena = 'nueva123';
$hashedPassword = password_hash($nuevaContrasena, PASSWORD_DEFAULT);

// Actualizar la contraseña en BD
$resultado = resetPasswordUsuario($id_user, $hashedPassword);

// Nuevo paso: marcar que debe cambiarla
$marcarCambio = actualizarMustChangePassword($id_user, 1);

if (!$resultado) {
    echo json_encode(['status' => 'error', 'message' => 'No se pudo restablecer la contraseña']);
    exit;
}

// Enviar correo con la nueva contraseña
$correoEnviado = enviarResetPassword($email, $nuevaContrasena);

if (!$correoEnviado) {
    echo json_encode(['status' => 'error', 'message' => 'Contraseña restablecida, pero no se pudo enviar el correo']);
    exit;
}

echo json_encode(['status' => 'success', 'message' => 'Contraseña restablecida y correo enviado correctamente']);
