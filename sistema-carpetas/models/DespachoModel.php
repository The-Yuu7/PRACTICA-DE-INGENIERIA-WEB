<?php

require_once __DIR__ . '/../config/database.php';

class DespachoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        try {
            $sql = 'SELECT d.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre
                    FROM despachos d
                    INNER JOIN fiscalias f ON d.fiscalia_id = f.id
                    ORDER BY d.activo DESC, f.codigo ASC, d.nombre ASC';
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function getByFiscalia(int $fiscaliaId, bool $onlyActive = true): array
    {
        try {
            $sql = 'SELECT * FROM despachos WHERE fiscalia_id = :fiscalia_id';
            if ($onlyActive) {
                $sql .= ' AND activo = 1';
            }
            $sql .= ' ORDER BY nombre ASC';

            $stmt = $this->db->prepare($sql);
            $stmt->execute([':fiscalia_id' => $fiscaliaId]);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function findById(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare('SELECT * FROM despachos WHERE id = :id');
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch();
            return $result ?: null;
        } catch (PDOException $exception) {
            return null;
        }
    }

    public function create(array $data): bool
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO despachos (nombre, fiscalia_id, activo) VALUES (:nombre, :fiscalia_id, :activo)'
            );
            return $stmt->execute([
                ':nombre' => trim($data['nombre']),
                ':fiscalia_id' => (int) $data['fiscalia_id'],
                ':activo' => (int) $data['activo'],
            ]);
        } catch (PDOException $exception) {
            return false;
        }
    }

    public function update(int $id, array $data): bool
    {
        try {
            $stmt = $this->db->prepare(
                'UPDATE despachos
                 SET nombre = :nombre, fiscalia_id = :fiscalia_id, activo = :activo
                 WHERE id = :id'
            );
            return $stmt->execute([
                ':nombre' => trim($data['nombre']),
                ':fiscalia_id' => (int) $data['fiscalia_id'],
                ':activo' => (int) $data['activo'],
                ':id' => $id,
            ]);
        } catch (PDOException $exception) {
            return false;
        }
    }

    public function delete(int $id): bool
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM despachos WHERE id = :id');
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $exception) {
            return false;
        }
    }
}
