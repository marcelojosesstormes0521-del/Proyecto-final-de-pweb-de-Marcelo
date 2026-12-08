
<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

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

$tienda = new Tienda($db);
$registro = $tienda->obtenerPorId($id);

if (!$registro) {
    header('Location: index.php?mensaje=no_encontrado');
    exit;
}

if ($tienda->eliminar($id)) {
    header('Location: index.php?mensaje=eliminado');
} else {
    header('Location: index.php?mensaje=error_eliminar');
}

exit;
