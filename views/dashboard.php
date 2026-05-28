<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../DAO/ProductoDAO.php';

$dao = new ProductoDAO($conexion);
$totalProductos = $dao->countTotal();
$stockBajo = $dao->countLowStock();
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
