<?php
require_once '../config/config.php';
require_once '../models/InstitutionsModel.php';
require_once '../models/UserModel.php';
require_once 'send.php'; // función enviarActivacion()

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = $_POST['name'] ?? '';
    $entity_code  = $_POST['entity_code'] ?? '';
    $street       = $_POST['street'] ?? '';
    $number       = $_POST['number'] ?? '';
    $postal_code  = $_POST['postal_code'] ?? '';
    $floor        = $_POST['floor'] ?? '';
    $apartment    = $_POST['apartment'] ?? '';
    $creation_date = date('Y-m-d');
    $status = 1;
    $must_change_password = 1;

        $number = trim($_POST['number'] ?? '');

    if ($number !== '') {
        // Si hay algo escrito, debe ser un número entero positivo
        if (!ctype_digit($number) || (int)$number <= 0) {
            header("Location: ../views/superadmin/institutions_new.php?error=number_invalid");
            exit();
        }
        $number = (int)$number; // convertir a entero seguro
    } else {
        $number = null; // si está vacío, enviamos NULL a la BD
    }

    // Validar que sea numérico y tenga máximo 4 dígitos
    if (!preg_match('/^\d{1,4}$/', $postal_code)) {
    header("Location: ../views/superadmin/institutions_new.php?error=postal_invalid");
     exit();
    }
    // Email y contraseña del nuevo usuario
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

     if (emailExiste($email)) {
        header("Location: ../views/superadmin/institutions_new.php?error=email_exists");
        exit();
    }

    if ($name && $entity_code) {
        $resultado = guardarInstitucion($name, $entity_code, $street, $number, $postal_code, $floor, $apartment, $creation_date, $status);
        if ($resultado) {
           //Nuevo: crear el usuario vinculado
            $id_institution = obtenerUltimaInstitucionId();
            if ($email && $password && $id_institution) {
                registrarUsuario($name, $email, $password, 2, $id_institution, 0, $must_change_password);
            }
                if ($resultado === true) {
                    // Enviar email de activación
                    if (enviarActivacion($email, $password)) {
                        error_log("✅ Email de activación enviado a $email");
                    } else {
                        error_log("⚠ Usuario registrado pero falló el envío de email a $email");
                    }

            header("Location: ../views/superadmin/institutions_list.php?success=1");
            exit();
        }else {
                error_log("❌ Error al registrar usuario: $resultado");
                header('Location: ../views/users/usersAdmin_new.php?error=' . urlencode($resultado));
                exit();
            }
            header("Location: ../views/superadmin/institutions_list.php?success=1");
            exit();
        }
        else {
            header("Location: ../views/superadmin/institutions_new.php?error=1");
            exit();
        }
    } else {
        header("Location: ../views/superadmin/institutions_new.php?error=2");
        exit();
    }
}
