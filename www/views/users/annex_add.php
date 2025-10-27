<?php
session_start();
require_once '../include/session_check.php';
verificarAcceso([1, 2]);

require_once __DIR__ . '/../include/header.php';
require_once __DIR__ . '/../include/sidebar_admin.php';
?>


<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="h3 mb-4 text-center text-gray-800">Registrar nueva sede</h1>

            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="../../controllers/annexActions.php" method="POST">
                        <div class="form-group mb-3">
                            <label for="name">Nombre de la sede</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Ej: Sede San Cayetano" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="street">Calle</label>
                            <input type="text" class="form-control" id="street" name="street" placeholder="Ej: San Martín" required>
                        </div>

                        <div class="form-group mb-3">
                            <label for="number">Número</label>
                            <input type="text" class="form-control" id="number" name="number" placeholder="Ej: 123" required>
                        </div>

                        <div class="text-center">
                            <button type="submit" name="add_annex" class="btn btn-success">Guardar</button>
                            <a href="annex_list.php" class="btn btn-secondary">Cancelar</a>
                        </div>
                        
                        <div class="form-group mb-3">
                            <label>
                                <input type="checkbox" name="is_main" value="1"> Sede principal
                            </label>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../include/footer.php'; ?>
