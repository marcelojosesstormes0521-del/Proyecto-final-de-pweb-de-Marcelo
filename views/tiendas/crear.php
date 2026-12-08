
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$database = new Database();
$db = $database->connect();

$tienda = new Tienda($db);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        'id_tienda' => trim($_POST['id_tienda'] ?? ''),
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
    } elseif (strlen($datos['id_tienda']) > 4) {
        $error = 'El ID de tienda no puede superar los 4 caracteres.';
    } else {
        try {
            if ($tienda->crear($datos)) {
                header('Location: index.php?mensaje=creado');
                exit;
            }

            $error = 'No se pudo registrar la tienda.';

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Ya existe una tienda con ese ID.';
            } else {
                $error = 'Ocurrió un error al registrar la tienda.';
            }
        }
    }
}

$tituloPagina = 'Registrar Tienda';

require_once __DIR__ . '/../../includes/header.php';

?>

<div class="mb-4">
    <h2 class="fw-bold">Registrar nueva tienda</h2>
    <p class="text-muted">Completa los datos para registrar una tienda.</p>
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
                    <input type="text" name="id_tienda" class="form-control"
                           maxlength="4" required
                           value="<?= htmlspecialchars($_POST['id_tienda'] ?? '') ?>">
                    <small class="text-muted">Máximo 4 caracteres.</small>
                </div>

                <div class="col-md-8">
                    <label class="form-label">Nombre de la tienda</label>
                    <input type="text" name="nombre_tienda" class="form-control"
                           maxlength="40" required
                           value="<?= htmlspecialchars($_POST['nombre_tienda'] ?? '') ?>">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Dirección</label>
                    <input type="text" name="direcc_tienda" class="form-control"
                           maxlength="40" required
                           value="<?= htmlspecialchars($_POST['direcc_tienda'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Ciudad</label>
                    <input type="text" name="ciudad" class="form-control"
                           maxlength="15" required
                           value="<?= htmlspecialchars($_POST['ciudad'] ?? '') ?>">
                </div>

                <div class="col-md-2">
                    <label class="form-label">Estado</label>
                    <input type="text" name="estado" class="form-control"
                           maxlength="2" required
                           value="<?= htmlspecialchars($_POST['estado'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">País</label>
                    <input type="text" name="pais" class="form-control"
                           maxlength="3" required
                           value="<?= htmlspecialchars($_POST['pais'] ?? '') ?>">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Código postal</label>
                    <input type="text" name="cod_postal" class="form-control"
                           maxlength="5" required
                           value="<?= htmlspecialchars($_POST['cod_postal'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">Términos</label>
                    <input type="text" name="terminos" class="form-control"
                           maxlength="6" required
                           value="<?= htmlspecialchars($_POST['terminos'] ?? '') ?>">
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> Guardar tienda
                </button>

                <a href="index.php" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
