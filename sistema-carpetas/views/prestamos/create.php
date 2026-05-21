<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Registrar Préstamo</h4>
            </div>
            <div class="card-body">
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label">Buscar carpeta por N°</label>
                        <input type="text" id="buscarNroCarpeta" class="form-control" placeholder="Ej. 12-2026">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" class="btn btn-outline-primary w-100" id="btnBuscarCarpeta">Buscar</button>
                    </div>
                </div>

                <div id="resultadoCarpeta" class="alert alert-secondary d-none"></div>

                <form method="post" action="index.php?controller=prestamo&action=store" id="prestamoForm">
                    <input type="hidden" name="carpeta_id" id="carpetaId" required>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Fiscalía Solicitante</label>
                            <input type="text" name="fiscalia_solicitante" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Solicitante</label>
                            <input type="text" name="solicitante" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fecha de Préstamo</label>
                            <input type="date" name="fecha_prestamo" class="form-control" required value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Motivo</label>
                            <textarea name="motivo" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-primary" type="submit">Registrar Préstamo</button>
                            <a class="btn btn-outline-secondary" href="index.php?controller=prestamo&action=reporte">Ver reporte</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Reglas del módulo</h5>
            </div>
            <div class="card-body">
                <ul class="mb-0 ps-3">
                    <li>Solo se pueden prestar carpetas en estado `ARCHIVO_CENTRAL` o `DEVUELTA`.</li>
                    <li>Las carpetas `DESARCHIVADA` no aparecerán disponibles.</li>
                    <li>El sistema actualiza estado e histórico automáticamente.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
