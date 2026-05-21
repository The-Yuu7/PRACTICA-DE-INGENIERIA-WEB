<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Ingreso de Carpeta Fiscal</h4>
        <a class="btn btn-outline-secondary btn-sm" href="index.php?controller=carpeta&action=index">Volver</a>
    </div>
    <div class="card-body">
        <form method="post" action="index.php?controller=carpeta&action=store" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">N° Carpeta Fiscal</label>
                <input type="text" name="nro_carpeta_fiscal" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Fiscalía</label>
                <select name="fiscalia_id" id="fiscaliaSelect" class="form-select" data-target="#despachoSelect" required>
                    <option value="">Seleccione</option>
                    <?php foreach ($fiscalias as $fiscalia): ?>
                        <option value="<?= (int) $fiscalia['id'] ?>"><?= htmlspecialchars($fiscalia['codigo'] . ' - ' . $fiscalia['nombre'], ENT_QUOTES, 'UTF-8') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Despacho</label>
                <select name="despacho_id" id="despachoSelect" class="form-select" required>
                    <option value="">Seleccione una fiscalía</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Imputado</label>
                <input type="text" name="imputado" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Agraviado</label>
                <input type="text" name="agraviado" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Delito</label>
                <input type="text" name="delito" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Fiscal Responsable</label>
                <input type="text" name="fiscal_responsable" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Folios</label>
                <input type="number" name="folios" min="0" class="form-control" required>
            </div>
            <div class="col-md-8">
                <label class="form-label">Correo Electrónico</label>
                <input type="email" name="correo_electronico" class="form-control" required>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Registrar Carpeta</button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
