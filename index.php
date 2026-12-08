
<?php
$tituloPagina = 'Inicio';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row mb-4">
    <div class="col-12">
        <h1 class="fw-bold">Bienvenido a BookManager</h1>
        <p class="text-muted">
            Sistema de gestión de inventario y distribución de libros.
        </p>
    </div>
</div>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <i class="bi bi-shop fs-1 text-primary"></i>

                <h4 class="mt-3">Gestión de tiendas</h4>

                <p class="text-muted">
                    Registra, consulta, modifica y elimina las tiendas
                    asociadas al sistema.
                </p>

                <a href="/views/tiendas/index.php"
                   class="btn btn-primary">
                    Administrar tiendas
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body p-4">
                <i class="bi bi-book fs-1 text-success"></i>

                <h4 class="mt-3">Gestión de títulos</h4>

                <p class="text-muted">
                    Registra, consulta, modifica y elimina las tiendas
                    asociadas al sistema.
                </p>

                     <a href="/views/titulos/index.php" class="btn btn-primary">
                        Gestionar títulos
                     </a>
            </div>
        </div>
    </div>

</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
