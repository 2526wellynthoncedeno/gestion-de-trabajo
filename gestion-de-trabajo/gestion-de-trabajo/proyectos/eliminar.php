
<?php

require_once "../includes/auth.php";
require_once "../config/conexion.php";

soloCoordinador();

$id = (int) ($_GET["id"] ?? 0);

// Buscar el proyecto
$sql = "SELECT * FROM proyectos
        WHERE id_proyecto = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$proyecto = mysqli_fetch_assoc($resultado);

if (!$proyecto) {
    header("Location: ../error.php?tipo=no_encontrado");
    exit();
}

// Eliminar únicamente al confirmar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $sql = "SELECT
            (SELECT COUNT(*) FROM tareas
             WHERE id_proyecto = ?) +
            (SELECT COUNT(*) FROM proyecto_usuarios
             WHERE id_proyecto = ?) +
            (SELECT COUNT(*) FROM solicitudes
             WHERE id_proyecto = ?) AS total";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "iii", $id, $id, $id);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $relaciones = mysqli_fetch_assoc($resultado);

    if ($relaciones["total"] > 0) {
        header("Location: ../error.php?tipo=relaciones");
        exit();
    }

    $sql = "DELETE FROM proyectos
            WHERE id_proyecto = ?";

    $stmt = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);

    try {

        if (!mysqli_stmt_execute($stmt)) {

            $tipo = mysqli_stmt_errno($stmt) == 1451
                ? "relaciones" : "inesperado";

            header("Location: ../error.php?tipo=" . $tipo);
            exit();
        }

    } catch (mysqli_sql_exception $e) {

        $tipo = $e->getCode() == 1451
            ? "relaciones" : "inesperado";

        header("Location: ../error.php?tipo=" . $tipo);
        exit();
    }

    header("Location: listar.php");
    exit();
}

require_once "../includes/header.php";

?>

<h1>Eliminar proyecto</h1>

<div class="tarjeta">

    <p>
        ¿Estás seguro de que quieres eliminar el proyecto
        <strong>
            <?= htmlspecialchars($proyecto["nombre"]) ?>
        </strong>?
    </p>

    <p class="error">
        Esta acción no se puede deshacer.
    </p>

    <form method="POST">

        <button class="boton peligro" type="submit">
            Confirmar eliminación
        </button>

        <a class="boton secundario" href="listar.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once "../includes/footer.php"; ?>
