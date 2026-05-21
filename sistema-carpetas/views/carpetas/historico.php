<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="mb-1">Histórico de Movimientos</h3>
        <?php if ($carpeta): ?>
            <p class="text-muted mb-0">Carpeta: <?= htmlspecialchars($carpeta['nro_carpeta_fiscal'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>
    </div>
    <a class="btn btn-outline-secondary" href="index.php?controller=carpeta&action=index">Volver</a>
</div>

<?php if (!$carpeta): ?>
    <div class="alert alert-warning">La carpeta solicitada no existe.</div>
<?php else: ?>
    <div class="timeline">
        <?php foreach ($historicos as $item): ?>
            <div class="timeline-item">
                <div class="timeline-marker"></div>
                <div class="card shadow-sm mb-3">
                    <div class="card-body">
                        <div class="d-flex flex-column flex-md-row justify-content-between gap-2">
                            <div>
                                <h5 class="mb-1"><?= htmlspecialchars($item['tipo_movimiento'], ENT_QUOTES, 'UTF-8') ?></h5>
                                <p class="mb-2"><?= htmlspecialchars($item['descripcion'], ENT_QUOTES, 'UTF-8') ?></p>
                                <small class="text-muted">Responsable: <?= htmlspecialchars($item['usuario_responsable'], ENT_QUOTES, 'UTF-8') ?></small>
                            </div>
                            <span class="text-muted small"><?= htmlspecialchars($item['fecha_movimiento'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
