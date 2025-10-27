<?php
session_start();
require_once '../models/UserModel.php';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
error_log("✅ loginController.php ejecutado");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        // Obtenemos al usuario por su email
        $user = getUserForLogin($email); 

        if ($user) {
            if ($user['status'] == 1) {
                if (password_verify($password, $user['password'])) {
                    // Guardamos en la sesión los datos necesarios (USAR LAS CLAVES CORRECTAS)
                    $_SESSION['id_user'] = $user['id_user']; // <== CORREGIDO
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['id_rol'] = $user['id_rol'];
                    $_SESSION['id_institution'] = $user['id_institution'] ?? null;
                    $_SESSION['name'] = $user['name'];

                // Si el usuario debe cambiar la contraseña, redirigimos a la página para ello

                    if ((int)$user['must_change_password'] === 1) {
                            $_SESSION['must_change_password'] = 1;  // Para controlar acceso a esa página
                            echo json_encode([
                                'status' => 'success',
                                'redirect_url' => '../views/change_password.php'
                            ]);
                            exit;
                        }                                  


                    $rol = (int)$user['id_rol'];

                    // Redirigimos según el rol
                    switch ($rol) {
                        case 1:
                            echo json_encode(['status' => 'success', 'redirect_url' => '../views/superadmin/dashboardAdmin.php']);
                            break;
                        case 2:
                        case 3:
                            echo json_encode(['status' => 'success', 'redirect_url' => '../views/institutions/dashboard.php']);
                            break;
                        default:
                            echo json_encode(['status' => 'error', 'message' => 'Rol no autorizado.']);
                            break;
                    }
                    exit;
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Contraseña incorrecta']);
                    exit;
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Usuario inactivo']);
                exit;
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No se encontró un usuario con ese correo']);
            exit;
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Debe completar todos los campos']);
        exit;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Acceso no permitido.']);
    exit;
}
