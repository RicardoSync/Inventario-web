<!-- Modal Añadir Stock -->
<div class="modal fade" id="modal_add_stock" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-success">Añadir Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="controllers/ProductoController.php?action=add_stock" method="POST">
                <input type="hidden" name="id" id="stock_product_id">
                <div class="modal-body p-4 text-center">
                    <div class="mb-3">
                        <h6 id="stock_product_name" class="fw-bold"></h6>
                        <small class="text-muted">Stock actual: <span id="stock_current" class="fw-bold text-dark"></span></small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Cantidad a añadir</label>
                        <input type="number" name="cantidad" class="form-control text-center fs-4" required min="1" value="1">
                    </div>
                </div>
                <div class="modal-footer justify-content-center bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success fw-bold px-4">Añadir</button>
                </div>
            </form>
        </div>
    </div>
</div>
