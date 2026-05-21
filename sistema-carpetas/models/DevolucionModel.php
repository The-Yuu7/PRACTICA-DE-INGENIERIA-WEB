<?php

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/HistoricoModel.php';

class DevolucionModel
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

            $prestamoStmt = $this->db->prepare(
                "SELECT * FROM prestamos WHERE id = :prestamo_id AND estado = 'ACTIVO' FOR UPDATE"
            );
            $prestamoStmt->execute([':prestamo_id' => (int) $data['prestamo_id']]);
            $prestamo = $prestamoStmt->fetch();

            if (!$prestamo) {
                $this->db->rollBack();
                return false;
            }

            $stmt = $this->db->prepare(
                'INSERT INTO devoluciones (carpeta_id, prestamo_id, fecha_devolucion, verificado_por, observaciones)
                 VALUES (:carpeta_id, :prestamo_id, :fecha_devolucion, :verificado_por, :observaciones)'
            );

            $saved = $stmt->execute([
                ':carpeta_id' => (int) $data['carpeta_id'],
                ':prestamo_id' => (int) $data['prestamo_id'],
                ':fecha_devolucion' => $data['fecha_devolucion'],
                ':verificado_por' => trim($data['verificado_por']),
                ':observaciones' => trim($data['observaciones']),
            ]);

            if (!$saved) {
                $this->db->rollBack();
                return false;
            }

            $this->db->prepare("UPDATE prestamos SET estado = 'DEVUELTO' WHERE id = :id")
                ->execute([':id' => (int) $data['prestamo_id']]);

            $this->db->prepare("UPDATE carpetas SET estado = 'DEVUELTA' WHERE id = :id")
                ->execute([':id' => (int) $data['carpeta_id']]);

            $historicoSaved = $this->historicoModel->create([
                'carpeta_id' => (int) $data['carpeta_id'],
                'tipo_movimiento' => 'DEVOLUCION',
                'descripcion' => sprintf(
                    'Devolución registrada el %s. Verificado por: %s.',
                    $data['fecha_devolucion'],
                    trim($data['verificado_por'])
                ),
                'usuario_responsable' => $usuarioResponsable,
            ]);

            if (!$historicoSaved) {
                $this->db->rollBack();
                return false;
            }

            $this->db->prepare("UPDATE carpetas SET estado = 'ARCHIVO_CENTRAL' WHERE id = :id")
                ->execute([':id' => (int) $data['carpeta_id']]);

            $this->db->commit();
            return true;
        } catch (PDOException $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            return false;
        }
    }

    public function getReporte(): array
    {
        try {
            $sql = 'SELECT dv.*, c.nro_carpeta_fiscal, c.imputado, f.codigo AS fiscalia_codigo,
                           d.nombre AS despacho_nombre, p.solicitante, p.fecha_prestamo,
                           DATEDIFF(dv.fecha_devolucion, p.fecha_prestamo) AS dias_prestado
                    FROM devoluciones dv
                    INNER JOIN carpetas c ON dv.carpeta_id = c.id
                    INNER JOIN prestamos p ON dv.prestamo_id = p.id
                    INNER JOIN fiscalias f ON c.fiscalia_id = f.id
                    INNER JOIN despachos d ON c.despacho_id = d.id
                    ORDER BY dv.fecha_devolucion DESC, dv.id DESC';
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $exception) {
            return [];
        }
    }
}
