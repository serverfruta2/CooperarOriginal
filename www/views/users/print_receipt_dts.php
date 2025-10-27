<?php
require_once __DIR__ . '/../../config/config.php';

$db = conectar();

// ✅ Recibir id_dues desde GET
$id_dues = $_GET['id_dues'] ?? null;
if (!$id_dues) {
    echo "<div style='color:red;'>Cuota no especificada</div>";
    exit;
}

// ✅ Obtener id_receipt
$receiptRow = get_receipt_by_dues($db, $id_dues);
if (!$receiptRow || empty($receiptRow['id_receipt'])) {
    echo "<div style='color:red;'>No se encontró recibo para esta cuota</div>";
    exit;
}
$id_receipt = $receiptRow['id_receipt'];

// ✅ Obtener id_person desde la cuota
$id_person = getPersonByDues($db, $id_dues);
if (!$id_person) {
    echo "<div style='color:red;'>No se encontró el alumno para esta cuota</div>";
    exit;
}

// ✅ Recibo y detalles
$receipt = get_receipt_by_id($db, $id_receipt);
$details = get_receipt_details($db, $id_receipt);
if (!$receipt || empty($details)) {
    echo "<div style='color:red;'>Recibo o detalles no encontrados</div>";
    exit;
}

// ✅ Alumno
$student = get_student_by_id($db, $id_person);

// ✅ Institución
$institution = obtenerInstitucionPorId($details[0]['id_institution'] ?? 1);

// ✅ Total
$total = array_sum(array_column($details, 'amount'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recibo <?= htmlspecialchars($receipt['receipt_number']) ?></title>
<style>
body { font-family: Arial, sans-serif; margin: 20px; }
.recibo { max-width: 800px; margin: auto; padding: 20px; border: 2px solid #000; }
.recibo img { width: 150px; display:block; margin:auto; }
.recibo h2, .recibo h3 { text-align: center; margin:5px 0; }
.recibo p { margin: 3px 0; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
table, th, td { border: 1px solid black; }
th, td { padding: 8px; text-align: center; }
@media print { button { display: none; } }
</style>
</head>
<body>

<div class="recibo">
    <!-- Logo -->
    <img src="<?= '/views/assets/img/isft177.png' ?>" alt="Logo">

    <!-- Institución -->
    <h2><?= htmlspecialchars($institution['name']) ?></h2>
    <p><strong>Dirección:</strong> <?= htmlspecialchars($institution['street'] . ' ' . $institution['number'] ?? '') ?></p>
    <hr>

    <!-- Recibo -->
    <h3>Recibo Nº <?= htmlspecialchars($receipt['receipt_number']) ?></h3>
    <p><strong>Fecha de pago:</strong> <?= htmlspecialchars(date('d-m-Y', strtotime($details[0]['issue_date']))) ?></p>

    <!-- Alumno -->
    <p><strong>Alumno:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>
    <p><strong>DNI:</strong> <?= htmlspecialchars($student['dni']) ?></p>

    <!-- Detalles del recibo -->
    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Monto</th>
                <th>Fecha correspondiente</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($details as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['activity_name'] ?? '-') ?></td>
                <td>$ <?= number_format($d['amount'], 2, ',', '.') ?></td>
                <td>
                    <?= htmlspecialchars(date('d-m-Y', strtotime($d['dues_start_date']))) ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th>Total</th>
                <th colspan="2">$ <?= number_format($total, 2, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>

    <!-- Método de pago y procesado por -->
    <p><strong>Método de pago:</strong> <?= htmlspecialchars($details[0]['payment_method'] ?? '—') ?></p>
    <p><strong>Procesado por:</strong> <?= htmlspecialchars($details[0]['processed_by'] ?? '—') ?></p>

    <!-- Observaciones -->
    <p><strong>Observaciones:</strong> Pago correspondiente a la cuota indicada. </p>
</div>

<div style="text-align:center; margin-top:20px;">
    <button onclick="window.print()">Imprimir / Descargar PDF</button>
</div>

</body>
</html>
