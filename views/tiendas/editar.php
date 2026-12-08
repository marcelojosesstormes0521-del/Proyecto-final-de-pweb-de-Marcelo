
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

$id = trim($_GET['id'] ?? '');
$error = '';

if ($id === '') {
    header('Location: index.php');
    exit;
}

$registro = $tienda->obtenerPorId($id);

if (!$registro) {
    header('Location: index.php?mensaje=no_encontrado');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'nombre_tienda' => trim($_POST['nombre_tienda'] ?? ''),
        'direcc_tienda' => trim($_POST['direcc_tienda'] ?? ''),
        'ciudad' => trim($_POST['ciudad'] ?? ''),
        'estado' => trim($_POST['estado'] ?? ''),
        'pais' => trim($_POST['pais'] ?? ''),
        'cod_postal' => trim($_POST['cod_postal'] ?? ''),
        'terminos' => trim($_POST['terminos'] ?? '')
    ];

    if (in_array('', $datos, true)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        try {
            if ($tienda->actualizar($id, $datos)) {
                header('Location: index.php?mensaje=actualizado');
                exit;
            }

            $error = 'No se pudieron actualizar los datos de la tienda.';

        } catch (PDOException $e) {
            $error = 'Ocurrió un error al actualizar la tienda.';
        }
    }

    $registro = array_merge($registro, $datos);
}

$tituloPagina = 'Editar Tienda';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Editar tienda</h2>
    <p class="text-muted">Modifica la información de la tienda seleccionada.</p>
</div>

<?php if ($error !== ''): ?>

    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>

<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST">

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">ID de tienda</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($registro['id_tienda']) ?>"
                           disabled>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text" name="nombre_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($registro['nombre_tienda']) ?>">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda"
                           class="form-control" maxlength="40" required
                           value="<?= htmlspecialchars($registro['direcc_tienda']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad"
                           class="form-control" maxlength="15" required
                           value="<?= htmlspecialchars($registro['ciudad']) ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado"
                           class="form-control" maxlength="2" required
                           value="<?= htmlspecialchars($registro['estado']) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais"
                           class="form-control" maxlength="3" required
                           value="<?= htmlspecialchars($registro['pais']) ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal"
                           class="form-control" maxlength="5" required
                           value="<?= htmlspecialchars($registro['cod_postal']) ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos"
                           class="form-control" maxlength="6" required
                           value="<?= htmlspecialchars($registro['terminos']) ?>">
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar cambios
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
