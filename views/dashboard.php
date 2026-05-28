<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../DAO/ProductoDAO.php';

$dao = new ProductoDAO($conexion);
$totalProductos = $dao->countTotal();
$stockBajo = $dao->countLowStock();
$lowStockProducts = $dao->getLowStockProducts();
$allProducts = $dao->getAll();
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold text-secondary">Dashboard</h3>
</div>

<div class="row">
    <div class="col-12 col-md-6 mb-4">
        <div class="card p-4 shadow-sm border-0" style="border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 12px; letter-spacing: 1px;">Total de Productos</h6>
                    <h2 class="fw-bold mb-0 text-primary"><?php echo htmlspecialchars($totalProductos); ?></h2>
                </div>
                <div style="font-size: 40px; color: #3498db; opacity: 0.8;">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-6 mb-4">
        <div class="card p-4 shadow-sm border-0" style="border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted text-uppercase fw-bold mb-1" style="font-size: 12px; letter-spacing: 1px;">Productos con Stock Bajo</h6>
                    <h2 class="fw-bold mb-0 <?php echo $stockBajo > 0 ? 'text-danger' : 'text-success'; ?>"><?php echo htmlspecialchars($stockBajo); ?></h2>
                </div>
                <div style="font-size: 40px; color: #e74c3c; opacity: 0.8;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm border-0" style="border-radius: 12px; background: linear-gradient(145deg, #ffffff, #f8f9fa);">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-secondary"><i class=" text-warning me-2"></i>Movimientos Rápidos</h5>
        <div class="row align-items-end">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="form-label text-muted fw-bold">Buscar Producto</label>
                <select id="quickSearchProduct" class="form-select" style="width: 100%;">
                    <option value="">Seleccione un producto...</option>
                    <?php foreach($allProducts as $p): ?>
                        <option value="<?php echo $p->id; ?>" 
                                data-nombre="<?php echo htmlspecialchars($p->nombre); ?>" 
                                data-stock="<?php echo $p->stock; ?>">
                            [<?php echo htmlspecialchars($p->codigo); ?>] <?php echo htmlspecialchars($p->nombre); ?> (Stock: <?php echo $p->stock; ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 d-flex gap-2">
                <button type="button" id="btnQuickEntrada" class="btn btn-success flex-grow-1 fw-bold shadow-sm" disabled>
                    <i class="bi bi-box-arrow-in-down me-2"></i>Entrada
                </button>
                <button type="button" id="btnQuickSalida" class="btn btn-warning text-dark flex-grow-1 fw-bold shadow-sm" disabled>
                    <i class="bi bi-box-arrow-up me-2"></i>Salida
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm border-0" style="border-radius: 12px;">
    <div class="card-body p-4">
        <h5 class="fw-bold mb-4 text-secondary"><i class="bi bi-exclamation-triangle text-danger me-2"></i>Productos con Stock Bajo</h5>
        <div class="table-responsive">
            <table id="tablaDashboardStock" class="table table-hover align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th>Código</th>
                        <th>Nombre</th>
                        <th>Stock Actual</th>
                        <th>Mínimo</th>
                        <th>Acción Rápida</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($lowStockProducts as $p): ?>
                    <tr>
                        <td class="fw-bold text-muted"><?php echo htmlspecialchars($p->codigo); ?></td>
                        <td>
                            <div class="fw-bold"><?php echo htmlspecialchars($p->nombre); ?></div>
                        </td>
                        <td>
                            <span class="badge bg-danger"><i class="bi bi-arrow-down-circle"></i> <?php echo $p->stock; ?></span>
                        </td>
                        <td><?php echo $p->stock_minimo; ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-success" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modal_add_stock"
                                        data-id="<?php echo $p->id; ?>"
                                        data-nombre="<?php echo htmlspecialchars($p->nombre); ?>"
                                        data-stock="<?php echo $p->stock; ?>"
                                        title="Añadir Entrada">
                                    <i class="bi bi-plus-circle"></i> Entrada
                                </button>
                                <button class="btn btn-sm btn-warning text-dark" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modal_remove_stock"
                                        data-id="<?php echo $p->id; ?>"
                                        data-nombre="<?php echo htmlspecialchars($p->nombre); ?>"
                                        data-stock="<?php echo $p->stock; ?>"
                                        title="Registrar Salida">
                                    <i class="bi bi-dash-circle"></i> Salida
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/Productos/modal_stock.php'; ?>
<?php require_once __DIR__ . '/Productos/modal_remove_stock.php'; ?>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Initialize Select2
        $('#quickSearchProduct').select2({
            theme: 'bootstrap-5',
            placeholder: "Seleccione un producto...",
            allowClear: true
        });

        $('#quickSearchProduct').on('change', function() {
            if ($(this).val()) {
                $('#btnQuickEntrada, #btnQuickSalida').prop('disabled', false);
            } else {
                $('#btnQuickEntrada, #btnQuickSalida').prop('disabled', true);
            }
        });

        // Initialize DataTable
        $('#tablaDashboardStock').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
            },
            responsive: true,
            pageLength: 5,
            lengthMenu: [[5, 10, 25], [5, 10, 25]]
        });

        // Setup Redirects for forms
        const setupModalRedirect = (modalId) => {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.addEventListener('show.bs.modal', function (event) {
                    let form = modal.querySelector('form');
                    let redirectInput = form.querySelector('input[name="redirect"]');
                    if(!redirectInput) {
                        redirectInput = document.createElement('input');
                        redirectInput.type = 'hidden';
                        redirectInput.name = 'redirect';
                        form.appendChild(redirectInput);
                    }
                    redirectInput.value = '../index.php?view=dashboard';
                });
            }
        };

        setupModalRedirect('modal_add_stock');
        setupModalRedirect('modal_remove_stock');

        // Modal population logic (Datatable triggers)
        const addStockModal = document.getElementById('modal_add_stock');
        if (addStockModal) {
            addStockModal.addEventListener('show.bs.modal', function (event) {
                if(!event.relatedTarget) return; // Skip if triggered by manual JS
                const button = event.relatedTarget;
                document.getElementById('stock_product_id').value = button.getAttribute('data-id');
                document.getElementById('stock_product_name').innerText = button.getAttribute('data-nombre');
                document.getElementById('stock_current').innerText = button.getAttribute('data-stock');
            });
        }

        const removeStockModal = document.getElementById('modal_remove_stock');
        if (removeStockModal) {
            removeStockModal.addEventListener('show.bs.modal', function (event) {
                if(!event.relatedTarget) return;
                const button = event.relatedTarget;
                document.getElementById('remove_stock_product_id').value = button.getAttribute('data-id');
                document.getElementById('remove_stock_product_name').innerText = button.getAttribute('data-nombre');
                document.getElementById('remove_stock_current').innerText = button.getAttribute('data-stock');
                
                const currentStock = parseInt(button.getAttribute('data-stock'));
                const inputCantidad = document.getElementById('remove_stock_cantidad');
                inputCantidad.max = currentStock;
                inputCantidad.value = 1;
                inputCantidad.disabled = currentStock <= 0;
                removeStockModal.querySelector('button[type="submit"]').disabled = currentStock <= 0;
            });
        }

        // Quick Search Button Triggers
        const triggerModalFromSearch = (modalId) => {
            const select = $('#quickSearchProduct');
            const option = select.find('option:selected');
            if(option.val()) {
                if(modalId === 'modal_add_stock') {
                    document.getElementById('stock_product_id').value = option.val();
                    document.getElementById('stock_product_name').innerText = option.data('nombre');
                    document.getElementById('stock_current').innerText = option.data('stock');
                } else {
                    document.getElementById('remove_stock_product_id').value = option.val();
                    document.getElementById('remove_stock_product_name').innerText = option.data('nombre');
                    document.getElementById('remove_stock_current').innerText = option.data('stock');
                    
                    const currentStock = parseInt(option.data('stock'));
                    const inputCantidad = document.getElementById('remove_stock_cantidad');
                    inputCantidad.max = currentStock;
                    inputCantidad.value = 1;
                    inputCantidad.disabled = currentStock <= 0;
                    document.getElementById(modalId).querySelector('button[type="submit"]').disabled = currentStock <= 0;
                }
                
                const modalInstance = new bootstrap.Modal(document.getElementById(modalId));
                modalInstance.show();
            }
        };

        $('#btnQuickEntrada').on('click', () => triggerModalFromSearch('modal_add_stock'));
        $('#btnQuickSalida').on('click', () => triggerModalFromSearch('modal_remove_stock'));

        // SweetAlert Notifications
        const urlParams = new URLSearchParams(window.location.search);
        const res = urlParams.get('res');
        if (res === 'stock_added') {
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
