<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../DAO/UsuarioDAO.php';

session_start();
$dao = new UsuarioDAO($conexion);
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $user = $dao->getByUsername($username);

        if ($user && password_verify($password, $user->password)) {
            $_SESSION['user_id'] = $user->id;
            $_SESSION['username'] = $user->username;
            $_SESSION['user_rol'] = $user->rol;
            header('Location: ../index.php?view=dashboard');
            exit;
        } else {
            $_SESSION['error'] = 'Usuario o contraseña incorrectos.';
            header('Location: ../views/login.php');
            exit;
        }
    }
}

if ($action == 'logout') {
    session_destroy();
    header('Location: ../views/login.php');
    exit;
}
?>
