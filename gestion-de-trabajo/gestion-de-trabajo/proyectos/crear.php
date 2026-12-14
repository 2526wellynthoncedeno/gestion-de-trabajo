
<?php

require_once "../includes/auth.php";
require_once "../config/conexion.php";

soloCoordinador();

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $id_usuario = $_SESSION["id_usuario"];

    // Validar campos
    if (empty($nombre) || strlen($nombre) > 100) {
        header("Location: ../error.php?tipo=campos");
        exit();
    }

    // Insertar el proyecto
    $sql = "INSERT INTO proyectos
            (nombre, descripcion, id_usuario)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssi",
        $nombre, $descripcion, $id_usuario
    );

    mysqli_stmt_execute($stmt);

    header("Location: listar.php");
    exit();
}

require_once "../includes/header.php";

?>

<h1>Crear proyecto</h1>

<div class="tarjeta">

    <form method="POST">

        <label>Nombre del proyecto</label>

        <input type="text"
               name="nombre"
               maxlength="100"
               required>

        <label>Descripción</label>

        <textarea name="descripcion"
                  rows="5"></textarea>

        <button class="boton" type="submit">
            Crear proyecto
        </button>

        <a class="boton secundario" href="listar.php">
            Cancelar
        </a>

    </form>

</div>

<?php require_once "../includes/footer.php"; ?>
