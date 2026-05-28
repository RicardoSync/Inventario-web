<!-- Modal Retirar Stock -->
<div class="modal fade" id="modal_remove_stock" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-danger">Retirar Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="controllers/ProductoController.php?action=remove_stock" method="POST">
                <input type="hidden" name="id" id="remove_stock_product_id">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <h6 id="remove_stock_product_name" class="fw-bold"></h6>
                        <small class="text-muted">Stock actual: <span id="remove_stock_current" class="fw-bold text-dark"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Cantidad a retirar</label>
                        <input type="number" name="cantidad" id="remove_stock_cantidad" class="form-control text-center fs-4" required min="1" value="1">
                    </div>
                </div>
                <div class="modal-footer justify-content-center bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-danger fw-bold px-4">Retirar</button>
                </div>
            </form>
        </div>
    </div>
</div>
