<?php
function estadoBadgeClass(string $estado): string
{
    return match ($estado) {
        'ARCHIVO_CENTRAL' => 'secondary',
        'PRESTADA' => 'warning',
        'DEVUELTA' => 'success',
        'DESARCHIVADA' => 'dark',
        default => 'light',
    };
}

require __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-4">
    <div>
        <h3 class="mb-1">Consulta de Carpetas Fiscales</h3>
        <p class="text-muted mb-0">Gestión integral del Archivo Central.</p>
    </div>
    <a class="btn btn-primary" href="index.php?controller=carpeta&action=create">Nueva Carpeta</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Filtros de búsqueda</h5>
    </div>
    <div class="card-body">
        <form method="get" class="row g-3">
            <input type="hidden" name="controller" value="carpeta">
            <input type="hidden" name="action" value="index">
            <div class="col-md-3">
                <label class="form-label">N° Carpeta</label>
                <input type="text" name="nro_carpeta" class="form-control" value="<?= htmlspecialchars($filters['nro_carpeta'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fiscalía</label>
                <select name="fiscalia_id" id="filtroFiscalia" class="form-select" data-target="#filtroDespacho">
                    <option value="">Todas</option>
                    <?php foreach ($fiscalias as $fiscalia): ?>
                        <option value="<?= (int) $fiscalia['id'] ?>" <?= (string) $filters['fiscalia_id'] === (string) $fiscalia['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($fiscalia['codigo'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Despacho</label>
                <select name="despacho_id" id="filtroDespacho" class="form-select" data-selected="<?= htmlspecialchars((string) $filters['despacho_id'], ENT_QUOTES, 'UTF-8') ?>">
                    <option value="">Todos</option>
                    <?php foreach ($despachos as $despacho): ?>
                        <option value="<?= (int) $despacho['id'] ?>" <?= (string) $filters['despacho_id'] === (string) $despacho['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($despacho['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Estado</label>
                <select name="estado" class="form-select">
                    <option value="">Todos</option>
                    <?php foreach (['ARCHIVO_CENTRAL', 'PRESTADA', 'DEVUELTA', 'DESARCHIVADA'] as $estado): ?>
                        <option value="<?= $estado ?>" <?= $filters['estado'] === $estado ? 'selected' : '' ?>><?= $estado ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Desde</label>
                <input type="date" name="fecha_desde" class="form-control" value="<?= htmlspecialchars($filters['fecha_desde'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Fecha Hasta</label>
                <input type="date" name="fecha_hasta" class="form-control" value="<?= htmlspecialchars($filters['fecha_hasta'], ENT_QUOTES, 'UTF-8') ?>">
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filtrar</button>
                <a class="btn btn-outline-secondary" href="index.php?controller=carpeta&action=index">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Listado de Carpetas</h5>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>N° Carpeta</th>
                    <th>Imputado</th>
                    <th>Agraviado</th>
                    <th>Delito</th>
                    <th>Fiscalía</th>
                    <th>Despacho</th>
                    <th>Fiscal Responsable</th>
                    <th>Folios</th>
                    <th>Correo</th>
                    <th>Estado</th>
                    <th>Estado Archivo</th>
                    <th>Fecha Registro</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($carpetas)): ?>
                    <tr><td colspan="13" class="text-center text-muted py-4">No se encontraron registros.</td></tr>
                <?php endif; ?>
                <?php foreach ($carpetas as $carpeta): ?>
                    <tr>
                        <td><?= htmlspecialchars($carpeta['nro_carpeta_fiscal'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['imputado'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['agraviado'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['delito'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['fiscalia_codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['despacho_nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['fiscal_responsable'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= (int) $carpeta['folios'] ?></td>
                        <td><?= htmlspecialchars($carpeta['correo_electronico'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><span class="badge text-bg-<?= estadoBadgeClass($carpeta['estado']) ?>"><?= htmlspecialchars($carpeta['estado'], ENT_QUOTES, 'UTF-8') ?></span></td>
                        <td><?= htmlspecialchars($carpeta['estado_archivo'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($carpeta['fecha_registro'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-dark" href="index.php?controller=carpeta&action=historico&id=<?= (int) $carpeta['id'] ?>">Ver histórico</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
