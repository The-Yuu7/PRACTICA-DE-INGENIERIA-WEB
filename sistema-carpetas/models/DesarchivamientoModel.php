<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/HistoricoModel.php';

class DesarchivamientoModel
{
    private PDO $db;
    private HistoricoModel $historicoModel;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->historicoModel = new HistoricoModel($this->db);
    }

    public function create(array $data, string $usuarioResponsable): bool
    {
        try {
            $this->db->beginTransaction();

            $carpetaStmt = $this->db->prepare('SELECT * FROM carpetas WHERE id = :id FOR UPDATE');
            $carpetaStmt->execute([':id' => (int) $data['carpeta_id']]);
            $carpeta = $carpetaStmt->fetch();

            if (!$carpeta || !in_array($carpeta['estado'], ['ARCHIVO_CENTRAL', 'DEVUELTA'], true)) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare(
                'INSERT INTO desarchivamientos (carpeta_id, solicitante, motivo, fecha_desarchivamiento, registrado_por)
                 VALUES (:carpeta_id, :solicitante, :motivo, :fecha_desarchivamiento, :registrado_por)'
            );

            $saved = $stmt->execute([
                ':carpeta_id' => (int) $data['carpeta_id'],
                ':solicitante' => trim($data['solicitante']),
                ':motivo' => trim($data['motivo']),
                ':fecha_desarchivamiento' => $data['fecha_desarchivamiento'],
                ':registrado_por' => trim($data['registrado_por']),
            ]);

            if (!$saved) {
                $this->db->rollBack();
                return false;
            }

            $this->db->prepare("UPDATE carpetas SET estado = 'DESARCHIVADA' WHERE id = :id")
                ->execute([':id' => (int) $data['carpeta_id']]);

            $historicoSaved = $this->historicoModel->create([
                'carpeta_id' => (int) $data['carpeta_id'],
                'tipo_movimiento' => 'DESARCHIVAMIENTO',
                'descripcion' => sprintf(
                    'Desarchivamiento registrado. Solicitante: %s. Motivo: %s. Fecha: %s.',
                    trim($data['solicitante']),
                    trim($data['motivo']),
                    $data['fecha_desarchivamiento']
                ),
                'usuario_responsable' => $usuarioResponsable,
            ]);

            if (!$historicoSaved) {
                $this->db->rollBack();
                return false;
            }

            $this->db->commit();
            return true;
        } catch (PDOException $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }
}
