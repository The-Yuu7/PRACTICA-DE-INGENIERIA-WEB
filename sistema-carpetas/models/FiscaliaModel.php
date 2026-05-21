<?php

require_once __DIR__ . '/../config/database.php';

class FiscaliaModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connect();
    }

    public function getAll(): array
    {
        try {
            $stmt = $this->db->query('SELECT * FROM fiscalias ORDER BY activo DESC, codigo ASC');
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function getActive(): array
    {
        try {
            $stmt = $this->db->prepare('SELECT * FROM fiscalias WHERE activo = 1 ORDER BY codigo ASC');
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function findById(int $id): ?array
    {
        try {
            $stmt = $this->db->prepare('SELECT * FROM fiscalias WHERE id = :id');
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
                'INSERT INTO fiscalias (codigo, nombre, activo) VALUES (:codigo, :nombre, :activo)'
            );
            return $stmt->execute([
                ':codigo' => trim($data['codigo']),
                ':nombre' => trim($data['nombre']),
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
                'UPDATE fiscalias SET codigo = :codigo, nombre = :nombre, activo = :activo WHERE id = :id'
            );
            return $stmt->execute([
                ':codigo' => trim($data['codigo']),
                ':nombre' => trim($data['nombre']),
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
            $stmt = $this->db->prepare('DELETE FROM fiscalias WHERE id = :id');
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $exception) {
            return false;
        }
    }
}
