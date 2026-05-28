$(document).ready(function() {
    $('#tablaProductos').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
        },
        responsive: true,
        pageLength: 10
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const editProductModal = document.getElementById('modal_editar_producto');
    if (editProductModal) {
        editProductModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('edit_id').value = button.getAttribute('data-id');
            document.getElementById('edit_codigo').value = button.getAttribute('data-codigo');
            document.getElementById('edit_nombre').value = button.getAttribute('data-nombre');
            document.getElementById('edit_descripcion').value = button.getAttribute('data-descripcion');
            document.getElementById('edit_precio').value = button.getAttribute('data-precio');
            document.getElementById('edit_stock').value = button.getAttribute('data-stock');
            document.getElementById('edit_stock_minimo').value = button.getAttribute('data-stock_minimo');

            // Handle images in edit modal
            const img1 = button.getAttribute('data-img1');
            const img2 = button.getAttribute('data-img2');
            const img3 = button.getAttribute('data-img3');

            const setupImgPreview = (imgUrl, previewId, wrapperId, checkboxId) => {
                const preview = document.getElementById(previewId);
                const wrapper = document.getElementById(wrapperId);
                const checkbox = document.getElementById(checkboxId);
                checkbox.checked = false;
                if (imgUrl) {
                    preview.src = imgUrl;
                    preview.classList.remove('d-none');
                    wrapper.classList.remove('d-none');
                } else {
                    preview.classList.add('d-none');
                    wrapper.classList.add('d-none');
                }
            };

            setupImgPreview(img1, 'edit_img1_preview', 'edit_img1_remove_wrapper', 'remove_img1');
            setupImgPreview(img2, 'edit_img2_preview', 'edit_img2_remove_wrapper', 'remove_img2');
            setupImgPreview(img3, 'edit_img3_preview', 'edit_img3_remove_wrapper', 'remove_img3');
        });
    }

    const addStockModal = document.getElementById('modal_add_stock');
    if (addStockModal) {
        addStockModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('stock_product_id').value = button.getAttribute('data-id');
            document.getElementById('stock_product_name').innerText = button.getAttribute('data-nombre');
            document.getElementById('stock_current').innerText = button.getAttribute('data-stock');
        });
    }

    const removeStockModal = document.getElementById('modal_remove_stock');
    if (removeStockModal) {
        removeStockModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('remove_stock_product_id').value = button.getAttribute('data-id');
            document.getElementById('remove_stock_product_name').innerText = button.getAttribute('data-nombre');
            document.getElementById('remove_stock_current').innerText = button.getAttribute('data-stock');
            // Ensure input max is not more than current stock, and handle 0 stock
            const currentStock = parseInt(button.getAttribute('data-stock'));
            const inputCantidad = document.getElementById('remove_stock_cantidad');
            inputCantidad.max = currentStock;
            inputCantidad.value = 1;
            if (currentStock <= 0) {
                inputCantidad.disabled = true;
                removeStockModal.querySelector('button[type="submit"]').disabled = true;
            } else {
                inputCantidad.disabled = false;
                removeStockModal.querySelector('button[type="submit"]').disabled = false;
            }
        });
    }

    const modalImagenes = document.getElementById('modal_imagenes');
    if (modalImagenes) {
        modalImagenes.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const images = [
                button.getAttribute('data-img1'),
                button.getAttribute('data-img2'),
                button.getAttribute('data-img3')
            ].filter(img => img); // Keep only valid URLs

            const gridInner = document.getElementById('grid_inner_images');
            gridInner.innerHTML = '';

            let colClass = 'col-12';
            if (images.length === 2) colClass = 'col-6';
            if (images.length === 3) colClass = 'col-4';

            images.forEach((img) => {
                gridInner.innerHTML += `
                    <div class="${colClass} p-2 text-center">
                        <img src="${img}" class="img-fluid rounded shadow-sm" style="max-height: 70vh; object-fit: contain; background: rgba(0,0,0,0.5);" alt="Imagen Producto">
                    </div>
                `;
            });
        });
    }
});
