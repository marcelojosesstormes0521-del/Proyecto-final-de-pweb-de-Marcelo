
<?php

if (!isset($tituloPagina)) {
    $tituloPagina = 'BookManager';
}

$paginaActual = basename($_SERVER['PHP_SELF']);
$rutaBase = '';

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tituloPagina) ?> | BookManager</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand fw-bold" href="<?= $rutaBase ?>/index.php">
            <i class="bi bi-book-half"></i> BookManager de Marcelo Storme
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false"
                aria-label="Mostrar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link <?= $paginaActual === 'index.php' && !str_contains($_SERVER['SCRIPT_NAME'], '/views/') ? 'active' : '' ?>"
                       href="<?= $rutaBase ?>/index.php">
                        <i class="bi bi-house-door"></i> Inicio
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['SCRIPT_NAME'], '/views/tiendas/') ? 'active' : '' ?>"
                       href="<?= $rutaBase ?>/views/tiendas/index.php">
                        <i class="bi bi-shop"></i> Tiendas
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= str_contains($_SERVER['SCRIPT_NAME'], '/views/titulos/') ? 'active' : '' ?>"
                       href="<?= $rutaBase ?>/views/titulos/index.php">
                        <i class="bi bi-book"></i> Títulos
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<main class="container py-4">
