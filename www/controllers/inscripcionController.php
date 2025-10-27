<?php
require_once __DIR__ . '/../models/PeopleModel.php';
require_once __DIR__ . '/../views/include/session_check.php';

verificarAcceso([2, 3]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $dni = trim($_POST['dni'] ?? '');
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $id_contact_type = $_POST['id_contact_type'] ?? null;
    $contact_value = trim($_POST['contact_value'] ?? '');
    $postal_code = trim($_POST['postal_code'] ?? '');
    $street = trim($_POST['street'] ?? '');
    $number = trim($_POST['number'] ?? '');

    $model = new PeopleModel();

    if (!preg_match('/^\d{8}$/', $dni)) {
        header('Location: ../views/institutions/form_inscripcion.php?error=dni_invalid');
        exit;
    }

    $dni = (int)$dni;
    $number = ($number === '' ? null : (int)$number);

    if (!$dni || !$first_name || !$last_name || !$id_contact_type) {
        header('Location: ../views/institutions/form_inscripcion.php?error=1');
        exit;
    }

    if ($postal_code !== '' && (!ctype_digit($postal_code) || strlen($postal_code) > 4)) {
        echo "<script>
                alert('Código postal inválido.');
                window.location.href = '../views/institutions/form_inscripcion.php';
              </script>";
        exit;
    }

    // Validar contacto
    $tiposContacto = $model->obtenerTiposContacto();
    $contactType = null;
    foreach ($tiposContacto as $tipo) {
        if ($tipo['id'] == $id_contact_type) {
            $contactType = strtolower($tipo['type']);
            break;
        }
    }

    if ($contactType !== null && $contact_value !== '') {
        if ($contactType === 'celular' || $contactType === 'teléfono fijo') {
            $contact_value_numeric = preg_replace('/\D/', '', $contact_value);
            if (!preg_match('/^\d{6,15}$/', $contact_value_numeric)) {
                $error = ($contactType === 'celular') ? 'cell_invalid' : 'phone_invalid';
                header("Location: ../views/institutions/form_inscripcion.php?error=$error");
                exit;
            }
            $contact_value = $contact_value_numeric;
        }
        if ($contactType === 'email' && !filter_var($contact_value, FILTER_VALIDATE_EMAIL)) {
            header("Location: ../views/institutions/form_inscripcion.php?error=email_invalid");
            exit;
        }
    }

    try {
        // 🔹 Verificamos si la persona ya existe
        $id_person = $model->obtenerIdPorDni($dni);

        if (!$id_person) {
            // No existe → la insertamos
            $exito = $model->insertarPersona([
                'dni' => $dni,
                'first_name' => $first_name,
                'last_name' => $last_name,
                'id_contact_type' => $id_contact_type,
                'contact_value' => $contact_value,
                'postal_code' => $postal_code,
                'street' => $street,
                'number' => $number
            ]);

            if (!$exito) {
                header('Location: ../views/institutions/form_inscripcion.php?error=1');
                exit;
            }

            // Obtenemos el ID recién creado
            $id_person = $model->obtenerIdPorDni($dni);
        }

        // 🔹 Insertamos en institution_people aunque ya exista
        $db = $model->getConnection();
        $stmt = $db->prepare("INSERT INTO institution_people (id_person, id_institution) VALUES (:id_person, :id_institution)");
        $stmt->execute([
            ':id_person' => $id_person,
            ':id_institution' => $_SESSION['id_institution']
        ]);

        header("Location: ../views/institutions/post_inscripcion.php?id_person=$id_person");
        exit;

    } catch (PDOException $e) {
        header('Location: ../views/institutions/form_inscripcion.php?error=1');
        exit;
    }

} else {
    header('Location: ../views/institutions/form_inscripcion.php');
    exit;
}
