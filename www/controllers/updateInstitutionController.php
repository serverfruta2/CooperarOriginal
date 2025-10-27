<?php
session_start();
require_once '../models/updateInstitutionModel.php';

if (!isset($_POST['id'])) {
    header("Location: ../views/superadmin/institutions_list.php?error=missing_id");
    exit();
}

$id = trim($_POST['id']);
$nombre = trim($_POST['name'] ?? '');
$codigo = trim ($_POST['entity_code'] ?? '');
$calle = trim ($_POST['street'] ?? '');
$numero = trim ($_POST['number'] ?? '');
$departamento = trim ($_POST['apartment'] ?? '');
$piso = trim($_POST['floor'] ?? '');

$exito = actualizarDatosInstitucion($id, $nombre, $codigo, $calle, $numero, $departamento, $piso);

// Redirige con mensaje
if ($exito) {
    header("Location: ../views/superadmin/edit_institutions.php?actualizado=1&id=$id");
} else {
    header("Location: ../views/superadmin/edit_institutions.php?error=1&id=$id");
}
exit();
