
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$database = new Database();
$db = $database->connect();

$modelo = new Titulo($db);

$id = trim($_GET['id'] ?? '');

if ($id === '') {
    header('Location: index.php');
    exit;
}

$titulo = $modelo->obtenerPorId($id);

if (!$titulo) {
    header('Location: index.php?mensaje=no_encontrado');
    exit;
}

$publicadores = $modelo->obtenerPublicadores();
$errores = [];

$datos = $titulo;

$datos['fecha_pub'] = date(
    'Y-m-d\TH:i',
    strtotime($titulo['fecha_pub'])
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $campos = [
        'titulo',
        'tipo',
        'id_pub',
        'precio',
        'avance',
        'total_ventas',
        'notas',
        'fecha_pub',
        'contrato'
    ];

    foreach ($campos as $campo) {
        $datos[$campo] = trim($_POST[$campo] ?? '');
    }

    if ($datos['titulo'] === '' || strlen($datos['titulo']) > 60) {
        $errores[] = 'El título es obligatorio y debe tener máximo 60 caracteres.';
    }

    if ($datos['tipo'] === '' || strlen($datos['tipo']) > 15) {
        $errores[] = 'El tipo es obligatorio y debe tener máximo 15 caracteres.';
    }

    $publicadorValido = false;

    foreach ($publicadores as $publicador) {
        if ($publicador['id_pub'] === $datos['id_pub']) {
            $publicadorValido = true;
            break;
        }
    }

    if (!$publicadorValido) {
        $errores[] = 'Selecciona un publicador válido.';
    }

    foreach (['precio', 'avance', 'total_ventas'] as $campo) {
        if ($datos[$campo] !== '' && !is_numeric($datos[$campo])) {
            $errores[] = "El campo $campo debe contener un número válido.";
        } elseif ($datos[$campo] !== '' && (float)$datos[$campo] < 0) {
            $errores[] = "El campo $campo no puede ser negativo.";
        }
    }

    if ($datos['total_ventas'] !== '' &&
        filter_var($datos['total_ventas'], FILTER_VALIDATE_INT) === false) {
        $errores[] = 'El total de ventas debe ser un número entero.';
    }

    if (strlen($datos['notas']) > 255) {
        $errores[] = 'Las notas no pueden superar los 255 caracteres.';
    }

    $fechaValida = false;

    if ($datos['fecha_pub'] !== '') {
        $fecha = DateTime::createFromFormat('Y-m-d\TH:i', $datos['fecha_pub']);
        $fechaValida = $fecha !== false &&
            $fecha->format('Y-m-d\TH:i') === $datos['fecha_pub'];
    }

    if (!$fechaValida) {
        $errores[] = 'Introduce una fecha de publicación válida.';
    }

    if (!in_array($datos['contrato'], ['0', '1'], true)) {
        $errores[] = 'Selecciona un valor válido para el contrato.';
    }

    if (empty($errores)) {

        $datos['precio'] = $datos['precio'] === '' ? null : $datos['precio'];
        $datos['avance'] = $datos['avance'] === '' ? null : $datos['avance'];
        $datos['total_ventas'] = $datos['total_ventas'] === '' ? null : $datos['total_ventas'];

        $datos['fecha_pub'] = str_replace('T', ' ', $datos['fecha_pub']) . ':00';

        try {
            if ($modelo->actualizar($id, $datos)) {
                header('Location: index.php?mensaje=actualizado');
                exit;
            }

            $errores[] = 'No se pudieron actualizar los datos del título.';

        } catch (PDOException $e) {
            $errores[] = 'No se pudo actualizar el título.';
        }
    }
}

$tituloPagina = 'Editar título';

require_once __DIR__ . '/../../includes/header.php';

?>

<h1 class="h3 mb-4">Editar título</h1>

<?php if (!empty($errores)): ?>

    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errores as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

<?php endif; ?>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form method="POST">

            <div class="row">

                <div class="col-md-4 mb-3">
                    <label class="form-label">ID del título</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($titulo['id_titulo']) ?>"
                           disabled>
                </div>

                <div class="col-md-8 mb-3">
                    <label class="form-label">Nombre del libro</label>
                    <input type="text" name="titulo" maxlength="60"
                           class="form-control" required
                           value="<?= htmlspecialchars($datos['titulo']) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Tipo</label>
                    <input type="text" name="tipo" maxlength="15"
                           class="form-control" required
                           value="<?= htmlspecialchars($datos['tipo']) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Publicador</label>
                    <select name="id_pub" class="form-select" required>

                        <option value="">Seleccionar publicador</option>

                        <?php foreach ($publicadores as $publicador): ?>
                            <option value="<?= htmlspecialchars($publicador['id_pub']) ?>"
                                <?= $datos['id_pub'] === $publicador['id_pub'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($publicador['nombre_pub']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Precio</label>
                    <input type="number" name="precio" step="0.01"
                           min="0" class="form-control"
                           value="<?= htmlspecialchars((string)($datos['precio'] ?? '')) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Avance</label>
                    <input type="number" name="avance" step="0.01"
                           min="0" class="form-control"
                           value="<?= htmlspecialchars((string)($datos['avance'] ?? '')) ?>">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total de ventas</label>
                    <input type="number" name="total_ventas" step="1"
                           min="0" class="form-control"
                           value="<?= htmlspecialchars((string)($datos['total_ventas'] ?? '')) ?>">
                </div>

                <div class="col-md-12 mb-3">
                    <label class="form-label">Notas</label>
                    <textarea name="notas" maxlength="255"
                              class="form-control" rows="3"><?= htmlspecialchars($datos['notas']) ?></textarea>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fecha de publicación</label>
                    <input type="datetime-local" name="fecha_pub"
                           class="form-control" required
                           value="<?= htmlspecialchars($datos['fecha_pub']) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Contrato</label>
                    <select name="contrato" class="form-select" required>
                        <option value="1" <?= $datos['contrato'] === '1' ? 'selected' : '' ?>>Sí</option>
                        <option value="0" <?= $datos['contrato'] === '0' ? 'selected' : '' ?>>No</option>
                    </select>
                </div>

            </div>

            <div class="d-flex gap-2 mt-3">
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
