
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);
$tiendas = $tienda->obtenerTodas();

$mensajes = [
    'creado' => [
        'success',
        '¡La tienda se registró correctamente!'
    ],
    'actualizado' => [
        'success',
        '¡La tienda se actualizó correctamente!'
    ],
    'eliminado' => [
        'success',
        '¡La tienda se eliminó correctamente!'
    ],
    'no_encontrado' => [
        'warning',
        'La tienda solicitada no existe.'
    ],
    'error_eliminar' => [
        'danger',
        'No se pudo eliminar la tienda.'
    ]
];

$mensaje = $_GET['mensaje'] ?? '';

$tituloPagina = 'Gestión de Tiendas';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-1">Gestión de Tiendas</h2>
        <p class="text-muted mb-0">
            Administra las tiendas registradas en BookManager.
        </p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nueva tienda
    </a>
</div>

<?php if (isset($mensajes[$mensaje])): ?>

    <div class="alert alert-<?= $mensajes[$mensaje][0] ?> alert-dismissible fade show"
         role="alert">

        <?= htmlspecialchars($mensajes[$mensaje][1]) ?>

        <button type="button" class="btn-close"
                data-bs-dismiss="alert" aria-label="Cerrar">
        </button>

    </div>

<?php endif; ?>

<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Tiendas registradas</h5>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Ciudad</th>
                        <th>Estado</th>
                        <th>País</th>
                        <th>Código postal</th>
                        <th>Términos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($tiendas) > 0): ?>

                        <?php foreach ($tiendas as $registro): ?>

                            <tr>
                                <td><?= htmlspecialchars($registro['id_tienda']) ?></td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($registro['nombre_tienda']) ?>
                                </td>

                                <td><?= htmlspecialchars($registro['direcc_tienda']) ?></td>

                                <td><?= htmlspecialchars($registro['ciudad']) ?></td>

                                <td><?= htmlspecialchars($registro['estado']) ?></td>

                                <td><?= htmlspecialchars($registro['pais']) ?></td>

                                <td><?= htmlspecialchars($registro['cod_postal']) ?></td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= htmlspecialchars($registro['terminos']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="editar.php?id=<?= urlencode($registro['id_tienda']) ?>"
                                           class="btn btn-sm btn-warning"
                                           title="Editar"
                                           aria-label="Editar tienda">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="eliminar.php" method="POST"
                                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar esta tienda?');">

                                            <input type="hidden" name="id"
                                                   value="<?= htmlspecialchars($registro['id_tienda']) ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Eliminar"
                                                    aria-label="Eliminar tienda">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                No hay tiendas registradas.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

    <div class="card-footer bg-white text-muted">
        Total de tiendas: <strong><?= count($tiendas) ?></strong>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
