<?php
require_once '../../config/config.php'; // o donde tengas la conexión

$conn = conectar();

$sql = "SELECT * FROM users";
$stmt = $conn->prepare($sql);
$stmt->execute();

$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($usuarios);
echo "</pre>";

cerrarConexion($conn);
?>
