<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0"><?= $editDespacho ? 'Editar Despacho' : 'Nuevo Despacho' ?></h5>
            </div>
            <div class="card-body">
                <form method="post" action="index.php?controller=despacho&action=<?= $editDespacho ? 'update' : 'store' ?>">
                    <?php if ($editDespacho): ?>
                        <input type="hidden" name="id" value="<?= (int) $editDespacho['id'] ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label class="form-label">Fiscalía</label>
                        <select name="fiscalia_id" class="form-select" required>
                            <option value="">Seleccione</option>
                            <?php foreach ($fiscalias as $fiscalia): ?>
                                <option value="<?= (int) $fiscalia['id'] ?>" <?= isset($editDespacho['fiscalia_id']) && (int) $editDespacho['fiscalia_id'] === (int) $fiscalia['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($fiscalia['codigo'] . ' - ' . $fiscalia['nombre'], ENT_QUOTES, 'UTF-8') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($editDespacho['nombre'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estado</label>
                        <select name="activo" class="form-select" required>
                            <option value="1" <?= (($editDespacho['activo'] ?? 1) == 1) ? 'selected' : '' ?>>Activo</option>
                            <option value="0" <?= isset($editDespacho['activo']) && (int) $editDespacho['activo'] === 0 ? 'selected' : '' ?>>Inactivo</option>
                        </select>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" type="submit">Guardar</button>
                        <?php if ($editDespacho): ?>
                            <a class="btn btn-outline-secondary" href="index.php?controller=despacho&action=index">Cancelar</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">Listado de Despachos</h5>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Fiscalía</th>
                            <th>Despacho</th>
                            <th>Estado</th>
                            <th class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($despachos as $despacho): ?>
                            <tr>
                                <td><?= (int) $despacho['id'] ?></td>
                                <td><?= htmlspecialchars($despacho['fiscalia_codigo'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($despacho['nombre'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge text-bg-<?= (int) $despacho['activo'] === 1 ? 'success' : 'secondary' ?>">
                                        <?= (int) $despacho['activo'] === 1 ? 'Activo' : 'Inactivo' ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-primary" href="index.php?controller=despacho&action=index&edit=<?= (int) $despacho['id'] ?>">Editar</a>
                                    <a class="btn btn-sm btn-outline-danger" href="index.php?controller=despacho&action=delete&id=<?= (int) $despacho['id'] ?>" onclick="return confirm('¿Eliminar este despacho?')">Eliminar</a>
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
