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
});
