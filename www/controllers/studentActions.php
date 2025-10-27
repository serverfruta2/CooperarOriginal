<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../models/StudentModel.php';

$model = new StudentModel();
$action = $_GET['action'] ?? '';

try {
    // ===== BUSCAR ESTUDIANTES =====
    if ($action === 'search') {
        $query = trim($_GET['query'] ?? '');
        if ($query === '') {
            echo json_encode([]);
            exit;
        }

        $results = $model->searchStudents($query);
        echo json_encode($results);
        exit;
    }

    // ===== SUSPENDER ESTUDIANTE =====
    if ($action === 'suspend') {
        $id = intval($_GET['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
            exit;
        }

        $stmt = $model->pdo->prepare("UPDATE people SET status = 0 WHERE id_person = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo json_encode(['success' => true]);
        exit;
    }

    // ===== ACTIVAR ESTUDIANTE =====
    if ($action === 'activate') {
        $id = intval($_GET['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'ID inválido']);
            exit;
        }

        $stmt = $model->pdo->prepare("UPDATE people SET status = 1 WHERE id_person = :id");
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        echo json_encode(['success' => true]);
        exit;
    }

    // ===== ACTUALIZAR ESTUDIANTE =====
    if ($action === 'update') {
        $id_person = intval($_POST['id_person'] ?? 0);
        $dni = trim($_POST['dni'] ?? '');
        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');
        $street = trim($_POST['street'] ?? '');
        $number = trim($_POST['number'] ?? '');
        $postal_code = trim($_POST['postal_code'] ?? '');
        $id_contact_type = intval($_POST['id_contact_type'] ?? 0);
        $contact_value = trim($_POST['contact_value'] ?? '');

        if (!preg_match('/^\d+$/', $dni)) {
            echo json_encode(['success' => false, 'message' => 'El DNI debe contener solo números']);
            exit;
        }


        if (!$id_person || !$dni || !$first_name || !$last_name || !$id_contact_type) {
            echo json_encode(['success' => false, 'message' => 'Faltan datos obligatorios']);
            exit;
        }

        $updated = $model->updateStudent([
            'id_person' => $id_person,
            'dni' => $dni,
            'first_name' => $first_name,
            'last_name' => $last_name,
            'street' => $street,
            'number' => $number,
            'postal_code' => $postal_code,
            'id_contact_type' => $id_contact_type,
            'contact_value' => $contact_value
        ]);

        if ($updated) {
                $redirect = "../users/student_card.php?id=$id_person&msg=updated";
                echo json_encode([
                'success' => true,
                'message' => 'Estudiante editado exitosamente',
                'redirect' => $redirect
            ]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error al actualizar']);
        }
        exit;
    }

    echo json_encode(['error' => 'Acción no válida']);
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
