<?php
require_once __DIR__ . '/../config/config.php';

function getInstallments($id_person) {
    try {
        $conexion = conectar();

        if (!$conexion) {
            throw new Exception("❌ No se pudo establecer la conexión a la base de datos.");
        }

        $sql = "
            SELECT
                -- DUES
                d.id_dues             AS dues_id_dues,
                d.id_subscription     AS dues_id_subscription,
                d.id_institutions     AS dues_id_institutions,
                d.amount              AS dues_amount,
                d.start_date          AS dues_start_date,
                d.end_date            AS dues_end_date,
                d.status              AS dues_status,

                -- SUBSCRIPTIONS
                s.id_subscriptions        AS s_id_subscription,
                s.id_scheduled_activity   AS s_id_scheduled_activity,
                s.id_person               AS s_id_person,

                -- SCHEDULED_ACTIVITIES
                sa.id_scheduled_activity  AS sa_id_scheduled_activity,
                sa.id_activity            AS sa_id_activity,

                -- ACTIVITIES
                a.id_activity             AS a_id_activity,
                a.name                    AS a_name,
                a.id_institution          AS a_id_institution,

                -- INSTITUTIONS
                i.id_institution          AS i_id_institution,
                i.name                    AS i_name,

                -- PEOPLE
                p.id_person               AS p_id_person,
                p.first_name              AS p_first_name,
                p.dni                     AS p_dni

            FROM dues d
            INNER JOIN subscriptions s
                ON s.id_subscriptions = d.id_subscription
            INNER JOIN scheduled_activities sa
                ON sa.id_scheduled_activity = s.id_scheduled_activity
            INNER JOIN activities a
                ON a.id_activity = sa.id_activity
            INNER JOIN institutions i
                ON i.id_institution = a.id_institution
            INNER JOIN people p
                ON p.id_person = s.id_person
            WHERE p.id_person = :id_person
            ORDER BY d.id_dues;
        ";

        $stmt = $conexion->prepare($sql);
        $stmt->bindValue(':id_person', $id_person, PDO::PARAM_INT);
        $stmt->execute();

        $installments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        cerrarConexion($conexion);

        return $installments ?: []; // retorna array vacío si no hay resultados

    } catch (PDOException $e) {
        // Error de base de datos (sintaxis SQL, conexión, etc.)
        error_log("⚠️ Error PDO en getInstallments(): " . $e->getMessage());
        echo "Error al consultar los datos: " . htmlspecialchars($e->getMessage()) . "<br>";
        return null;
    } catch (Exception $e) {
        // Errores generales
        error_log("⚠️ Error general en getInstallments(): " . $e->getMessage());
        echo "Error: " . htmlspecialchars($e->getMessage()) . "<br>";
        return null;
    }
}
function getInstallmentsWithReceipt($id_person) {
    $db = conectar();
    $sql = "
        SELECT
            d.id_dues AS dues_id_dues,
            d.amount AS dues_amount,
            d.start_date AS dues_start_date,
            d.end_date AS dues_end_date,
            d.status AS dues_status,
            s.id_person AS s_id_person,
            p.first_name AS p_first_name,
            p.last_name AS p_last_name,
            p.dni AS p_dni,
            a.name AS a_name,
            i.name AS i_name,
            rd.id_receipt
        FROM dues d
        INNER JOIN subscriptions s ON s.id_subscriptions = d.id_subscription
        INNER JOIN people p ON s.id_person = p.id_person
        INNER JOIN scheduled_activities sa ON sa.id_scheduled_activity = s.id_scheduled_activity
        INNER JOIN activities a ON a.id_activity = sa.id_activity
        INNER JOIN institutions i ON i.id_institution = a.id_institution
        LEFT JOIN receipt_dts rd ON rd.id_dues = d.id_dues
        WHERE s.id_person = :id_person
        ORDER BY d.id_dues
    ";
    $stmt = $db->prepare($sql);
    $stmt->execute([':id_person' => $id_person]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>
