<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

function verificarAcceso($rolesPermitidos) {
    if (
        !isset($_SESSION['id_user']) || 
        !isset($_SESSION['id_rol']) || 
        !in_array((int)$_SESSION['id_rol'], $rolesPermitidos)
    ) {
        echo '<script type="text/javascript">';
        echo 'window.location.href="../login.php";';
        echo '</script>';
        exit();
    }
}
?>
