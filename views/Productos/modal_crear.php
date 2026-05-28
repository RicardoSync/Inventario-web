<!-- Modal Crear Producto -->
<div class="modal fade" id="modal_crear_producto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-primary">Nuevo Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="controllers/ProductoController.php?action=create" method="POST" enctype="multipart/form-data">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Código</label>
                        <input type="text" name="codigo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Nombre</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Descripción</label>
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Precio</label>
                            <input type="number" step="0.01" name="precio" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Stock Inicial</label>
                            <input type="number" name="stock" class="form-control" value="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" class="form-control" value="5" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Imagen 1</label>
                            <input type="file" name="imagen1" class="form-control" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Imagen 2</label>
                            <input type="file" name="imagen2" class="form-control" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Imagen 3</label>
                            <input type="file" name="imagen3" class="form-control" accept="image/png, image/jpeg, image/webp">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
