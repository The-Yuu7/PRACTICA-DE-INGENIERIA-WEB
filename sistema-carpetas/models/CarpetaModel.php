<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/HistoricoModel.php';

class CarpetaModel
{
    private PDO $db;
    private HistoricoModel $historicoModel;

    public function __construct()
    {
        $this->db = Database::connect();
        $this->historicoModel = new HistoricoModel($this->db);
    }

    public function getAll(array $filters = []): array
    {
        try {
            $sql = 'SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre, d.nombre AS despacho_nombre
                    FROM carpetas c
                    INNER JOIN fiscalias f ON c.fiscalia_id = f.id
                    INNER JOIN despachos d ON c.despacho_id = d.id
                    WHERE 1 = 1';
            $params = [];

            if (!empty($filters['nro_carpeta'])) {
                $sql .= ' AND c.nro_carpeta_fiscal LIKE :nro_carpeta';
                $params[':nro_carpeta'] = '%' . trim($filters['nro_carpeta']) . '%';
            }
            if (!empty($filters['fiscalia_id'])) {
                $sql .= ' AND c.fiscalia_id = :fiscalia_id';
                $params[':fiscalia_id'] = (int) $filters['fiscalia_id'];
            }
            if (!empty($filters['despacho_id'])) {
                $sql .= ' AND c.despacho_id = :despacho_id';
                $params[':despacho_id'] = (int) $filters['despacho_id'];
            }
            if (!empty($filters['estado'])) {
                $sql .= ' AND c.estado = :estado';
                $params[':estado'] = $filters['estado'];
            }
            if (!empty($filters['fecha_desde'])) {
                $sql .= ' AND DATE(c.fecha_registro) >= :fecha_desde';
                $params[':fecha_desde'] = $filters['fecha_desde'];
            }
            if (!empty($filters['fecha_hasta'])) {
                $sql .= ' AND DATE(c.fecha_registro) <= :fecha_hasta';
                $params[':fecha_hasta'] = $filters['fecha_hasta'];
            }

            $sql .= ' ORDER BY c.fecha_registro DESC, c.id DESC';
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function getAvailableForPrestamo(): array
    {
        try {
            $stmt = $this->db->prepare(
                "SELECT id, nro_carpeta_fiscal, imputado
                 FROM carpetas
                 WHERE estado IN ('ARCHIVO_CENTRAL', 'DEVUELTA')
                 ORDER BY nro_carpeta_fiscal ASC"
            );
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function getPrestadas(): array
    {
        try {
            $sql = "SELECT c.*, f.codigo AS fiscalia_codigo, d.nombre AS despacho_nombre
                    FROM carpetas c
                    INNER JOIN fiscalias f ON c.fiscalia_id = f.id
                    INNER JOIN despachos d ON c.despacho_id = d.id
                    WHERE c.estado = 'PRESTADA'
                    ORDER BY c.nro_carpeta_fiscal ASC";
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }

    public function findById(int $id): ?array
    {
        try {
            $sql = 'SELECT c.*, f.codigo AS fiscalia_codigo, f.nombre AS fiscalia_nombre, d.nombre AS despacho_nombre
                    FROM carpetas c
                    INNER JOIN fiscalias f ON c.fiscalia_id = f.id
                    INNER JOIN despachos d ON c.despacho_id = d.id
                    WHERE c.id = :id';
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $id]);
            $result = $stmt->fetch();
            return $result ?: null;
        } catch (PDOException $exception) {
            return null;
        }
    }

    public function findByNumero(string $numero): ?array
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT * FROM carpetas WHERE nro_carpeta_fiscal = :nro_carpeta_fiscal LIMIT 1'
            );
            $stmt->execute([':nro_carpeta_fiscal' => trim($numero)]);
            $result = $stmt->fetch();
            return $result ?: null;
        } catch (PDOException $exception) {
            return null;
        }
    }

    public function create(array $data, string $usuarioResponsable): bool
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare(
                "INSERT INTO carpetas (
                    nro_carpeta_fiscal, imputado, agraviado, delito, fiscalia_id,
                    despacho_id, fiscal_responsable, folios, correo_electronico,
                    estado, estado_archivo, fecha_registro
                ) VALUES (
                    :nro_carpeta_fiscal, :imputado, :agraviado, :delito, :fiscalia_id,
                    :despacho_id, :fiscal_responsable, :folios, :correo_electronico,
                    'ARCHIVO_CENTRAL', 'ARCHIVO CONSENTIDO', NOW()
                )"
            );

            $saved = $stmt->execute([
                ':nro_carpeta_fiscal' => trim($data['nro_carpeta_fiscal']),
                ':imputado' => trim($data['imputado']),
                ':agraviado' => trim($data['agraviado']),
                ':delito' => trim($data['delito']),
                ':fiscalia_id' => (int) $data['fiscalia_id'],
                ':despacho_id' => (int) $data['despacho_id'],
                ':fiscal_responsable' => trim($data['fiscal_responsable']),
                ':folios' => (int) $data['folios'],
                ':correo_electronico' => trim($data['correo_electronico']),
            ]);

            if (!$saved) {
                $this->db->rollBack();
                return false;
            }

            $carpetaId = (int) $this->db->lastInsertId();
            $descripcion = sprintf(
                'Ingreso de carpeta al Archivo Central. N°: %s. Delito: %s. Fiscal responsable: %s.',
                trim($data['nro_carpeta_fiscal']),
                trim($data['delito']),
                trim($data['fiscal_responsable'])
            );

            $historicoSaved = $this->historicoModel->create([
                'carpeta_id' => $carpetaId,
                'tipo_movimiento' => 'INGRESO',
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

    public function updateEstado(int $id, string $estado): bool
    {
        try {
            $stmt = $this->db->prepare('UPDATE carpetas SET estado = :estado WHERE id = :id');
            return $stmt->execute([
                ':estado' => $estado,
                ':id' => $id,
            ]);
        } catch (PDOException $exception) {
            return false;
        }
    }

    public function canDesarchivar(array $carpeta): bool
    {
        return in_array($carpeta['estado'], ['ARCHIVO_CENTRAL', 'DEVUELTA'], true);
    }
}
