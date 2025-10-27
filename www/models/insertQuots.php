<?php
require_once '../config/config.php';

function insertarCuotas($id_subscription, $id_institution) {
    $db = conectar();
    $db->beginTransaction();

    try {
        // 1) Obtener el monto vigente
        $stmt = $db->prepare("
            SELECT quots_value
            FROM quots_value
            WHERE id_institution = :id_institution
            ORDER BY start_date DESC
            LIMIT 1
        ");
        $stmt->execute([':id_institution' => $id_institution]);
        $monto = $stmt->fetchColumn();
        if ($monto === false) {
            $db->rollBack();
            return "No se encontró un monto vigente para la institución";
        }

        // 2) Obtener las fechas de la actividad
        $stmt2 = $db->prepare("
            SELECT sa.start_date, sa.end_date
            FROM scheduled_activities sa
            JOIN subscriptions s ON s.id_scheduled_activity = sa.id_scheduled_activity
            WHERE s.id_subscriptions = :id_subscription
            LIMIT 1
        ");
        $stmt2 = $db->prepare("
            SELECT sa.start_date, sa.end_date
            FROM scheduled_activities sa
            JOIN subscriptions s ON s.id_scheduled_activity = sa.id_scheduled_activity
            WHERE s.id_subscriptions = :id_subscription
            LIMIT 1
        ");
        $stmt2->execute([':id_subscription' => $id_subscription]);
        $fechas = $stmt2->fetch(PDO::FETCH_ASSOC);
        if (!$fechas) {
            $db->rollBack();
            return "No se encontraron fechas para la suscripción";
        }

        $ini = new DateTime($fechas['start_date']);
        $fin = new DateTime($fechas['end_date']);

        // 3) Calcular el primer día 10 >= start_date
        $cursor = (clone $ini)->setDate((int)$ini->format('Y'), (int)$ini->format('m'), 10);
        if ($cursor < $ini) {
            $cursor->modify('+1 month')->setDate((int)$cursor->format('Y'), (int)$cursor->format('m'), 10);
        }

        // 4) Preparar el INSERT evitando duplicados
        $ins = $db->prepare("
            INSERT INTO dues (id_subscription, id_institutions, amount, start_date, end_date, status)
            VALUES (:id_subscription, :id_institutions, :amount, :start_date, :end_date, :status)");

        $count = 0;
        while ($cursor <= $fin) {
            $start10 = $cursor->format('Y-m-d');
            $end10   = (clone $cursor)->modify('+1 month')->format('Y-m-d');

            $ins->execute([
                ':id_subscription' => $id_subscription,
                ':id_institutions'  => $id_institution,
                ':amount'          => $monto,
                ':start_date'      => $start10,
                ':end_date'        => $end10,
                ':status'          => 0
            ]);

            // Si insertó (rowCount = 1), contar
            $count += $ins->rowCount();

            // Avanzar al siguiente mes (día 10)
            $cursor->modify('+1 month')->setDate((int)$cursor->format('Y'), (int)$cursor->format('m'), 10);
        }

        $db->commit();
        return $count;

    } catch (PDOException $e) {
        $db->rollBack(); // Revertir cualquier cambio en caso de error
        return "Error en la inserción de cuotas";
    }
}
?>
