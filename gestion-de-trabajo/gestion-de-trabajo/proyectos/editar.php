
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

// Comprobar si existe
if (!$proyecto) {
    header("Location: ../error.php?tipo=no_encontrado");
    exit();
}

// Guardar modificaciones
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");

    if (empty($nombre) || strlen($nombre) > 100) {
        header("Location: ../error.php?tipo=campos");
        exit();
    }

    $sql = "UPDATE proyectos
            SET nombre = ?, descripcion = ?
            WHERE id_proyecto = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssi",
        $nombre, $descripcion, $id
    );

    mysqli_stmt_execute($stmt);

    header("Location: listar.php");
    exit();
}

require_once "../includes/header.php";

?>

<h1>Editar proyecto</h1>

<div class="tarjeta">

    <form method="POST">

        <label>Nombre del proyecto</label>

        <input type="text"
               name="nombre"
               maxlength="100"
               value="<?= htmlspecialchars($proyecto["nombre"]) ?>"
               required>

        <label>Descripción</label>

        <textarea name="descripcion"
                  rows="5"><?= htmlspecialchars($proyecto["descripcion"] ?? "") ?></textarea>

        <button class="boton" type="submit">
            Guardar cambios
        </button>

        <a class="boton secundario" href="listar.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once "../includes/footer.php"; ?>
