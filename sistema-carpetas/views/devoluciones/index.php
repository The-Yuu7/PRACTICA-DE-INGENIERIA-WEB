<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Seleccionar Carpeta Prestada</h4>
            </div>
            <div class="card-body">
                <form method="get">
                    <input type="hidden" name="controller" value="devolucion">
                    <input type="hidden" name="action" value="index">
                    <div class="mb-3">
                        <label class="form-label">Carpeta</label>
                        <select name="carpeta_id" class="form-select" required onchange="this.form.submit()">
                            <option value="">Seleccione</option>
                            <?php foreach ($carpetasPrestadas as $carpetaItem): ?>
                                <option value="<?= (int) $carpetaItem['id'] ?>" <?= !empty($carpetaSeleccionada) && (int) $carpetaSeleccionada['id'] === (int) $carpetaItem['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($carpetaItem['nro_carpeta_fiscal'] . ' - ' . $carpetaItem['imputado'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </form>
                <a class="btn btn-outline-secondary" href="index.php?controller=devolucion&action=reporte">Ver reporte de devoluciones</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Registrar Devolución</h4>
            </div>
            <div class="card-body">
                <?php if (!$prestamoActivo): ?>
                    <p class="text-muted mb-0">Seleccione una carpeta en estado prestada para visualizar su préstamo activo.</p>
                <?php else: ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6"><strong>N° Carpeta:</strong> <?= htmlspecialchars($prestamoActivo['nro_carpeta_fiscal'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-md-6"><strong>Solicitante:</strong> <?= htmlspecialchars($prestamoActivo['solicitante'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-md-6"><strong>Fecha Préstamo:</strong> <?= htmlspecialchars($prestamoActivo['fecha_prestamo'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-md-6"><strong>Motivo:</strong> <?= htmlspecialchars($prestamoActivo['motivo'], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>

                    <form method="post" action="index.php?controller=devolucion&action=store" class="row g-3">
                        <input type="hidden" name="carpeta_id" value="<?= (int) $prestamoActivo['carpeta_id'] ?>">
                        <input type="hidden" name="prestamo_id" value="<?= (int) $prestamoActivo['id'] ?>">
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Devolución</label>
                            <input type="date" name="fecha_devolucion" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Verificado por</label>
                            <input type="text" name="verificado_por" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Observaciones</label>
                            <textarea name="observaciones" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="verificado" id="verificadoCheck" value="1" required>
                                <label class="form-check-label" for="verificadoCheck">Verificado</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Confirmar Devolución</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
