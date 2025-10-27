<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once __DIR__ . '/../include/header.php';
require_once __DIR__ . '/../include/sidebar_admin.php';
?>
<link href="../assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
<div id="content-wrapper" class="d-flex flex-column min-vh-100">

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Listado de Sedes</h1>
    <div class="d-flex justify-content-end mb-3">
        <?php if ($_SESSION['id_rol'] == 2): ?>
        <a href="annex_add.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Agregar sede
        </a>
        <?php endif; ?>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="anexosTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nombre de la sede</th>
                            <th>Dirección</th>
                            <th>Estado</th>
                            <?php if ($_SESSION['id_rol'] == 2): ?>
                                <th>Acciones</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Aquí irá la lista dinámica de anexos desde PHP -->
                    </tbody>
                </table>
        </div>
    </div>
    <div class="mb-3">
    <a href="/views/institutions/dashboard.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Volver al inicio
    </a>
</div>

</div>

<script>
const userRol = <?= $_SESSION['id_rol'] ?>;

document.addEventListener('DOMContentLoaded', function () {
    fetch('/controllers/annexActions.php?action=listar')
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector('#anexosTable tbody');
            tbody.innerHTML = '';

            data.forEach(anexo => {
                const fila = document.createElement('tr');

                let acciones = '';
                if (userRol === 2) {
                    acciones = `
                        <form method="POST" action="edit_anexo.php" style="display:inline;">
                            <input type="hidden" name="id" value="${anexo.id_annex}">
                            <button type="submit" class="btn btn-primary btn-sm" title="Modificar">
                                <i class="fas fa-pencil-alt"></i>
                            </button>
                        </form>
                        <button type="button" class="btn btn-success btn-sm btn-activar" title="Activar" data-id="${anexo.id_annex}">
                            <i class="fas fa-check-circle"></i>
                        </button>
                        <button type="button" class="btn btn-warning btn-sm btn-desactivar" title="Desactivar" data-id="${anexo.id_annex}">
                            <i class="fas fa-ban"></i>
                        </button>
                    `;
                }

                fila.innerHTML = `
                    <td>${anexo.name}</td>
                    <td>${anexo.street} ${anexo.number}</td>
                    <td>${anexo.status == 1 ? 'Activo' : 'Inactivo'}</td>
                    ${userRol === 2 ? `<td>${acciones}</td>` : ''}
                `;
                tbody.appendChild(fila);
            });

            // ✅ Inicializar DataTables después de cargar los datos
            $('#anexosTable').DataTable({
                language: {
                    search: "Buscar:",
                    lengthMenu: "Mostrar _MENU_ registros por página",
                    zeroRecords: "No se encontraron resultados",
                    info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
                    infoEmpty: "No hay registros disponibles",
                    paginate: {
                        first: "Primero",
                        last: "Último",
                        next: "Siguiente",
                        previous: "Anterior"
                    }
                }
            });

        })
        .catch(error => {
            console.error('Error al obtener anexos:', error);
        });
});



document.addEventListener('click', function (e) {
    if (e.target.closest('.btn-activar')) {
        const id = e.target.closest('.btn-activar').dataset.id;
        location.href = `/controllers/annexActions.php?action=activar&id=${id}`;
    }
    if (e.target.closest('.btn-desactivar')) {
        const id = e.target.closest('.btn-desactivar').dataset.id;
        const confirmar = confirm("Se perderán datos. ¿Deseás continuar?");
        if (confirmar) {
            location.href = `/controllers/annexActions.php?action=desactivar&id=${id}`;
        }
    }
});
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
