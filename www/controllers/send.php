<?php
/**
 * Envía email de activación mediante microservicio FastAPI usando CURL
 */
function enviarActivacion($email, $password) {

    $url = "http://149.56.47.41:8026/confirm";
    $link = "http://149.50.137.127:5010/views/login.php";
    $asunto = "Cooperar ALTA";
    $cuerpo = "
        <p>Hola, tu cuenta ha sido registrada.</p>
        <p><strong>Email:</strong> $email</p>
        <p><strong>Contraseña:</strong> $password</p>
        <p>Podés iniciar sesión desde: <a href='$link'>$link</a></p>
        <p>Requiere cambio de contraseña en el primer inicio</p>
    ";


    $data = [
        "email" => $email,
        "asunto" => $asunto,
        "cuerpo" => $cuerpo
    ];

    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
            'timeout' => 5,
        ]
    ];

    $context  = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === FALSE) {
        $error = error_get_last(); // ← Captura el error del stream
        error_log("Error enviando email de activación a $email");
        error_log("Detalles del error: " . print_r($error, true)); // 👈 Esto muestra por qué falló

        return false;
    }

    $response = json_decode($result, true);
    error_log("Respuesta de FastAPI: " . print_r($response, true));

    return isset($response['estado']) && $response['estado'] === 'ok';
}

function enviarResetPassword($emailDestino, $nuevaPassword) {

    $url = "http://149.56.47.41:8026/confirm";
    $link = "http://149.50.137.127:5010/views/login.php";
    $asunto = "Cooperar - Contraseña restablecida";
    $cuerpo = "
        <p>Hola, tu contraseña ha sido restablecida.</p>
        <p><strong>Email:</strong> $emailDestino</p>
        <p><strong>Nueva contraseña:</strong> $nuevaPassword</p>
        <p>Podés iniciar sesión desde: <a href='$link'>$link</a></p>
        <p>Te recomendamos cambiar la contraseña luego de ingresar.</p>
    ";

    $data = [
        "email" => $emailDestino,
        "asunto" => $asunto,
        "cuerpo" => $cuerpo
    ];

    $options = [
        'http' => [
            'header'  => "Content-Type: application/json\r\n",
            'method'  => 'POST',
            'content' => json_encode($data),
            'timeout' => 5,
        ]
    ];

    $context = stream_context_create($options);
    $result = file_get_contents($url, false, $context);

    if ($result === FALSE) {
        $error = error_get_last();
        error_log("❌ Error enviando correo de restablecimiento a $emailDestino");
        error_log("Detalles: " . print_r($error, true));
        return false;
    }

    $response = json_decode($result, true);
    error_log("📩 Respuesta de FastAPI (reset): " . print_r($response, true));

    return isset($response['estado']) && $response['estado'] === 'ok';
}


?>
