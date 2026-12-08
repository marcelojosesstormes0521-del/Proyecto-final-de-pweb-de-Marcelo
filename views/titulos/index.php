
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$modelo = new Titulo($db);
$titulos = $modelo->obtenerTodas();

$mensajes = [
    'creado' => [
        'success',
        '¡El título se registró correctamente!'
    ],
    'actualizado' => [
        'success',
        '¡El título se actualizó correctamente!'
    ],
    'eliminado' => [
        'success',
        '¡El título se eliminó correctamente!'
    ],
    'no_encontrado' => [
        'warning',
        'El título solicitado no existe.'
    ],
    'error_eliminar' => [
        'danger',
        'No se pudo eliminar el título.'
    ]
];

$mensaje = $_GET['mensaje'] ?? '';

$tituloPagina = 'Gestión de títulos';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">Gestión de títulos</h1>
        <p class="text-muted mb-0">Administra el catálogo de libros.</p>
    </div>

    <a href="crear.php" class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Nuevo título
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
        <h5 class="mb-0">Títulos registrados</h5>
    </div>

    <div class="card-body">

        <?php if (count($titulos) > 0): ?>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Tipo</th>
                            <th>Publicador</th>
                            <th>Precio</th>
                            <th>Fecha de publicación</th>
                            <th>Contrato</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($titulos as $registro): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars($registro['id_titulo']) ?>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($registro['titulo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['tipo']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['nombre_pub'] ?? 'Sin publicador') ?>
                                </td>

                                <td>
                                    <?= $registro['precio'] !== null
                                        ? '$' . number_format((float)$registro['precio'], 2)
                                        : 'No especificado' ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($registro['fecha_pub']) ?>
                                </td>

                                <td>
                                    <?php if ($registro['contrato'] === '1'): ?>
                                        <span class="badge bg-success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactivo</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <div class="d-flex gap-2">

                                        <a href="editar.php?id=<?= urlencode($registro['id_titulo']) ?>"
                                           class="btn btn-sm btn-warning"
                                           title="Editar"
                                           aria-label="Editar título">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form method="POST" action="eliminar.php"
                                              onsubmit="return confirm('¿Estás seguro de que deseas eliminar este título?');">

                                            <input type="hidden" name="id"
                                                   value="<?= htmlspecialchars($registro['id_titulo']) ?>">

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Eliminar"
                                                    aria-label="Eliminar título">
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>
            </div>

        <?php else: ?>

            <div class="alert alert-info mb-0">
                No hay títulos registrados.
            </div>

        <?php endif; ?>

    </div>

    <div class="card-footer bg-white text-muted">
        Total de títulos: <strong><?= count($titulos) ?></strong>
    </div>

</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
