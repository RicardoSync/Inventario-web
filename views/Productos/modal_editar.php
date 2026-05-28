<!-- Modal Editar Producto -->
<div class="modal fade" id="modal_editar_producto" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold text-primary">Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="controllers/ProductoController.php?action=update" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" id="edit_id">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label text-muted">Código</label>
                        <input type="text" name="codigo" id="edit_codigo" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Nombre</label>
                        <input type="text" name="nombre" id="edit_nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted">Descripción</label>
                        <textarea name="descripcion" id="edit_descripcion" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Precio</label>
                            <input type="number" step="0.01" name="precio" id="edit_precio" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Stock</label>
                            <input type="number" name="stock" id="edit_stock" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-muted">Stock Mínimo</label>
                            <input type="number" name="stock_minimo" id="edit_stock_minimo" class="form-control" required>
                        </div>
                    </div>
                    <hr>
                    <h6 class="text-muted">Imágenes del Producto</h6>
                    <div class="row">
                        <div class="col-md-4 mb-3 text-center">
                            <label class="form-label text-muted">Imagen 1</label>
                            <div class="mb-2">
                                <img id="edit_img1_preview" src="" class="img-thumbnail d-none" style="max-height: 80px;">
                            </div>
                            <div class="form-check text-start mb-1 d-none" id="edit_img1_remove_wrapper">
                                <input class="form-check-input" type="checkbox" name="remove_img1" value="1" id="remove_img1">
                                <label class="form-check-label text-danger small" for="remove_img1">Eliminar imagen</label>
                            </div>
                            <input type="file" name="imagen1" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <div class="col-md-4 mb-3 text-center">
                            <label class="form-label text-muted">Imagen 2</label>
                            <div class="mb-2">
                                <img id="edit_img2_preview" src="" class="img-thumbnail d-none" style="max-height: 80px;">
                            </div>
                            <div class="form-check text-start mb-1 d-none" id="edit_img2_remove_wrapper">
                                <input class="form-check-input" type="checkbox" name="remove_img2" value="1" id="remove_img2">
                                <label class="form-check-label text-danger small" for="remove_img2">Eliminar imagen</label>
                            </div>
                            <input type="file" name="imagen2" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp">
                        </div>
                        <div class="col-md-4 mb-3 text-center">
                            <label class="form-label text-muted">Imagen 3</label>
                            <div class="mb-2">
                                <img id="edit_img3_preview" src="" class="img-thumbnail d-none" style="max-height: 80px;">
                            </div>
                            <div class="form-check text-start mb-1 d-none" id="edit_img3_remove_wrapper">
                                <input class="form-check-input" type="checkbox" name="remove_img3" value="1" id="remove_img3">
                                <label class="form-check-label text-danger small" for="remove_img3">Eliminar imagen</label>
                            </div>
                            <input type="file" name="imagen3" class="form-control form-control-sm" accept="image/png, image/jpeg, image/webp">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary fw-bold px-4">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
