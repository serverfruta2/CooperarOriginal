<?php
require_once __DIR__ . '/../config/config.php';

class SubscriptionModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = conectar();
    }
    
    public function crearSuscripcion(int $id_person, int $id_scheduled_activity): ?int
    {
        $sql = "INSERT INTO subscriptions (id_person, id_scheduled_activity, status) VALUES (:id_person, :id_scheduled_activity, 1)";
        $stmt = $this->db->prepare($sql);
        
        // Ejecutar la consulta
        if ($stmt->execute([
            ':id_person' => $id_person,
            ':id_scheduled_activity' => $id_scheduled_activity
        ])) {
            // Obtener y devolver el ID generado automáticamente
            return $this->db->lastInsertId();
        }
        
        // Si algo falla, devolver null
        return null;
    }
}
