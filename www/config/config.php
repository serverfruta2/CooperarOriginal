<?php
function conectar() {
    $host=getenv("DB_HOST");
    $dbname=getenv("DB_NAME");
    $usuario=getenv("DB_USER");
    $password=getenv("DB_PASSWORD");
    $dbport=getenv("DB_PORT");
    $link = new PDO("mysql:host=$host;port=$dbport;dbname=$dbname", "$usuario", "$password");

    $link->exec("set names utf8");
    return $link;
}

function cerrarConexion($conexion) {
    // Cerrar la conexión
    $conexion = null;
    //echo "Conexión cerrada";
}

?>
