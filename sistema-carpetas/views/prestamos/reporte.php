<?php
function claseSemaforo(int $dias): string
{
    if ($dias <= 3) {
        return 'table-success';
    }
    if ($dias <= 5) {
        return 'table-warning';
    }
    if ($dias > 10) {
        return 'table-danger';
    }
    return '';
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h3 class="mb-1">Reporte de Carpetas Prestadas</h3>
        <p class="text-muted mb-0">Semáforo automático y verificación de alertas por correo.</p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-primary" href="index.php?controller=prestamo&action=create">Nuevo préstamo</a>
        <a class="btn btn-outline-secondary" href="index.php?controller=devolucion&action=index">Ir a devoluciones</a>
    </div>
</div>

<?php if (($alertSummary['enviados'] ?? 0) > 0 || ($alertSummary['fallidos'] ?? 0) > 0): ?>
    <div class="alert alert-info">
        Correos enviados: <?= (int) $alertSummary['enviados'] ?>.
        Fallidos: <?= (int) $alertSummary['fallidos'] ?>.
    </div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>N° Carpeta</th>
                    <th>Imputado</th>
                    <th>Fiscalía</th>
                    <th>Despacho</th>
                    <th>Solicitante</th>
                    <th>Fecha Préstamo</th>
                    <th>Días Transcurridos</th>
                    <th>Motivo</th>
                    <th>Correo</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($prestamos)): ?>
                    <tr><td colspan="9" class="text-center text-muted py-4">No hay carpetas prestadas actualmente.</td></tr>
                <?php endif; ?>
                <?php foreach ($prestamos as $prestamo): ?>
                    <tr class="<?= claseSemaforo((int) $prestamo['dias_transcurridos']) ?>">
                        <td><?= htmlspecialchars($prestamo['nro_carpeta_fiscal'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($prestamo['imputado'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($prestamo['fiscalia_codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($prestamo['despacho_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td>
                            <div><?= htmlspecialchars($prestamo['solicitante'], ENT_QUOTES, 'UTF-8') ?></div>
                            <small class="text-muted"><?= htmlspecialchars($prestamo['fiscalia_solicitante'], ENT_QUOTES, 'UTF-8') ?></small>
                        </td>
                        <td><?= htmlspecialchars($prestamo['fecha_prestamo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><strong><?= (int) $prestamo['dias_transcurridos'] ?></strong></td>
                        <td><?= htmlspecialchars($prestamo['motivo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($prestamo['correo_electronico'], ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
