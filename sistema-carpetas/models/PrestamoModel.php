<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/HistoricoModel.php';

class PrestamoModel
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
                'INSERT INTO prestamos (carpeta_id, fiscalia_solicitante, solicitante, fecha_prestamo, motivo, estado)
                 VALUES (:carpeta_id, :fiscalia_solicitante, :solicitante, :fecha_prestamo, :motivo, :estado)'
            );

            $saved = $stmt->execute([
                ':carpeta_id' => (int) $data['carpeta_id'],
                ':fiscalia_solicitante' => trim($data['fiscalia_solicitante']),
                ':solicitante' => trim($data['solicitante']),
                ':fecha_prestamo' => $data['fecha_prestamo'],
                ':motivo' => trim($data['motivo']),
                ':estado' => 'ACTIVO',
            ]);

            if (!$saved) {
                $this->db->rollBack();
                return false;
            }

            $updateState = $this->db->prepare("UPDATE carpetas SET estado = 'PRESTADA' WHERE id = :id");
            $updateState->execute([':id' => (int) $data['carpeta_id']]);

            $descripcion = sprintf(
                'Préstamo registrado. Solicitante: %s. Fiscalía solicitante: %s. Motivo: %s. Fecha: %s.',
                trim($data['solicitante']),
                trim($data['fiscalia_solicitante']),
                trim($data['motivo']),
                $data['fecha_prestamo']
            );

            $historicoSaved = $this->historicoModel->create([
                'carpeta_id' => (int) $data['carpeta_id'],
                'tipo_movimiento' => 'PRESTAMO',
                'descripcion' => $descripcion,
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

    public function getActivosReporte(): array
    {
        try {
            $sql = "SELECT p.*, c.nro_carpeta_fiscal, c.imputado, c.correo_electronico,
                           f.codigo AS fiscalia_codigo, d.nombre AS despacho_nombre,
                           DATEDIFF(CURDATE(), p.fecha_prestamo) AS dias_transcurridos
                    FROM prestamos p
                    INNER JOIN carpetas c ON p.carpeta_id = c.id
                    INNER JOIN fiscalias f ON c.fiscalia_id = f.id
                    INNER JOIN despachos d ON c.despacho_id = d.id
                    WHERE p.estado = 'ACTIVO'
                    ORDER BY p.fecha_prestamo ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function findActiveByCarpetaId(int $carpetaId): ?array
    {
        try {
            $sql = "SELECT p.*, c.nro_carpeta_fiscal, c.imputado, c.agraviado, c.delito,
                           c.fiscal_responsable, c.correo_electronico
                    FROM prestamos p
                    INNER JOIN carpetas c ON p.carpeta_id = c.id
                    WHERE p.carpeta_id = :carpeta_id AND p.estado = 'ACTIVO'
                    ORDER BY p.id DESC LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':carpeta_id' => $carpetaId]);
            $result = $stmt->fetch();
            return $result ?: null;
        } catch (PDOException $exception) {
            return null;
        }
    }

    public function findByNumeroCarpeta(string $numero): ?array
    {
        try {
            $sql = "SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre, d.nombre AS despacho_nombre
                    FROM carpetas c
                    INNER JOIN fiscalias f ON c.fiscalia_id = f.id
                    INNER JOIN despachos d ON c.despacho_id = d.id
                    WHERE c.nro_carpeta_fiscal = :numero
                      AND c.estado IN ('ARCHIVO_CENTRAL', 'DEVUELTA')
                    LIMIT 1";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':numero' => trim($numero)]);
            $result = $stmt->fetch();
            return $result ?: null;
        } catch (PDOException $exception) {
            return null;
        }
    }

    public function markAlertSent(int $prestamoId, int $dias): bool
    {
        try {
            if ($dias >= 10) {
                $stmt = $this->db->prepare(
                    'UPDATE prestamos SET correo_alerta_10_enviado = 1 WHERE id = :id'
                );
                return $stmt->execute([':id' => $prestamoId]);
            }

            $stmt = $this->db->prepare(
                'UPDATE prestamos SET correo_alerta_5_enviado = 1 WHERE id = :id'
            );
            return $stmt->execute([':id' => $prestamoId]);
        } catch (PDOException $exception) {
            return false;
        }
    }
}
