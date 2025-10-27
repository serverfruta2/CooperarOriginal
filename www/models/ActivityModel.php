<?php
require_once __DIR__ . '/../config/config.php';

class ActivityModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = conectar();
    }

    /* Verifica si ya existe una actividad activa con ese nombre en la institución.*/
    public function exists(string $name, int $idInstitution): bool
    {
        $sql = "SELECT 1 FROM activities
                WHERE name = :name AND id_institution = :id_institution AND status = 1
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':id_institution' => $idInstitution
        ]);
        return (bool)$stmt->fetchColumn();
    }

    /**
     * Crea una nueva actividad (inactiva por defecto).
     */
    public function create(string $name, ?string $description, int $idInstitution): int
    {
        $sql = "INSERT INTO activities (name, description, id_institution, status)
                VALUES (:name, :description, :id_institution, 0)";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':id_institution' => $idInstitution
        ]);
        return (int)$this->db->lastInsertId();
    }

    /**
     * Devuelve las actividades activas de una institución.
     */
   public function obtenerActividadesPorInstitucion(int $idInstitucion): array
    {
    $sql = "SELECT id_activity, name, description, timestamp, status
            FROM activities
            WHERE id_institution = :id
            ORDER BY timestamp DESC";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([':id' => $idInstitucion]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    /**
     * Crea una actividad programada con estado activo (status = 1).
     */
    public function createScheduledActivity(int $idActivity, int $idShift, string $startDate, string $endDate, float $value, int $idAnnex): void
    {
        $sql = "INSERT INTO scheduled_activities 
                (id_activity, id_shift, start_date, end_date, value, id_annex, status)
                VALUES (:id_activity, :id_shift, :start_date, :end_date, :value, :id_annex, 1)";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':id_activity' => $idActivity,
            ':id_shift'    => $idShift,
            ':start_date'  => $startDate,
            ':end_date'    => $endDate,
            ':value'       => $value,
            ':id_annex'    => $idAnnex
        ]);
    }


    /**
     * Lista de actividades programadas activas para una institución.
     */
    public function obtenerScheduledActivitiesActivasPorInstitucion(int $idInstitucion): array
    {
        return $this->obtenerActividadesProgramadas($idInstitucion, true);
    }

    /**
     * Lista de actividades programadas activas disponibles.
     */
    public function obtenerActividadesDisponiblesPorInstitucion(int $idInstitucion): array
    {
        return $this->obtenerActividadesProgramadas($idInstitucion, true);
    }

    /**
     * Método interno reutilizable para obtener actividades programadas activas.
     */
    private function obtenerActividadesProgramadas(int $idInstitucion, bool $soloActivas = true): array
    {
            $sql = "
                SELECT 
                    sa.id_scheduled_activity,
                    a.name AS nombre_actividad,
                    s.detail AS turno,
                    sa.start_date,
                    sa.end_date,
                    sa.value
                FROM scheduled_activities sa
                JOIN activities a ON sa.id_activity = a.id_activity
                JOIN shifts s ON sa.id_shift = s.id_shift
                WHERE sa.status = 1 AND a.id_institution = :id_institution
            ";

            if ($soloActivas) {
                $sql .= " AND a.status = 1"; // sa.status ya está filtrado arriba
            }

            $sql .= " ORDER BY sa.start_date ASC";

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id_institution' => $idInstitucion]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Devuelve los datos de una actividad por su ID.
     */
    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM activities WHERE id_activity = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ?: null;
    }

    /**
     * Actualiza el nombre y la descripción de una actividad.
     */
    public function update(int $id, string $name, ?string $description): bool
    {
        $sql = "UPDATE activities
                SET name = :name, description = :description
                WHERE id_activity = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':name' => $name,
            ':description' => $description,
            ':id' => $id
        ]);
    }

    /**
     * Cambia el estado de una actividad (0 = inactiva, 1 = activa).
     */
    public function setStatus(int $id, int $status): bool
    {
        $sql = "UPDATE activities SET status = :status WHERE id_activity = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    /**
     * Marca una actividad como inactiva (eliminación lógica).
     */
    public function delete(int $idActividad): void
    {
        $this->setStatus($idActividad, 0);
    }
// Actualiza el estado de las actividades programadas asociadas a una actividad principal.
 //Se usa para sincronizar el estado de los cronogramas con el estado de la actividad principal.

    public function updateScheduledActivitiesStatusByActivityId(int $idActivity, int $newStatus): bool
    {
        $sql = "UPDATE scheduled_activities SET status = :newStatus WHERE id_activity = :id_activity";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':newStatus' => $newStatus,
            ':id_activity' => $idActivity
        ]);
    }
     public function activateNonExpiredScheduledActivities(int $idActivity): bool
    {
        $currentDate = date('Y-m-d'); // Obtiene la fecha actual en formato YYYY-MM-DD
        $sql = "UPDATE scheduled_activities SET status = 1 WHERE id_activity = :id_activity AND end_date >= :current_date";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':id_activity' => $idActivity,
            ':current_date' => $currentDate
        ]);
    }

}
