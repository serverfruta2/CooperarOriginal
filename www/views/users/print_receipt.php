<?php
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../models/print_receipt.php';
require_once __DIR__ . '/../include/header.php';


$db = conectar();

// Traer datos del recibo
$receipt = get_receipt_by_id($db, $id_receipt);
if (!$receipt) {
    echo "<div style='color:red;'>Recibo no encontrado</div>";
    exit;
}

// Traer detalles del recibo
$details = get_receipt_details($db, $id_receipt);
if (empty($details)) {
    echo "<div style='color:red;'>No hay detalles para este recibo</div>";
    exit;
}

// Traer datos del alumno (del primer detalle)
$student = get_student_by_id($db, $details[0]['id_person']);
if (!$student) {
    echo "<div style='color:red;'>Estudiante no encontrado</div>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="/views/assets/css/print.css" rel="stylesheet" media="print">

<meta charset="UTF-8">
<title>Recibo <?= htmlspecialchars($receipt['receipt_number']) ?></title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
.recibo { max-width: 800px; margin: auto; padding: 20px; border: 2px solid #000; }
.recibo img { width: 150px; display:block; margin: auto; }
.recibo h2, .recibo h3 { text-align: center; }
.recibo p { margin: 5px 0; }
table { width: 100%; border-collapse: collapse; margin-top: 15px; }
table, th, td { border: 1px solid black; }
th, td { padding: 8px; text-align: center; }
@media print { button { display: none; } }
</style>
</head>
<body>

<div class="recibo">
    <img src="<?= '/views/assets/img/isft177.png' ?>" alt="Logo">
</style>
    <h2>Recibo Nº <?= htmlspecialchars($receipt['receipt_number']) ?></h2>
    <h3>Fecha: <?= htmlspecialchars($details[0]['issue_date']) ?></h3>

    <p><strong>Alumno:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>
    <p><strong>DNI:</strong> <?= htmlspecialchars($student['dni']) ?></p>
    <p><strong>Método de pago:</strong> <?= htmlspecialchars($details[0]['payment_method']?? '—') ?></p>
    <p><strong>Procesado por:</strong> <?= htmlspecialchars($details[0]['processed_by'] ?? '') ?></p>

    <table>
        <thead>
            <tr>
                <th>Monto</th>
                <th>Fecha inicio</th>
                <th>Fecha fin</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($details as $d): ?>
            <tr>
                <td>$ <?= number_format($d['amount'], 2, ',', '.') ?></td>
                <td><?= htmlspecialchars($d['dues_start_date']) ?></td>
                <td><?= htmlspecialchars($d['dues_end_date']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div style="text-align:center; margin-top:20px;">
    <button onclick="window.print()">Imprimir / Descargar PDF</button>
</div>

</body>
</html>
