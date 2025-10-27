<?php
require_once '../include/session_check.php';
verificarAcceso([2, 3]);

require_once '../include/header.php';
require_once '../include/sidebar_admin.php';
require_once __DIR__ . '/../../models/PeopleModel.php';

$model = new PeopleModel();
$tiposContacto = $model->obtenerTiposContacto();
?>

<div id="content-wrapper" class="d-flex flex-column min-vh-100">
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Formulario de Inscripción</h1>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Inscripción exitosa</div>
        <?php elseif (isset($_GET['existing'])): ?>
            <div class="alert alert-info">La persona ya existía, pero la inscripción en la institución se completó correctamente.</div>
        <?php elseif (isset($_GET['error'])): ?>
            <?php
                switch ($_GET['error']) {
                    case 'dni_invalid':
                        $msg = "El DNI debe tener 8 dígitos, sin letras ni simbolos.";
                        break;
                    case 'number_invalid':
                        $msg = "El numero de la calle debe ser un numero entero.";
                        break;
                    case '1':
                    default:
                        $msg = "Error al inscribir. Por favor verifica los datos.";
                }
            ?>
            <div class="alert alert-danger"><?= $msg ?></div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow mb-4">
                    <div class="card-header">Completa los datos</div>
                    <div class="card-body">
                        <form action="../../controllers/inscripcionController.php" method="POST">

                            <!-- DNI -->
                            <div class="form-group">
                                <label for="dni">DNI *</label>
                                <input type="text" 
                                       name="dni" 
                                       id="dni" 
                                       class="form-control" 
                                       inputmode="numeric" 
                                       title="Debe contener entre 6 y 8 dígitos, sin comenzar con 0." 
                                       required>
                                <div id="dni-error" class="text-danger small mt-1"></div>
                            </div>

                            <!-- Nombre -->
                            <div class="form-group">
                                <label for="first_name">Nombre *</label>
                                <input type="text" name="first_name" id="first_name" class="form-control" required>
                            </div>

                            <!-- Apellido -->
                            <div class="form-group">
                                <label for="last_name">Apellido *</label>
                                <input type="text" name="last_name" id="last_name" class="form-control" required>
                            </div>

                            <!-- Calle -->
                            <div class="form-group">
                                <label for="street">Calle</label>
                                <input type="text" name="street" id="street" class="form-control">
                            </div>

                            <!-- Número de calle -->
                            <div class="form-group">
                                <label for="number">Número</label>
                                <input type="text" 
                                       name="number" 
                                       id="number" 
                                       class="form-control" 
                                       inputmode="numeric"
                                       title="Debe contener hasta 5 dígitos.">
                                <div id="number-error" class="text-danger small mt-1"></div>
                            </div>

                            <!-- Código postal -->
                            <div class="form-group">
                                <label for="postal_code">Código Postal</label>
                                <input type="text" name="postal_code" id="postal_code" class="form-control" pattern="\d{4}" title="Debe ser un código postal de 4 dígitos">
                            </div>

                            <!-- Tipo de contacto -->
                            <div class="form-group">
                                <label for="id_contact_type">Tipo de Contacto *</label>
                                <select name="id_contact_type" id="id_contact_type" class="form-control" required>
                                    <option value="" disabled selected>Seleccione un tipo de contacto</option>
                                    <?php foreach ($tiposContacto as $tipo): ?>
                                        <option value="<?= $tipo['id'] ?>"><?= htmlspecialchars($tipo['type']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Valor de contacto -->
                            <div class="form-group" id="contacto_input" style="display: none;">
                                <label for="contact_value">Contacto</label>
                                <input type="text" name="contact_value" id="contact_value" class="form-control" placeholder="">
                            </div>

                            <button type="submit" class="btn btn-primary btn-block">Enviar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const tipoContacto = document.getElementById("id_contact_type");
    const inputContacto = document.getElementById("contacto_input");
    const inputField = document.getElementById("contact_value");

    // Inputs y sus divs de error
    const dniInput = document.getElementById("dni");
    const numberInput = document.getElementById("number");
    const dniError = document.getElementById("dni-error");
    const numberError = document.getElementById("number-error");

    // Función para permitir solo números
    function soloNumeros(input) {
        input.value = input.value.replace(/\D/g, "");
    }

    // ------------------ DNI ------------------
    dniInput.addEventListener("input", function () {
        soloNumeros(this);
        if (this.value.length > 8) {
            this.value = this.value.slice(0, 8);
        }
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

    // ------------------ Número de calle ------------------
    numberInput.addEventListener("input", function () {
        soloNumeros(this);
        if (this.value.length > 5) {
            this.value = this.value.slice(0, 5);
        }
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

    // ------------------ Validación del campo de contacto ------------------
    // función con nombre para permitir solo números (mismo reference para add/remove)
function enforceOnlyNumbers(e) {
    // e.target puede ser inputField o similar
    e.target.value = e.target.value.replace(/\D/g, "");
    // límite razonable
    if (e.target.value.length > 15) {
        e.target.value = e.target.value.slice(0, 15);
    }
}

tipoContacto.addEventListener("change", function () {
    if (this.value !== "") {
        inputContacto.style.display = "block";
        const selectedText = this.options[this.selectedIndex].text.toLowerCase();

        // Limpiar estado del input
        inputField.value = "";
        inputField.pattern = "";
        inputField.title = "";
        inputField.setCustomValidity("");

        // Antes de configurar, nos aseguramos de quitar el listener numérico,
        // por si estaba agregado de antes.
        inputField.removeEventListener("input", enforceOnlyNumbers);

        // Configuración según tipo
        if (selectedText.includes("mail") || selectedText.includes("e-mail") || selectedText.includes("correo")) {
            // EMAIL: permitimos letras, @, puntos, etc.
            inputField.type = "email";
            inputField.placeholder = "ejemplo@correo.com";
            inputField.inputMode = "email";
            inputField.pattern = ""; // dejamos que el type=email haga la validación
            inputField.title = "Ingrese un correo válido (ej: ejemplo@correo.com)";
        } else if (selectedText.includes("celular") || selectedText.includes("móvil") || selectedText.includes("movil")) {
            // CELULAR: solo números
            inputField.type = "text";
            inputField.placeholder = "Ej: 1123456789";
            inputField.inputMode = "numeric";
            inputField.addEventListener("input", enforceOnlyNumbers);
            inputField.pattern = "\\d{6,15}";
            inputField.title = "Solo números (entre 6 y 15 dígitos)";
        } else if (selectedText.includes("teléfono") || selectedText.includes("telefono") || selectedText.includes("fijo")) {
            // TELÉFONO FIJO: solo números
            inputField.type = "text";
            inputField.placeholder = "Ej: 0341123456";
            inputField.inputMode = "numeric";
            inputField.addEventListener("input", enforceOnlyNumbers);
            inputField.pattern = "\\d{6,15}";
            inputField.title = "Solo números (entre 6 y 15 dígitos)";
        } else {
            // Otros tipos: libre
            inputField.type = "text";
            inputField.placeholder = "";
            inputField.inputMode = "text";
        }
    } else {
        inputContacto.style.display = "none";
        inputField.value = "";
        inputField.removeEventListener("input", enforceOnlyNumbers);
    }
});

});
</script>

<?php require_once '../include/footer.php'; ?>