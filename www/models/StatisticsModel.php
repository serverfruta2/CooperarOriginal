<?php
require_once __DIR__ . '/../config/config.php';

function getPorcentajeTotalPagadoInstitucion($id_institution)
{
    $db = conectar();

    $stmt = $db->prepare("
        SELECT 
            COALESCE(SUM(CASE WHEN d.status = 1 THEN 1 ELSE 0 END),0) AS total_cuotas_pagadas,
            COALESCE(COUNT(d.id_dues),0) AS total_cuotas
        FROM activities a
        JOIN scheduled_activities sa 
            ON sa.id_activity = a.id_activity AND sa.status = 1
        LEFT JOIN subscriptions s 
            ON s.id_scheduled_activity = sa.id_scheduled_activity AND s.status = 1
        LEFT JOIN dues d 
            ON d.id_subscription = s.id_subscriptions
        WHERE a.status = 1
          AND a.id_institution = ?
    ");

    $stmt->execute([$id_institution]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    $total_cuotas = $result['total_cuotas'];
    $total_cuotas_pagadas = $result['total_cuotas_pagadas'];

    $porcentaje_total = ($total_cuotas > 0) ? round(($total_cuotas_pagadas / $total_cuotas) * 100, 2) : 0;

    return [
        'total_cuotas' => $total_cuotas,
        'total_cuotas_pagadas' => $total_cuotas_pagadas,
        'porcentaje_total' => $porcentaje_total
    ];
}

function getCursosConPagosByInstitution($id_institution)
{
    $db = conectar();

    $stmt = $db->prepare("
        SELECT 
            sa.id_scheduled_activity,
            a.name AS curso,
            s.detail AS turno,
            sa.start_date AS start_date,   -- ✅ agregada para el filtro por fecha
            COUNT(DISTINCT subs.id_subscriptions) AS total_inscriptos,
            COALESCE((
                SELECT COUNT(*) 
                FROM dues d
                JOIN subscriptions s2 ON d.id_subscription = s2.id_subscriptions
                WHERE s2.id_scheduled_activity = sa.id_scheduled_activity AND d.status = 1
            ), 0) AS total_cuotas_pagadas,
            COALESCE((
                SELECT COUNT(*) 
                FROM dues d
                JOIN subscriptions s2 ON d.id_subscription = s2.id_subscriptions
                WHERE s2.id_scheduled_activity = sa.id_scheduled_activity
            ), 0) AS total_cuotas,
            COALESCE((
                SELECT SUM(d.amount)
                FROM dues d
                JOIN subscriptions s2 ON d.id_subscription = s2.id_subscriptions
                WHERE s2.id_scheduled_activity = sa.id_scheduled_activity AND d.status = 1
            ), 0) AS total_pagado_pesos,
            CASE 
                WHEN COALESCE((
                    SELECT COUNT(*) 
                    FROM dues d
                    JOIN subscriptions s2 ON d.id_subscription = s2.id_subscriptions
                    WHERE s2.id_scheduled_activity = sa.id_scheduled_activity
                ),0) = 0 THEN 0
                ELSE ROUND(
                    COALESCE((
                        SELECT COUNT(*) 
                        FROM dues d
                        JOIN subscriptions s2 ON d.id_subscription = s2.id_subscriptions
                        WHERE s2.id_scheduled_activity = sa.id_scheduled_activity AND d.status = 1
                    ),0) /
                    COALESCE((
                        SELECT COUNT(*) 
                        FROM dues d
                        JOIN subscriptions s2 ON d.id_subscription = s2.id_subscriptions
                        WHERE s2.id_scheduled_activity = sa.id_scheduled_activity
                    ),0) * 100, 2
                )
            END AS porcentaje_pagado
        FROM activities a
        JOIN scheduled_activities sa 
            ON sa.id_activity = a.id_activity AND sa.status = 1
        JOIN shifts s
            ON sa.id_shift = s.id_shift
        LEFT JOIN subscriptions subs
            ON subs.id_scheduled_activity = sa.id_scheduled_activity AND subs.status = 1
        WHERE a.status = 1
        AND a.id_institution = ?
        GROUP BY a.id_activity, a.name, sa.id_scheduled_activity, s.detail, sa.start_date
        ORDER BY a.name
    ");

    $stmt->execute([$id_institution]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


function getDetalleCurso($id_scheduled_activity)
{
    $db = conectar();

    $stmt = $db->prepare("
        SELECT 
            p.id_person,
            p.dni,
            CONCAT(p.last_name, ', ', p.first_name) AS alumno,
            COUNT(d.id_dues) AS total_cuotas,
            SUM(CASE WHEN d.status = 1 THEN 1 ELSE 0 END) AS cuotas_pagadas,
            ROUND(
                CASE 
                    WHEN COUNT(d.id_dues) = 0 THEN 0
                    ELSE SUM(CASE WHEN d.status = 1 THEN 1 ELSE 0 END) / COUNT(d.id_dues) * 100
                END, 2
            ) AS porcentaje_pagado
        FROM subscriptions s
        JOIN people p ON s.id_person = p.id_person
        LEFT JOIN dues d ON d.id_subscription = s.id_subscriptions
        WHERE s.id_scheduled_activity = ?
        GROUP BY p.id_person, p.dni, p.last_name, p.first_name
        ORDER BY p.last_name, p.first_name

    ");

    $stmt->execute([$id_scheduled_activity]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getInstitutionById($id_institution)
{
    $db = conectar();

    $stmt = $db->prepare("
        SELECT 
            id_institution,
            name,
            entity_code,
            street,
            number,
            postal_code,
            floor,
            apartment,
            creation_date,
            status
        FROM institutions
        WHERE id_institution = ?
          AND status = 1
        LIMIT 1
    ");

    $stmt->execute([$id_institution]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

