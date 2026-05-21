<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h3 class="mb-1">Reporte de Devoluciones</h3>
        <p class="text-muted mb-0">Historial de carpetas retornadas al Archivo Central.</p>
    </div>
    <a class="btn btn-outline-primary" href="index.php?controller=devolucion&action=index">Registrar devolución</a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>N° Carpeta</th>
                    <th>Imputado</th>
                    <th>Fiscalía</th>
                    <th>Despacho</th>
                    <th>Solicitante</th>
                    <th>Fecha Préstamo</th>
                    <th>Fecha Devolución</th>
                    <th>Días Prestado</th>
                    <th>Verificado Por</th>
                    <th>Observaciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($devoluciones)): ?>
                    <tr><td colspan="10" class="text-center text-muted py-4">No hay devoluciones registradas.</td></tr>
                <?php endif; ?>
                <?php foreach ($devoluciones as $devolucion): ?>
                    <tr>
                        <td><?= htmlspecialchars($devolucion['nro_carpeta_fiscal'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['imputado'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['fiscalia_codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['despacho_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['solicitante'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['fecha_prestamo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['fecha_devolucion'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $devolucion['dias_prestado'] ?></td>
                        <td><?= htmlspecialchars($devolucion['verificado_por'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($devolucion['observaciones'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
