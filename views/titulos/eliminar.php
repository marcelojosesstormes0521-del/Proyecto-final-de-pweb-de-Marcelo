
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = trim($_POST['id'] ?? '');

if ($id === '') {
    header('Location: index.php?mensaje=error_eliminar');
    exit;
}

$database = new Database();
$db = $database->connect();

$modelo = new Titulo($db);

$titulo = $modelo->obtenerPorId($id);

if (!$titulo) {
    header('Location: index.php?mensaje=no_encontrado');
    exit;
}

try {
    if ($modelo->eliminar($id)) {
        header('Location: index.php?mensaje=eliminado');
    } else {
        header('Location: index.php?mensaje=error_eliminar');
    }

    exit;

} catch (PDOException $e) {
    header('Location: index.php?mensaje=error_eliminar');
    exit;
}
