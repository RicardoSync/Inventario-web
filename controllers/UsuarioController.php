<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../DAO/UsuarioDAO.php';

session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['user_rol'] !== 'admin') {
    die("Acceso denegado.");
}

$dao = new UsuarioDAO($conexion);
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'create') {
    $pass = $_POST['password'];
    $hash = password_hash($pass, PASSWORD_DEFAULT);

    $dto = new UsuarioDTO(
        null,
        $_POST['username'] ?? '',
        $hash,
        $_POST['rol'] ?? 'cajero'
    );
    $dao->create($dto);
    header("Location: ../index.php?view=Usuarios/lista&res=success");
    exit;
}

if ($action == 'update') {
    $pass = $_POST['password'];
    $hash = !empty($pass) ? password_hash($pass, PASSWORD_DEFAULT) : '';

    $dto = new UsuarioDTO(
        intval($_POST['id']),
        $_POST['username'] ?? '',
        $hash,
        $_POST['rol'] ?? 'cajero'
    );
    $dao->update($dto);
    header("Location: ../index.php?view=Usuarios/lista&res=updated");
    exit;
}

if ($action == 'delete') {
    $id = intval($_GET['id']);
    if ($id != $_SESSION['user_id']) {
        $dao->delete($id);
        header("Location: ../index.php?view=Usuarios/lista&res=deleted");
    } else {
        header("Location: ../index.php?view=Usuarios/lista&res=error_self");
    }
    exit;
}
?>
