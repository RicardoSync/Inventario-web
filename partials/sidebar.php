<nav id="sidebar">
    <div class="sidebar-header text-center">
        <img src="assets/img/logo.png" alt="Logo" style="max-height: 40px; margin-bottom: 10px;">
        <h4 class="mb-0">Inventario</h4>
        <small class="text-white-50 mt-1 d-block">
            <i class="bi bi-person-circle"></i> <?php echo ucfirst($_SESSION['user_rol'] ?? 'Usuario'); ?>
        </small>
    </div>

    <ul class="list-unstyled components">
        <li>
            <small class="text-uppercase fw-bold px-3 pt-3 pb-1 d-block text-muted" style="font-size: 10px; letter-spacing: 1px; color: #95a5a6 !important;">Operaciones</small>
        </li>
        <li>
            <a href="index.php?view=dashboard">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>

        <li>
            <small class="text-uppercase fw-bold px-3 pt-3 pb-1 d-block text-muted" style="font-size: 10px; letter-spacing: 1px; color: #95a5a6 !important;">Inventario</small>
        </li>
        <li>
            <a href="#productosSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="bi bi-box-seam me-2"></i> Productos
            </a>
            <ul class="collapse list-unstyled" id="productosSubmenu">
                <li><a href="index.php?view=Productos/lista" class="ps-5">Lista General</a></li>
            </ul>
        </li>

        <?php if (isset($_SESSION['user_rol']) && $_SESSION['user_rol'] === 'admin'): ?>
        <li>
            <small class="text-uppercase fw-bold px-3 pt-3 pb-1 d-block text-muted" style="font-size: 10px; letter-spacing: 1px; color: #95a5a6 !important;">Administración</small>
        </li>
        <li>
            <a href="#usuariosSubmenu" data-bs-toggle="collapse" aria-expanded="false" class="dropdown-toggle">
                <i class="bi bi-people-fill me-2"></i> Usuarios
            </a>
            <ul class="collapse list-unstyled" id="usuariosSubmenu">
                <li><a href="index.php?view=Usuarios/lista" class="ps-5">Gestión de Usuarios</a></li>
            </ul>
        </li>
        <?php endif; ?>

        <li class="mt-4">
            <hr class="text-white-50 my-2">
            <a href="controllers/LoginController.php?action=logout" class="text-danger fw-bold">
                <i class="bi bi-box-arrow-left me-2"></i> Cerrar Sesión
            </a>
        </li>
    </ul>
</nav>
