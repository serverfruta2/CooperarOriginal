<?php
session_start();

require_once '../models/UserModel.php';
require_once __DIR__ . '/../views/include/session_check.php';
require_once '../config/config_roles.php';
require_once 'send.php'; // Función enviarActivacion()

// Verificar que el usuario tenga ROL 1 o 2
verificarAcceso([1, 2]);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recoger y sanitizar datos del formulario
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $id_rol = intval($_POST['id_rol']);
            $status = 1; // activo por defecto
            $must_change_password = 1; // Siempre forzamos a 1 en creación

            // Obtener datos de sesión
            $session_id_rol = intval($_SESSION['id_rol']);
            $session_id_institution = $_SESSION['id_institution'] ?? null;

            // Definir institución según rol
            if ($session_id_rol === 1) {
                // Admin global: no pertenece a ninguna institución
                $id_institution = null;
            }elseif ($session_id_rol === 1) {
            // Admin global creando roles 2 o 3
            $id_institution = isset($_POST['id_institution']) ? intval($_POST['id_institution']) : null;
            if (!$id_institution) {
                header('Location: ../views/users/usersAdmin_new.php?error=' . urlencode("Debe seleccionar una institución"));
                exit();
            }
            } elseif ($session_id_rol === 2) {
                // Admin de institución: solo su institución
                $id_institution = intval($session_id_institution);
                // Validar rol permitido para ROL 2
                if (!in_array($id_rol, $rolesPermitidosRol2)) {
                    header('Location: ../views/users/usersAdmin_new.php?error=' . urlencode("Rol no permitido"));
                    exit();
                }
            } else {
                // Otros roles no permitidos
                header('Location: ../views/users/usersAdmin_new.php?error=' . urlencode("Acceso no permitido"));
                exit();
            }

            // Registrar usuario en la base de datos
            $resultado = registrarUsuario($name, $email, $password, $id_rol, $id_institution, $status, $must_change_password);

            if ($resultado === true) {
                // Enviar email de activación
                enviarActivacion($email, $password);
                header('Location: ../views/users/usersAdmin_new.php?success=1');
                exit();
            } else {
                header('Location: ../views/users/usersAdmin_new.php?error=' . urlencode($resultado));
                exit();
            }
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Recoger y sanitizar datos
            $name = trim($_POST['name'] ?? '');
            $id_user = intval($_POST['id_user']);
            $email = trim($_POST['email']);
            $id_rol = intval($_POST['id_rol']);
            $id_institution = intval($_POST['id_institution']);
            $must_change_password = isset($_POST['must_change_password']) ? 1 : 0;

            // Obtener estado actual del usuario antes de actualizar
            $usuarioActual = getUserById($id_user);
            $status = $usuarioActual['status'] ?? 1; // Si no existe, por defecto activo


            $session_id_rol = intval($_SESSION['id_rol']);
            $session_id_institution = $_SESSION['id_institution'] ?? null;

            // Validaciones específicas para ROL 2
            if ($session_id_rol === 2) {
                // Solo puede modificar usuarios de su institución
//                $usuarioActual = getUserById($id_user);

                if (!$usuarioActual || $usuarioActual['id_institution'] != $session_id_institution) {
                    header('Location: ../views/users/users_list.php?error=' . urlencode("No autorizado"));
                    exit();
                }

                // Solo puede asignar roles permitidos
                if (!in_array($id_rol, $rolesPermitidosRol2)) {
                    header('Location: ../views/users/users_list.php?error=' . urlencode("Rol no permitido"));
                    exit();
                }

                // Forzar institución a la del usuario logueado
                $id_institution = intval($session_id_institution);
            }

            // Actualizar usuario en base de datos
            $resultado = actualizarUsuario($id_user, $name, $email, $id_rol, $id_institution, $status);

            if ($resultado === true) {
                header('Location: ../views/users/users_list.php?success=1');
                exit();
            } else {
                header('Location: ../views/users/users_list.php?error=' . urlencode($resultado));
                exit();
            }
        }
        break;

    default:
        header('Location: ../views/users/usersAdmin_new.php');
        exit();
}