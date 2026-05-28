<?php
require_once __DIR__ . '/includes/config.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: views/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventario</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <div id="loader-wrapper">
        <div class="loader"></div>
    </div>
   
    <div id="overlay" class="sidebar-overlay"></div>
    <div class="main-wrapper">
        <?php include 'partials/sidebar.php'; ?>

        <div class="content-area">
            <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-3">
                <div class="container-fluid p-0">
                    <button type="button" id="sidebarCollapse" class="btn btn-outline-secondary me-3">
                        <i class="bi bi-list"></i>
                    </button>
                    <div class="fw-bold fs-4">Inventario</div>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <?php
                    $view = isset($_GET['view']) ? $_GET['view'] : 'dashboard';
                    $path = "views/" . $view . ".php";
                    
                    if(file_exists($path)) {
                        include $path;
                    } else {
                        include 'views/dashboard.php'; 
                    }
                ?>
            </div>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');

    document.getElementById('sidebarCollapse').addEventListener('click', function () {
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
    });

    overlay.addEventListener('click', function () {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
    });

    window.addEventListener('load', function() {
        const loader = document.getElementById('loader-wrapper');
        setTimeout(() => {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        }, 600);
    });
</script>

<?php 
    if (isset($view)) {
        $v = time();
        if (strpos($view, 'Productos') !== false) {
            echo '<script src="assets/js/productos.js?v=' . $v . '"></script>';
        } elseif (strpos($view, 'Usuarios') !== false) {
            echo '<script src="assets/js/usuarios.js?v=' . $v . '"></script>';
        }
    }
?>

</body>
</html>
