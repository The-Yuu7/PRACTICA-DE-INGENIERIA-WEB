<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><?= $editFiscalia ? 'Editar Fiscalía' : 'Nueva Fiscalía' ?></h5>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?controller=fiscalia&action=<?= $editFiscalia ? 'update' : 'store' ?>">
                    <?php if ($editFiscalia): ?>
                        <input type="hidden" name="id" value="<?= (int) $editFiscalia['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Código</label>
                        <input type="text" name="codigo" class="form-control" required value="<?= htmlspecialchars($editFiscalia['codigo'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($editFiscalia['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="activo" class="form-select" required>
                            <option value="1" <?= (($editFiscalia['activo'] ?? 1) == 1) ? 'selected' : '' ?>>Activo</option>
                            <option value="0" <?= isset($editFiscalia['activo']) && (int) $editFiscalia['activo'] === 0 ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Guardar</button>
                        <?php if ($editFiscalia): ?>
                            <a class="btn btn-outline-secondary" href="index.php?controller=fiscalia&action=index">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Listado de Fiscalías</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($fiscalias as $fiscalia): ?>
                            <tr>
                                <td><?= (int) $fiscalia['id'] ?></td>
                                <td><?= htmlspecialchars($fiscalia['codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($fiscalia['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge text-bg-<?= (int) $fiscalia['activo'] === 1 ? 'success' : 'secondary' ?>">
                                        <?= (int) $fiscalia['activo'] === 1 ? 'Activa' : 'Inactiva' ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="index.php?controller=fiscalia&action=index&edit=<?= (int) $fiscalia['id'] ?>">Editar</a>
                                    <a class="btn btn-sm btn-outline-danger" href="index.php?controller=fiscalia&action=delete&id=<?= (int) $fiscalia['id'] ?>" onclick="return confirm('¿Eliminar esta fiscalía?')">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
