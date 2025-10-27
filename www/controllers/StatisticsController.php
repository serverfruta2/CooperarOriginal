<?php
require_once __DIR__ . '/../models/StatisticsModel.php';
require_once __DIR__ . '/../views/include/session_check.php';

// Verificar que el usuario tenga rol 2 o 3
verificarAcceso([2, 3]);

// Obtener la institución desde la sesión
$id_institution = $_SESSION['id_institution'] ?? null;

if (!$id_institution) {
    die("Error: No se encontró institución asociada al usuario.");
}

// Obtener datos estadísticos
$pagosPorCurso = getCursosConPagosByInstitution($id_institution);
$porcentajeInstitucion = getPorcentajeTotalPagadoInstitucion($id_institution);
$institucion = getInstitutionById($id_institution);

/**
 * Nueva función para obtener el detalle de un curso específico.
 * Se usa desde detalle_curso.php
 */
function getDetalleCursoController($id_scheduled_activity)
{
    return getDetalleCurso($id_scheduled_activity);
}
