<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
require_once __DIR__ . '/../../models/StudentModel.php';

$model = new StudentModel();
$tiposContacto = $model->obtenerTiposContacto(); 

$id_person = $_GET['id'] ?? null;
$student = null;

if ($id_person) {
    $student = $model->getStudentById($id_person);
    if (!$student) {
        echo "<div class='alert alert-danger'>Estudiante no encontrado</div>";
        exit;
    }
}
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Editar Estudiante</h1>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header">Modificar los datos</div>
                    <div class="card-body">
                        <form id="editStudentForm">
                            <input type="hidden" name="id_person" value="<?= $student['id_person'] ?? '' ?>">

                            <!-- DNI -->
                            <div class="form-group">
                                <label for="dni">DNI *</label>
                                <input type="text" name="dni" id="dni" class="form-control" inputmode="numeric" required value="<?= $student['dni'] ?? '' ?>">
                                <div id="dni-error" class="text-danger small mt-1"></div>
                            </div>

                            <!-- Nombre -->
                            <div class="form-group">
                                <label for="first_name">Nombre *</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" required value="<?= $student['first_name'] ?? '' ?>">
                            </div>

                            <!-- Apellido -->
                            <div class="form-group">
                                <label for="last_name">Apellido *</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" required value="<?= $student['last_name'] ?? '' ?>">
                            </div>

                            <!-- Calle -->
                            <div class="form-group">
                                <label for="street">Calle</label>
                                <input type="text" name="street" id="street" class="form-control" value="<?= $student['street'] ?? '' ?>">
                            </div>

                            <!-- Número de calle -->
                            <div class="form-group">
                                <label for="number">Número</label>
                                <input type="text" name="number" id="number" class="form-control" inputmode="numeric" value="<?= $student['number'] ?? '' ?>">
                                <div id="number-error" class="text-danger small mt-1"></div>
                            </div>

                            <!-- Código postal -->
                            <div class="form-group">
                                <label for="postal_code">Código Postal</label>
                                <input type="text" name="postal_code" id="postal_code" class="form-control" value="<?= $student['postal_code'] ?? '' ?>">
                            </div>

                            <!-- Tipo de contacto -->
                            <div class="form-group">
                                <label for="id_contact_type">Tipo de Contacto *</label>
                                <select name="id_contact_type" id="id_contact_type" class="form-control" required>
                                    <option value="" disabled>Seleccione un tipo de contacto</option>
                                    <?php foreach ($tiposContacto as $tipo): ?>
                                        <option value="<?= $tipo['id'] ?>" <?= ($student['id_contact_type'] ?? '') == $tipo['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($tipo['type']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Valor de contacto -->
                            <div class="form-group" id="contacto_input" style="display: none;">
                                <label for="contact_value">Contacto</label>
                                <input type="text" name="contact_value" id="contact_value" class="form-control" value="<?= $student['contact_value'] ?? '' ?>">
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Guardar cambios</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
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
document.addEventListener("DOMContentLoaded", function () {
    const tipoContacto = document.getElementById("id_contact_type");
    const inputContacto = document.getElementById("contacto_input");
    const inputField = document.getElementById("contact_value");
    const formEditar = document.getElementById("editStudentForm");

    // Inputs y sus divs de error
    const dniInput = document.getElementById("dni");
    const numberInput = document.getElementById("number");
    const dniError = document.getElementById("dni-error");
    const numberError = document.getElementById("number-error");

    if (tipoContacto.value !== "") inputContacto.style.display = "block";

    // ------------------ Validaciones DNI ------------------
    dniInput.addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, "");
        if (this.value.length > 8) this.value = this.value.slice(0, 8);
        dniError.textContent = "";
        this.setCustomValidity("");
    });

    dniInput.addEventListener("blur", function () {
        if (this.value.length < 6) {
            this.setCustomValidity("El DNI debe tener entre 6 y 8 dígitos y no comenzar con 0");
            dniError.textContent = "El DNI debe tener entre 6 y 8 dígitos y no comenzar con 0";
        } else if (this.value[0] === "0") {
            this.setCustomValidity("El DNI no puede comenzar con 0");
            dniError.textContent = "El DNI no puede comenzar con 0";
        } else {
            this.setCustomValidity("");
            dniError.textContent = "";
        }
    });

    // ------------------ Validaciones Número de calle ------------------
    numberInput.addEventListener("input", function () {
        this.value = this.value.replace(/\D/g, "");
        if (this.value.length > 5) this.value = this.value.slice(0, 5);
        numberError.textContent = "";
        this.setCustomValidity("");
    });

    numberInput.addEventListener("blur", function () {
        if (this.value.length > 5) {
            this.setCustomValidity("El número de calle debe tener hasta 5 dígitos");
            numberError.textContent = "El número de calle debe tener hasta 5 dígitos";
        } else {
            this.setCustomValidity("");
            numberError.textContent = "";
        }
    });

    // ------------------ Campo de contacto ------------------
    tipoContacto.addEventListener("change", function () {
        if (this.value !== "") {
            inputContacto.style.display = "block";
            const selectedText = this.options[this.selectedIndex].text.toLowerCase();

            switch (selectedText) {
                case "email":
                    inputField.placeholder = "ejemplo@correo.com";
                    inputField.type = "email";
                    break;
                case "celular":
                    inputField.placeholder = "11-1234-5678";
                    inputField.type = "tel";
                    break;
                case "teléfono fijo":
                    inputField.placeholder = "0341-123456";
                    inputField.type = "tel";
                    break;
                default:
                    inputField.placeholder = "";
                    inputField.type = "text";
            }
        } else {
            inputContacto.style.display = "none";
            inputField.value = "";
        }
    });

    // ------------------ Submit con fetch ------------------
    formEditar.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(formEditar);
        const url = '../../controllers/studentActions.php?action=update';

        fetch(url, {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = data.redirect;
            } else {
                const toastEl = document.getElementById("toastMessage");
                const toast = new bootstrap.Toast(toastEl);
                toastEl.classList.remove("bg-success");
                toastEl.classList.add("bg-danger");
                toastEl.querySelector(".toast-body").textContent = data.message || 'Error al actualizar el estudiante';
                toast.show();
            }
        })
        .catch(err => {
            console.error(err);
            const toastEl = document.getElementById("toastMessage");
            const toast = new bootstrap.Toast(toastEl);
            toastEl.classList.remove("bg-success");
            toastEl.classList.add("bg-danger");
            toastEl.querySelector(".toast-body").textContent = "Ocurrió un error en la solicitud";
            toast.show();
        });
    });
});
</script>

<?php require_once '../include/footer.php'; ?>
