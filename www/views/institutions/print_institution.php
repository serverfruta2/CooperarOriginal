<?php
if (!isset($pagosPorCurso) || empty($pagosPorCurso)) {
    echo "<div style='color:red; text-align:center;'>❌ No hay cursos para mostrar</div>";
    exit;
}

$grand_total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalles de la Institución - <?= htmlspecialchars($institution['name']) ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; color: #000; }
        header { text-align: center; margin-bottom: 30px; }
        .logo { width: 120px; display: block; margin: 0 auto 10px auto; }
        h1, h2 { margin: 5px 0; text-align: center; }
        .institution-info { margin-bottom: 20px; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: center; font-size: 14px; }
        th { background-color: #f2f2f2; }
        tfoot th { background: #ddd; }
        @media print { button { display: none; } body { margin: 0; } }
        .recibo { max-width: 900px; margin: auto; padding: 20px; border: 2px solid #000; border-radius: 8px; background: #fff; box-shadow: 0 0 8px rgba(0,0,0,0.2); }
    </style>
</head>
<body>
<div class="recibo">
    <header>
        <img src="/views/assets/img/isft177.png" class="logo" alt="Logo">
        <h1>Detalles de la Institución</h1>
    </header>

    <div class="institution-info">
        <h2><?= htmlspecialchars($institution['name']) ?></h2>
        <p>
            Dirección: <?= htmlspecialchars(trim($institution['street'] . ' ' . $institution['number'])) ?><br>
            Código Postal: <?= htmlspecialchars($institution['postal_code']) ?><br>
        </p>
        <p><strong>Porcentaje total de cuotas pagadas:</strong> <?= $porcentajeInstitucion['porcentaje_total'] ?>%</p>
    </div>

    <h2>Estadísticas por Curso</h2>
    <table>
        <thead>
            <tr>
                <th>Curso</th>
                <th>Turno</th>
                <th>Total inscriptos</th>
                <th>Cuotas pagadas</th>
                <th>Total cuotas</th>
                <th>% Pagado</th>
                <th>Total en pesos</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pagosPorCurso as $curso): ?>
                <tr>
                    <td><?= htmlspecialchars($curso['curso']) ?></td>
                    <td><?= htmlspecialchars($curso['turno']) ?></td>
                    <td><?= $curso['total_inscriptos'] ?></td>
                    <td><?= $curso['total_cuotas_pagadas'] ?></td>
                    <td><?= $curso['total_cuotas'] ?></td>
                    <td><?= $curso['porcentaje_pagado'] ?>%</td>
                    <td>$<?= number_format($curso['total_pagado_pesos'], 2, ',', '.') ?></td>
                </tr>
                <?php $grand_total += $curso['total_pagado_pesos']; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" style="text-align:right;">Total general en $</th>
                <th>$<?= number_format($grand_total, 2, ',', '.') ?></th>
            </tr>
        </tfoot>
    </table>
</div>

<div style="text-align:center; margin-top:30px;">
    <button onclick="window.print()">🖨️ Imprimir / Descargar PDF</button>
</div>
</body>
</html>
