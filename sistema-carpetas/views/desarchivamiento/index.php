<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Buscar Carpeta</h4>
            </div>
            <div class="card-body">
                <form method="get" class="row g-3">
                    <input type="hidden" name="controller" value="desarchivamiento">
                    <input type="hidden" name="action" value="index">
                    <div class="col-12">
                        <label class="form-label">N° Carpeta Fiscal</label>
                        <input type="text" name="nro_carpeta_fiscal" class="form-control" required value="<?= htmlspecialchars($busqueda, ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary" type="submit">Buscar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Registrar Desarchivamiento</h4>
            </div>
            <div class="card-body">
                <?php if ($busqueda === ''): ?>
                    <p class="text-muted mb-0">Ingrese el número de carpeta para iniciar el proceso.</p>
                <?php elseif (!$carpeta): ?>
                    <div class="alert alert-warning mb-0">No se encontró la carpeta solicitada.</div>
                <?php elseif (!$puedeDesarchivar): ?>
                    <div class="alert alert-danger mb-0">
                        La carpeta está en estado <strong><?= htmlspecialchars($carpeta['estado'], ENT_QUOTES, 'UTF-8') ?></strong> y no puede desarchivarse.
                    </div>
                <?php else: ?>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6"><strong>N° Carpeta:</strong> <?= htmlspecialchars($carpeta['nro_carpeta_fiscal'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-md-6"><strong>Estado actual:</strong> <?= htmlspecialchars($carpeta['estado'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-md-6"><strong>Imputado:</strong> <?= htmlspecialchars($carpeta['imputado'], ENT_QUOTES, 'UTF-8') ?></div>
                        <div class="col-md-6"><strong>Delito:</strong> <?= htmlspecialchars($carpeta['delito'], ENT_QUOTES, 'UTF-8') ?></div>
                    </div>
                    <form method="post" action="index.php?controller=desarchivamiento&action=store" class="row g-3">
                        <input type="hidden" name="carpeta_id" value="<?= (int) $carpeta['id'] ?>">
                        <div class="col-md-6">
                            <label class="form-label">Solicitante</label>
                            <input type="text" name="solicitante" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Registrado por</label>
                            <input type="text" name="registrado_por" class="form-control" required value="ADMINISTRADOR SISTEMA">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha Desarchivamiento</label>
                            <input type="date" name="fecha_desarchivamiento" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Motivo</label>
                            <textarea name="motivo" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-dark" type="submit">Registrar Desarchivamiento</button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
