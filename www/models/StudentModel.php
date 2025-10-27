<?php
require_once __DIR__ . '/../config/config.php';

class StudentModel {
    public $pdo;

    public function __construct() {
        $this->pdo = conectar();
    }

// ===== BUSCAR ESTUDIANTES =====
public function searchStudents($query) {
    session_start(); // asegurarse de tener la sesión
    $id_institution = $_SESSION['id_institution'];

    $sql = "SELECT 
                p.id_person,
                p.dni,
                p.first_name,
                p.last_name,
                p.status,
                GROUP_CONCAT(
                    CONCAT(a.name, ' (', s.detail, ': ', sa.start_date, ' a ', sa.end_date, ')')
                    SEPARATOR '; '
                ) AS activities
            FROM people p
            INNER JOIN institution_people ip ON p.id_person = ip.id_person
            LEFT JOIN subscriptions sub ON p.id_person = sub.id_person
            LEFT JOIN scheduled_activities sa ON sub.id_scheduled_activity = sa.id_scheduled_activity
            LEFT JOIN activities a ON sa.id_activity = a.id_activity
            LEFT JOIN shifts s ON sa.id_shift = s.id_shift
            WHERE ip.id_institution = :id_institution
              AND (p.dni LIKE :query OR p.first_name LIKE :query OR p.last_name LIKE :query)
            GROUP BY p.id_person
            ORDER BY p.first_name ASC, p.last_name ASC
            LIMIT 50";

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':id_institution', $id_institution, PDO::PARAM_INT);
    $stmt->bindValue(':query', "%$query%", PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


    public function getStudentActivities($id_person) {
    $sql = "SELECT 
                a.name AS activity_name,
                s.detail AS shift,
                sa.start_date,
                sa.end_date
            FROM subscriptions sub
            INNER JOIN scheduled_activities sa ON sub.id_scheduled_activity = sa.id_scheduled_activity AND sa.status = 1
            INNER JOIN activities a ON sa.id_activity = a.id_activity AND a.status = 1
            INNER JOIN shifts s ON sa.id_shift = s.id_shift AND s.status = 1
            WHERE sub.id_person = :id_person
            ORDER BY sa.start_date DESC";

    $stmt = $this->pdo->prepare($sql);
    $stmt->bindValue(':id_person', $id_person, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // ===== ACTUALIZAR ESTUDIANTE =====
    public function updateStudent($data) {
        $sql = "UPDATE people SET 
                    dni = :dni,
                    first_name = :first_name,
                    last_name = :last_name,
                    street = :street,
                    number = :number,
                    postal_code = :postal_code,
                    id_contact_type = :id_contact_type,
                    contact_value = :contact_value
                WHERE id_person = :id_person";

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':dni' => $data['dni'],
            ':first_name' => $data['first_name'],
            ':last_name' => $data['last_name'],
            ':street' => $data['street'],
            ':number' => $data['number'],
            ':postal_code' => $data['postal_code'],
            ':id_contact_type' => $data['id_contact_type'],
            ':contact_value' => $data['contact_value'],
            ':id_person' => $data['id_person']
        ]);
    }

    // ===== OBTENER ESTUDIANTE POR ID =====
    public function getStudentById($id_person) {
        $sql = "SELECT 
                    id_person,
                    dni,
                    first_name,
                    last_name,
                    street,
                    number,
                    postal_code,
                    id_contact_type,
                    contact_value,
                    status
                FROM people 
                WHERE id_person = :id_person";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id_person', $id_person, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }


    // ===== OBTENER TIPOS DE CONTACTO =====
    public function obtenerTiposContacto() {
        $sql = "SELECT id, type FROM contact_type WHERE status = 1";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
