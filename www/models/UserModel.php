<?php
require_once __DIR__ . '/../config/config.php';

// Solo obtiene usuario desde tabla users (la que ya tenías)
function getUserByEmail($email) {
    $conn = conectar();

    $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    cerrarConexion($conn);

    return $user;
}

// ✅ Para el login → con info de user_institutions (INCLUYE id_institution)
function getUserForLogin($email) {
    $conn = conectar();

    $sql = "SELECT 
                u.id_user,
                u.name, 
                u.email, 
                u.password, 
                u.status, 
                u.id_rol,
                must_change_password,
                ui.id_institution
            FROM users u
            LEFT JOIN user_institutions ui ON u.id_user = ui.id_user
            WHERE u.email = :email
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    cerrarConexion($conn);

    return $user;
}



function obtenerDatosUsuarios($id_rol_session, $id_institution_session = null) {
    $conn = conectar();

    $sql = "SELECT 
                u.id_user,
                u.name, 
                u.email, 
                u.creation_date, 
                u.status, 
                ui.id_rol AS user_rol, 
                ui.id_institution,
                r.rol_type AS rol_type
            FROM users u
            LEFT JOIN roles AS r ON r.id_rol = u.id_rol
            LEFT JOIN user_institutions ui ON u.id_user = ui.id_user";

    if ($id_rol_session == 2 && $id_institution_session != null) {
        // Si es ROL 2: solo usuarios de su institución
        $sql .= " WHERE ui.id_institution = :id_institution";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id_institution', $id_institution_session, PDO::PARAM_INT);
    } else {
        // Si es ROL 1: ve todos, no ponemos WHERE
        $stmt = $conn->prepare($sql);
    }

    $stmt->execute();
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    cerrarConexion($conn);

    return $usuarios;
}

function activarUsuario($id_user) {
    $conn = conectar();
    $stmt = $conn->prepare("UPDATE users SET status = 1 WHERE id_user = ?");
    $ok = $stmt->execute([$id_user]);
    // DEBUG:
    if (!$ok) {
        $errorInfo = $stmt->errorInfo();
        error_log("Error activarUsuario: " . print_r($errorInfo, true));
    }
    cerrarConexion($conn);
    return $ok;
}

function desactivarUsuario($id_user) {
    $conn = conectar();
    $stmt = $conn->prepare("UPDATE users SET status = 0 WHERE id_user = ?");
    $ok = $stmt->execute([$id_user]);
    // DEBUG:
    if (!$ok) {
        $errorInfo = $stmt->errorInfo();
        error_log("Error activarUsuario: " . print_r($errorInfo, true));
    }
    cerrarConexion($conn);
    return $ok;
}

function getUserById($id_user) {
    $conn = conectar();

    $sql = "SELECT 
                u.id_user,
                u.name, 
                u.email, 
                u.status, 
                ui.id_rol, 
                ui.id_institution
            FROM users u
            LEFT JOIN user_institutions ui ON u.id_user = ui.id_user
            WHERE u.id_user = :id_user
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_user', $id_user, PDO::PARAM_INT);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    cerrarConexion($conn);

    return $usuario;
}

function actualizarUsuario($id_user, $name, $email, $id_rol, $id_institution, $status) {
    $conn = conectar();

    try {
        $conn->beginTransaction();

        $sqlUser = "UPDATE users SET name = :name, email = :email, status = :status WHERE id_user = :id_user";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->execute([
            ':name' => $name,
            ':email' => $email,
            ':status' => $status,
            ':id_user' => $id_user
        ]);

        $sqlUserInst = "UPDATE user_institutions SET id_rol = :id_rol, id_institution = :id_institution WHERE id_user = :id_user";
        $stmtUserInst = $conn->prepare($sqlUserInst);
        $stmtUserInst->execute([
            ':id_rol' => $id_rol,
            ':id_institution' => $id_institution,
            ':id_user' => $id_user
        ]);

        $conn->commit();
        return true;
    } catch (Exception $e) {
        $conn->rollBack();
        return 'Error: ' . $e->getMessage();
    }
}


function getAllRoles() {
    $conn = conectar();

    $sql = "SELECT id_rol, rol_type FROM roles WHERE status = 1";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $roles = $stmt->fetchAll(PDO::FETCH_ASSOC);

    cerrarConexion($conn);

    return $roles;
}

function getAllInstitutions() {
    $conn = conectar();

    $sql = "SELECT id_institution, name FROM institutions WHERE status = 1";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $institutions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    cerrarConexion($conn);

    return $institutions;
}

function obtenerInstituciones() {
    $conn = conectar(); // Suponiendo que ya tenés tu función conectar()

    $sql = "SELECT id_institution, name FROM institutions ORDER BY name ASC";

    $stmt = $conn->prepare($sql);
    $stmt->execute();

    $institutions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $institutions;
}

function registrarUsuario($name, $email, $password, $id_rol, $id_institution,  $status,$must_change_password) {
    $conn = conectar();

    try {
        $conn->beginTransaction();

        // Insert en users
        $sqlUser = "INSERT INTO users (name, email, password, creation_date, status, id_rol, must_change_password)
                    VALUES (:name, :email, :password, CURDATE(), 1, :id_rol, :must_change_password)";
        $stmtUser = $conn->prepare($sqlUser);
        $stmtUser->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':id_rol' => $id_rol,
            ':must_change_password' => $must_change_password
        ]);

        $newUserId = $conn->lastInsertId();

        // Insert en user_institutions
        if ($id_rol != 1 && !empty($id_institution)) {
            $sqlUserInst = "INSERT INTO user_institutions (id_user, id_institution, id_rol, status)
                            VALUES (:id_user, :id_institution, :id_rol, 1)";
            $stmtUserInst = $conn->prepare($sqlUserInst);
            $stmtUserInst->execute([
                ':id_user' => $newUserId,
                ':id_institution' => $id_institution,
                ':id_rol' => $id_rol
            ]);
        }

        $conn->commit();
        return true;

    } catch (Exception $e) {
        $conn->rollBack();
        return 'Error: ' . $e->getMessage();
    }
}

//Restablecer contraseña
function resetPasswordUsuario($id_user, $hashedPassword) {
    $conn = conectar();

    $sql = "UPDATE users SET password = :password, must_change_password = 1 WHERE id_user = :id_user";

    $stmt = $conn->prepare($sql);

    try {
        return $stmt->execute([
            ':password' => $hashedPassword,
            ':id_user' => $id_user
        ]);
    } catch (Exception $e) {
        error_log("Error al resetear contraseña: " . $e->getMessage());
        return false;
    }
}

//cambio forzoso
function actualizarPasswordUsuario($idUser, $hashedPassword) {
    $conn = conectar();
    $sql = "UPDATE users SET password = :password WHERE id_user = :id_user";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([':password' => $hashedPassword, ':id_user' => $idUser]);
}

function actualizarMustChangePassword($idUser, $valor) {
    $conn = conectar();
    $sql = "UPDATE users SET must_change_password = :valor WHERE id_user = :id_user";
    $stmt = $conn->prepare($sql);
    return $stmt->execute([':valor' => $valor, ':id_user' => $idUser]);
}
function getPrimerUsuarioPorInstitucion($id_institution) {
    $conn = conectar();

    $sql = "SELECT u.id_user, u.name, u.email
            FROM users u
            INNER JOIN user_institutions ui ON ui.id_user = u.id_user
            WHERE ui.id_institution = :id_institution
            ORDER BY u.creation_date ASC
            LIMIT 1";

    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_institution', $id_institution, PDO::PARAM_INT);
    $stmt->execute();

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    cerrarConexion($conn);
    return $usuario;
}
function emailExiste($email) {
    $conn = conectar();
    $stmt = $conn->prepare("SELECT COUNT(*) FROM users WHERE email = :email");
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    $existe = $stmt->fetchColumn() > 0;
    cerrarConexion($conn);
    return $existe;
}
