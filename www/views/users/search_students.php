<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once __DIR__ . '/../include/header.php';
require_once __DIR__ . '/../include/sidebar_admin.php';
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">

<div class="container-fluid px-4">
    <h1 class="mt-4 text-center">Buscar Estudiantes</h1>

    <!-- Formulario de búsqueda centrado -->
    <div class="card mb-4" style="width: 500px; margin: 0 auto;">
        <div class="card-body">
            <form id="searchForm">
                <div class="input-group">
                    <input type="text" id="searchQuery" class="form-control" 
                           placeholder="Ingrese DNI o nombre del estudiante">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Resultados -->
    <div id="resultsSection" class="card mb-4 d-none">
        <div class="card-body">
            <table id="studentsTable" class="table table-bordered">
                <thead>
                    <tr>
                        <th>DNI</th>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Resultados dinámicos -->
                </tbody>
            </table>
            <div id="noResults" class="text-center d-none">
                <p class="text-danger fw-bold">No se encuentra registrado</p>
                <a href="../institutions/form_inscripcion.php" class="btn btn-success">
                    <i class="fas fa-user-plus"></i> Inscribir
                </a>
            </div>
        </div>
    </div>

    <div class="mb-3">
        <a href="/views/institutions/dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver al inicio
        </a>
    </div>
</div>

<!-- Toast -->
<div class="position-fixed top-0 end-0 p-3" style="z-index: 1055">
    <div id="toastMessage" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<script>
// Función de búsqueda
function searchStudents(query) {
    fetch(`../../controllers/studentActions.php?action=search&query=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(data => {
            const section = document.getElementById('resultsSection');
            const tbody = document.querySelector('#studentsTable tbody');
            const noResults = document.getElementById('noResults');

            section.classList.remove('d-none');
            tbody.innerHTML = '';
            noResults.classList.add('d-none');

            if (data.length > 0) {
                data.forEach(student => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${student.dni}</td>
                        <td>${student.first_name}</td>
                        <td>${student.last_name}</td>
                        <td>
                            ${parseInt(student.status) === 1 
                                ? '<span class="badge bg-success">Activo</span>' 
                                : '<span class="badge bg-danger">Suspendido</span>'}
                        </td>
                        <td>
                            <button class="btn btn-primary btn-sm btn-view" data-id="${student.id_person}">
                                <i class="fas fa-eye"></i> Ver Datos
                            </button>
                            <button class="btn btn-primary btn-sm btn-view-debts" data-id="${student.id_person}">
                                <i class="fas fa-eye"></i> Ver Deudas
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            } else {
                noResults.classList.remove('d-none');
            }
        })
        .catch(err => console.error("Error en la búsqueda:", err));
}

// Submit del formulario
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const query = document.getElementById('searchQuery').value.trim();
    if (!query) return;

    // Guardar en sessionStorage
    sessionStorage.setItem('lastStudentQuery', query);

    searchStudents(query);
});

// Botón Ver Datos
document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-view')) {
        const id = e.target.closest('.btn-view').dataset.id;
        window.location.href = `student_card.php?id=${id}`;
    }
});

// Botón Ver Deudas
document.addEventListener('click', function(e) {
    if (e.target.closest('.btn-view-debts')) {
        const id = e.target.closest('.btn-view-debts').dataset.id;
        window.location.href = `student_debts.php?id=${id}`;
    }
});

// Restaurar búsqueda al cargar la página
document.addEventListener('DOMContentLoaded', function() {
    const lastQuery = sessionStorage.getItem('lastStudentQuery');
    if (lastQuery) {
        document.getElementById('searchQuery').value = lastQuery;
        searchStudents(lastQuery);
    }

    // Toast si venimos de edición
    if (window.sessionStorage.getItem('reloadAfterEdit') === '1') {
        const toastEl = document.getElementById("toastMessage");
        if (toastEl) {
            const toast = new bootstrap.Toast(toastEl);
            toastEl.classList.remove("bg-danger");
            toastEl.classList.add("bg-success");
            toastEl.querySelector(".toast-body").textContent = 'Estudiante editado exitosamente';
            toast.show();
        }
        window.sessionStorage.removeItem('reloadAfterEdit');
    }
});
</script>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
