<?php
require_once __DIR__ . '/../config/config.php';

class PeopleModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = conectar();
    }

    /**
     * Retorna la conexión PDO
     */
    public function getConnection(): PDO
    {
        return $this->db;
    }

    /**
     * Inserta una persona en la tabla people
     */
    public function insertarPersona(array $data): bool
    {
        $sql = "INSERT INTO people (
                    dni, first_name, last_name, id_contact_type, contact_value,
                    postal_code, street, number
                ) VALUES (
                    :dni, :first_name, :last_name, :id_contact_type, :contact_value,
                    :postal_code, :street, :number
                )";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':dni'             => $data['dni'],
            ':first_name'      => $data['first_name'],
            ':last_name'       => $data['last_name'],
            ':id_contact_type' => $data['id_contact_type'],
            ':contact_value'   => $data['contact_value'],
            ':postal_code'     => $data['postal_code'],
            ':street'          => $data['street'],
            ':number'          => $data['number']
        ]);
    }

    public function obtenerTiposContacto(): array
    {
        $sql = "SELECT id, type
                FROM contact_type
                WHERE status = 1
                ORDER BY type ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll();
    }

    public function existePersonaPorDNI(string $dni): bool
    {
        $sql = "SELECT 1 FROM people WHERE dni = :dni LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dni' => $dni]);
        return (bool)$stmt->fetchColumn();
    }

    public function obtenerPersonaPorId(int $id): ?array
    {
        $sql = "SELECT * FROM people WHERE id_person = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function obtenerIdPorDni(string $dni): ?int
    {
        $sql = "SELECT id_person FROM people WHERE dni = :dni LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':dni' => $dni]);
        return $stmt->fetchColumn() ?: null;
    }
}
