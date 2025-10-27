<?php
session_start();

require_once '../models/annexModel.php';
require_once __DIR__ . '/../views/include/session_check.php';

verificarAcceso([2, 3]); // Solo ROL 1 y 2 → Esto valida id_user e id_rol

$id_user = $_SESSION['id_user'];
$id_rol = $_SESSION['id_rol'];

// Cambiar estado (activar/desactivar)
if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'activar') {
        cambiarEstadoAnexo($id, 1);
    } elseif ($action === 'desactivar') {
        cambiarEstadoAnexo($id, 0);
    }

    header("Location: ../views/users/annex_list.php");
    exit();
}

// Guardar nuevo anexo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_annex'])) {
    $name = $_POST['name'] ?? '';
    $street = $_POST['street'] ?? '';
    $number = $_POST['number'] ?? '';
    $is_main = isset($_POST['is_main']) ? 1 : 0;
    $status = 1; // por defecto


    // Obtener la institución activa del usuario desde user_institutions
    $id_institution = obtenerInstitucionDelUsuario($id_user);

    if ($name && $street && $number && $id_institution) {
        $guardado = guardarAnexo($name, $id_institution, $street, $number, $status, $is_main);
        if ($guardado) {
            header('Location: ../views/users/annex_list.php?success=1');
            exit();
        } else {
            header('Location: ../views/users/annex_list.php?error=insert_failed');
            exit();
        }
    } else {
        header('Location: ../views/users/annex_list.php?error=missing_fields');
        exit();
    }
}

// Editar anexo existente
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_annex'])) {
    $id_annex = intval($_POST['id'] ?? 0);
    $name = $_POST['name'] ?? '';
    $street = $_POST['street'] ?? '';
    $number = $_POST['number'] ?? '';
    $is_main = isset($_POST['is_main']) ? 1 : 0;

    if ($id_annex && $name && $street && $number) {
        $actualizado = actualizarAnexo($id_annex, $name, $street, $number,$is_main );
        if ($actualizado) {
            header('Location: ../views/users/annex_list.php?updated=1');
            exit();
        } else {
            header('Location: ../views/users/annex_list.php?error=update_failed');
            exit();
        }
    } else {
        header('Location: ../views/users/annex_list.php?error=missing_fields');
        exit();
    }
}


// Listar anexos (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'listar') {
    header('Content-Type: application/json');

    $anexos = obtenerAnexosSegunRol($id_user, $id_rol);

    echo json_encode($anexos);
    exit();
}

function obtenerAnexosSegunRol($id_user, $id_rol) {
    if (in_array($id_rol,[2, 3])) {
        return obtenerAnexosPorUsuario($id_user);
    } else {
        return obtenerTodosLosAnexos();
    }
}
