$(document).ready(function() {
    $('#tablaUsuarios').DataTable({
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/es-ES.json',
        },
        responsive: true,
        pageLength: 10
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const editUserModal = document.getElementById('modal_editar_usuario');
    if (editUserModal) {
        editUserModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            document.getElementById('edit_user_id').value = button.getAttribute('data-id');
            document.getElementById('edit_username').value = button.getAttribute('data-username');
            document.getElementById('edit_rol').value = button.getAttribute('data-rol');
        });
    }
});
