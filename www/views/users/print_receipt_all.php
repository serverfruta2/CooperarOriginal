<?php
if (!isset($paid_dues) || empty($paid_dues)) {
    echo "<div style='color:red; text-align:center;'>❌ No hay cuotas para mostrar</div>";
    exit;
}

$first = $paid_dues[0];
$grand_total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 25px; color: #000; }
        header { text-align: center; margin-bottom: 30px; }
        .logo { width: 120px; display: block; margin: 0 auto 10px auto; }
        h1 { margin: 0; }
        h2, h3 { margin: 5px 0; text-align: center; }
        .recibo-info { margin-bottom: 20px; }
        .recibo-info p { margin: 4px 0; font-size: 14px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; font-size: 14px; }
        tfoot th { background: #f0f0f0; }
        .total-general {
            border-top: 3px double #000;
            text-align: right;
            font-size: 18px;
            padding-top: 10px;
            margin-top: 40px;
        }
        @media print {
            button { display: none; }
            body { margin: 0; }
        }
        .recibo {
    max-width: 800px;
    margin: auto;
    padding: 20px;
    border: 2px solid #000;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 0 8px rgba(0,0,0,0.2);
}

    </style>
</head>
<body>
<div class="recibo">
    <header>
        <img src="/views/assets/img/isft177.png" class="logo" alt="Logo">
        <h1>Comprobante de Pagos</h1>
    </header>

    <div class="recibo-info">
    <?php
    $institution_name = $first['institution_name_receipt'] ?? $first['institution_name_dues'] ?? '—';
    $street = $first['street_receipt'] ?? $first['street_dues'] ?? '';
    $number = $first['number_receipt'] ?? $first['number_dues'] ?? '';
    ?>
    <h2><?= htmlspecialchars($institution_name) ?></h2>
    <p><strong>Dirección:</strong> <?= htmlspecialchars(trim($street . ' ' . $number)) ?></p>
    <hr>

        <p><strong>Alumno:</strong> <?= htmlspecialchars($student['first_name'] . ' ' . $student['last_name']) ?></p>
        <p><strong>DNI:</strong> <?= htmlspecialchars($student['dni']) ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th>N° Recibo</th>
                <th>Fecha de pago</th>
                <th>Actividad</th>
                <th>Mes cuota correspondiente</th>
                <th>Importe</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($paid_dues as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['receipt_number'] ?? '—') ?></td>
                <td><?= htmlspecialchars(isset($d['issue_date']) ? date('d-m-Y', strtotime($d['issue_date'])) : '—') ?></td>
                <td><?= htmlspecialchars(string: $d['activity_name'] ?? '—') ?></td>
                <td><?= htmlspecialchars(date('d-m-Y', strtotime($d['dues_start_date']))) ?></td>
                <td>$ <?= number_format($d['amount'], 2, ',', '.') ?></td>
            </tr>
            <?php $grand_total += $d['amount']; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" style="text-align:right;">Total general</th>
                <th>$ <?= number_format($grand_total, 2, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>
</div>
<div style="text-align:center; margin-top:30px;">
    <button onclick="window.print()">🖨️ Imprimir / Descargar PDF</button>
</div>

</body>
</html>
