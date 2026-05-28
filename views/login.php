<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso al Sistema - Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { 
            background-color: #f2f5f7; 
            background-image: url('../assets/img/fondo.png');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif;
        }
        .login-container { width: 100%; max-width: 380px; }
        .gov-card {
            background: #ffffff;
            border: 1px solid #d1d5db;
            border-top: 4px solid #1a365d;
            border-radius: 0;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .gov-label { font-weight: 600; color: #374151; font-size: 0.85rem; text-transform: uppercase; }
        .form-control { border-radius: 0; border: 1px solid #9ca3af; padding: 0.6rem; }
        .form-control:focus { border-color: #1a365d; box-shadow: none; }
        .btn-gov { 
            background-color: #1a365d; color: white; border-radius: 0; 
            font-weight: 700; padding: 0.7rem; border: none; transition: background 0.3s;
        }
        .btn-gov:hover { background-color: #2c5282; color: white; }
        .brand-text { color: #1a365d; letter-spacing: -0.5px; }
    </style>
</head>
<body>

<div class="login-container px-3">
    <div class="text-center mb-4">
        <img src="../assets/img/logo.png" alt="Logo" style="max-height: 55px; width: auto;" class="mb-2">
        <h4 class="fw-bold brand-text mb-0">SISTEMA INVENTARIO</h4>
        <small class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">Gestión y Control de Productos</small>
    </div>

    <div class="gov-card">
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger rounded-0 small py-2 border-0 mb-4 text-center">
                <?php echo htmlspecialchars($_SESSION['error']); ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="../controllers/LoginController.php?action=login" method="POST">
            <div class="mb-3">
                <label class="gov-label mb-1">Nombre de Usuario</label>
                <input type="text" name="username" class="form-control" required autofocus autocomplete="off">
            </div>

            <div class="mb-4">
                <label class="gov-label mb-1">Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-gov w-100 text-uppercase shadow-sm">Entrar al Sistema</button>
        </form>
    </div>
    
    <div class="text-center mt-4">
        <p class="text-muted mb-0" style="font-size: 0.75rem;">
        </p>
        <p class="text-muted small" style="font-size: 0.65rem;">Richard Gerardo GArcia Escobedo - TECNOLOGICO LORETO</p>
    </div>
</div>

</body>
</html>
