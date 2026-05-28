<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../DAO/ProductoDAO.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    die("Acceso denegado.");
}

$dao = new ProductoDAO($conexion);
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'create') {
    $dto = new ProductoDTO(
        null,
        $_POST['codigo'] ?? '',
        $_POST['nombre'] ?? '',
        $_POST['descripcion'] ?? '',
        floatval($_POST['precio'] ?? 0),
        intval($_POST['stock'] ?? 0),
        intval($_POST['stock_minimo'] ?? 5)
    );
    $dao->create($dto);
    header("Location: ../index.php?view=Productos/lista&res=success");
    exit;
}

if ($action == 'update') {
    $dto = new ProductoDTO(
        intval($_POST['id']),
        $_POST['codigo'] ?? '',
        $_POST['nombre'] ?? '',
        $_POST['descripcion'] ?? '',
        floatval($_POST['precio'] ?? 0),
        intval($_POST['stock'] ?? 0),
        intval($_POST['stock_minimo'] ?? 5)
    );
    $dao->update($dto);
    header("Location: ../index.php?view=Productos/lista&res=updated");
    exit;
}

if ($action == 'add_stock') {
    $id = intval($_POST['id']);
    $cantidad = intval($_POST['cantidad']);
    $dao->addStock($id, $cantidad);
    header("Location: ../index.php?view=Productos/lista&res=stock_added");
    exit;
}

if ($action == 'delete') {
    $id = intval($_GET['id']);
    $dao->delete($id);
    header("Location: ../index.php?view=Productos/lista&res=deleted");
    exit;
}
?>
