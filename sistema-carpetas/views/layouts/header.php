<?php
$currentController = $_GET['controller'] ?? 'carpeta';
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Control de Carpetas Fiscales</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/css/app.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark shadow-sm bg-institucional">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="index.php">Archivo Central</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item"><a class="nav-link <?= $currentController === 'carpeta' ? 'active' : '' ?>" href="index.php?controller=carpeta&action=index">Carpetas</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentController === 'fiscalia' ? 'active' : '' ?>" href="index.php?controller=fiscalia&action=index">Fiscalías</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentController === 'despacho' ? 'active' : '' ?>" href="index.php?controller=despacho&action=index">Despachos</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentController === 'prestamo' ? 'active' : '' ?>" href="index.php?controller=prestamo&action=create">Préstamos</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentController === 'devolucion' ? 'active' : '' ?>" href="index.php?controller=devolucion&action=index">Devoluciones</a></li>
                <li class="nav-item"><a class="nav-link <?= $currentController === 'desarchivamiento' ? 'active' : '' ?>" href="index.php?controller=desarchivamiento&action=index">Desarchivamiento</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4">
    <?php if ($flash): ?>
        <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
