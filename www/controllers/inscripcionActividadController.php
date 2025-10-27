<?php
require_once __DIR__ . '/../models/SubscriptionModel.php';
require_once __DIR__ . '/../views/include/session_check.php';
require_once '../models/insertQuots.php';

verificarAcceso([2, 3]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_person = $_POST['id_person'] ?? null;
    $id_scheduled_activity = $_POST['id_scheduled_activity'] ?? null;

    if (!$id_person || !$id_scheduled_activity) {
        header('Location: ../views/institutions/form_inscribir_actividad.php?error=1&id_person=' . urlencode($id_person));
        exit;
    }
    $model = new SubscriptionModel();

    try {
        //$exito = $model->crearSuscripcion((int)$id_person, (int)$id_scheduled_activity);

        $subscriptionId = $model->crearSuscripcion((int)$id_person, (int)$id_scheduled_activity);
        if ($subscriptionId) {
            $insertadas = insertarCuotas($subscriptionId, (int)$_SESSION['id_institution']);
            header('Location: ../views/institutions/form_inscripcion.php?success=1');
            exit;
        } else {
            // Falló el INSERT (puede ser por restricción o error silencioso)
            header('Location: ../views/institutions/form_inscribir_actividad.php?id_person=' . urlencode($id_person) . '&error=2');
            exit;
        }

    } catch (PDOException $e) {
        // Logea el error para revisarlo luego en /var/log/apache2/error.log
        error_log('Error en crearSuscripcion: ' . $e->getMessage());
        header('Location: ../views/institutions/form_inscribir_actividad.php?id_person=' . urlencode($id_person) . '&error=3');
        exit;
    }

} else {
    header('Location: ../views/institutions/form_inscripcion.php');
    exit;
}
