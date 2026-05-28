<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../DAO/UsuarioDAO.php';

$dao = new UsuarioDAO($conexion);
$usuarios = $dao->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Gestión de Usuarios</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_crear_usuario">
        <i class="bi bi-person-plus me-1"></i> Nuevo Usuario
    </button>
</div>

<div class="table-responsive bg-white p-3 shadow-sm rounded">
    <table id="tablaUsuarios" class="table table-hover align-middle w-100">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($usuarios as $u): ?>
            <tr>
                <td class="fw-bold text-muted"><?php echo htmlspecialchars($u->id); ?></td>
                <td class="fw-bold">
                    <?php echo htmlspecialchars($u->username); ?>
                    <?php if($u->id == $_SESSION['user_id']) echo '<span class="badge bg-success ms-2">Tú</span>'; ?>
                </td>
                <td>
                    <?php 
                        $color = ($u->rol == 'admin') ? 'danger' : 'info';
                    ?>
                    <span class="badge bg-<?php echo $color; ?>"><?php echo htmlspecialchars(strtoupper($u->rol)); ?></span>
                </td>
                <td>
                    <button class="btn btn-sm btn-info text-white"
                            data-bs-toggle="modal" 
                            data-bs-target="#modal_editar_usuario"
                            data-id="<?php echo $u->id; ?>"
                            data-username="<?php echo htmlspecialchars($u->username); ?>"
                            data-rol="<?php echo htmlspecialchars($u->rol); ?>"
                            title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <?php if($u->id != $_SESSION['user_id']): ?>
                    <button class="btn btn-sm btn-danger" onclick="eliminarUsuario(<?php echo $u->id; ?>)" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php 
require_once 'modal_crear.php';
require_once 'modal_editar.php';
?>

<script>
    function eliminarUsuario(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás revertir esta acción",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "controllers/UsuarioController.php?action=delete&id=" + id;
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const res = urlParams.get('res');

        if (res === 'success') {
            Swal.fire('¡Registrado!', 'El usuario se creó correctamente.', 'success');
        } else if (res === 'updated') {
            Swal.fire('¡Actualizado!', 'El usuario fue actualizado.', 'success');
        } else if (res === 'deleted') {
            Swal.fire('¡Eliminado!', 'El usuario fue eliminado.', 'success');
        } else if (res === 'error_self') {
            Swal.fire('Error', 'No puedes eliminar tu propio usuario.', 'error');
        }
    });
</script>
