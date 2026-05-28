<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../DAO/ProductoDAO.php';

$dao = new ProductoDAO($conexion);
$productos = $dao->getAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">Gestión de Productos</h4>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal_crear_producto">
        <i class="bi bi-plus-circle me-1"></i> Nuevo Producto
    </button>
</div>

<div class="table-responsive bg-white p-3 shadow-sm rounded">
    <table id="tablaProductos" class="table table-hover align-middle w-100">
        <thead class="table-light">
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($productos as $p): ?>
            <tr>
                <td class="fw-bold text-muted"><?php echo htmlspecialchars($p->codigo); ?></td>
                <td>
                    <div class="fw-bold"><?php echo htmlspecialchars($p->nombre); ?></div>
                    <small class="text-muted"><?php echo htmlspecialchars($p->descripcion); ?></small>
                </td>
                <td>$<?php echo number_format($p->precio, 2); ?></td>
                <td>
                    <?php if($p->stock <= $p->stock_minimo): ?>
                        <span class="badge bg-danger">
                            <i class="bi bi-arrow-down-circle"></i> <?php echo $p->stock; ?> (Bajo)
                        </span>
                    <?php else: ?>
                        <span class="badge bg-success">
                            <?php echo $p->stock; ?>
                        </span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($p->imagen1 || $p->imagen2 || $p->imagen3): ?>
                    <button class="btn btn-sm btn-warning text-dark" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modal_imagenes"
                            data-img1="<?php echo htmlspecialchars($p->imagen1); ?>"
                            data-img2="<?php echo htmlspecialchars($p->imagen2); ?>"
                            data-img3="<?php echo htmlspecialchars($p->imagen3); ?>"
                            title="Ver Imágenes">
                        <i class="bi bi-images"></i>
                    </button>
                    <?php endif; ?>
                    <button class="btn btn-sm btn-success" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modal_add_stock"
                            data-id="<?php echo $p->id; ?>"
                            data-nombre="<?php echo htmlspecialchars($p->nombre); ?>"
                            data-stock="<?php echo $p->stock; ?>"
                            title="Añadir Stock">
                        <i class="bi bi-box-arrow-in-down"></i>
                    </button>
                    <button class="btn btn-sm btn-warning text-dark" 
                            data-bs-toggle="modal" 
                            data-bs-target="#modal_remove_stock"
                            data-id="<?php echo $p->id; ?>"
                            data-nombre="<?php echo htmlspecialchars($p->nombre); ?>"
                            data-stock="<?php echo $p->stock; ?>"
                            title="Retirar Stock">
                        <i class="bi bi-box-arrow-up"></i>
                    </button>
                    <button class="btn btn-sm btn-info text-white"
                            data-bs-toggle="modal" 
                            data-bs-target="#modal_editar_producto"
                            data-id="<?php echo $p->id; ?>"
                            data-codigo="<?php echo htmlspecialchars($p->codigo); ?>"
                            data-nombre="<?php echo htmlspecialchars($p->nombre); ?>"
                            data-descripcion="<?php echo htmlspecialchars($p->descripcion); ?>"
                            data-precio="<?php echo $p->precio; ?>"
                            data-stock="<?php echo $p->stock; ?>"
                            data-stock_minimo="<?php echo $p->stock_minimo; ?>"
                            data-img1="<?php echo htmlspecialchars($p->imagen1); ?>"
                            data-img2="<?php echo htmlspecialchars($p->imagen2); ?>"
                            data-img3="<?php echo htmlspecialchars($p->imagen3); ?>"
                            title="Editar">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="eliminarProducto(<?php echo $p->id; ?>)" title="Eliminar">
                        <i class="bi bi-trash"></i>
                    </button>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php 
require_once 'modal_crear.php';
require_once 'modal_editar.php';
require_once 'modal_stock.php';
require_once 'modal_remove_stock.php';
require_once 'modal_imagenes.php';
?>

<script>
    function eliminarProducto(id) {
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
                window.location.href = "controllers/ProductoController.php?action=delete&id=" + id;
            }
        });
    }

    document.addEventListener("DOMContentLoaded", function() {
        const urlParams = new URLSearchParams(window.location.search);
        const res = urlParams.get('res');

        if (res === 'success') {
            Swal.fire('¡Registrado!', 'El producto se creó correctamente.', 'success');
        } else if (res === 'updated') {
            Swal.fire('¡Actualizado!', 'El producto fue actualizado.', 'success');
        } else if (res === 'deleted') {
            Swal.fire('¡Eliminado!', 'El producto fue eliminado.', 'success');
        } else if (res === 'stock_added') {
            Swal.fire('¡Stock Añadido!', 'El inventario ha sido actualizado.', 'success');
        } else if (res === 'stock_removed') {
            Swal.fire('¡Stock Retirado!', 'El inventario ha sido actualizado.', 'success');
        } else if (res === 'low_stock_warning') {
            Swal.fire('¡Stock Bajo!', 'Stock retirado, pero el producto ha alcanzado el nivel de stock mínimo.', 'warning');
        } else if (res === 'error_stock') {
            Swal.fire('Error', 'No hay suficiente stock para retirar esta cantidad.', 'error');
        }
    });
</script>
