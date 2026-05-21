<?php

require_once __DIR__ . '/../config/database.php';

class HistoricoModel
{
    private PDO $db;

    public function __construct(?PDO $db = null)
    {
        $this->db = $db ?? Database::connect();
    }

    public function create(array $data): bool
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO historico_movimientos (carpeta_id, tipo_movimiento, descripcion, usuario_responsable, fecha_movimiento)
                 VALUES (:carpeta_id, :tipo_movimiento, :descripcion, :usuario_responsable, NOW())'
            );

            return $stmt->execute([
                ':carpeta_id' => (int) $data['carpeta_id'],
                ':tipo_movimiento' => $data['tipo_movimiento'],
                ':descripcion' => $data['descripcion'],
                ':usuario_responsable' => $data['usuario_responsable'],
            ]);
        } catch (PDOException $exception) {
            return false;
        }
    }

    public function getByCarpeta(int $carpetaId): array
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT * FROM historico_movimientos WHERE carpeta_id = :carpeta_id ORDER BY fecha_movimiento DESC, id DESC'
            );
            $stmt->execute([':carpeta_id' => $carpetaId]);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }
}
