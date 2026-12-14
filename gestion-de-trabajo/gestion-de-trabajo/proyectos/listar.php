
<?php

require_once "../includes/auth.php";
require_once "../config/conexion.php";

$id_usuario = $_SESSION["id_usuario"];

if (esCoordinador()) {

    $sql = "SELECT proyectos.*, usuarios.nombre AS creador
            FROM proyectos
            LEFT JOIN usuarios
            ON proyectos.id_usuario = usuarios.id_usuario
            ORDER BY proyectos.nombre ASC";

    $stmt = mysqli_prepare($conexion, $sql);

} else {

    $sql = "SELECT proyectos.*, usuarios.nombre AS creador
            FROM proyectos
            INNER JOIN proyecto_usuarios
            ON proyectos.id_proyecto = proyecto_usuarios.id_proyecto
            LEFT JOIN usuarios
            ON proyectos.id_usuario = usuarios.id_usuario
            WHERE proyecto_usuarios.id_usuario = ?
            ORDER BY proyectos.nombre ASC";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
}

mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);

require_once "../includes/header.php";

?>

<div class="titulo-pagina">

    <h1>Mis proyectos</h1>

    <?php if (esCoordinador()) { ?>
        <a class="boton"
            href="../tareas/listar.php?id_proyecto=<?= $proyecto["id_proyecto"] ?>">
            Abrir proyecto
        </a>

        <a class="boton" href="crear.php">
            + Nuevo proyecto
        </a>

    <?php } ?>

</div>

<?php if (mysqli_num_rows($resultado) == 0) { ?>

    <div class="tarjeta">
        <p>No tienes proyectos disponibles.</p>
    </div>

<?php } ?>

<div class="grid-proyectos">

    <?php while ($proyecto = mysqli_fetch_assoc($resultado)) { ?>

        <div class="tarjeta proyecto">

            <h2>
                <?= htmlspecialchars($proyecto["nombre"]) ?>
            </h2>

            <p>
                <?= htmlspecialchars($proyecto["descripcion"] ?? "") ?>
            </p>

            <p class="texto-secundario">
                Creado por:
                <?= htmlspecialchars($proyecto["creador"] ?? "Sin asignar") ?>
            </p>

            <?php if (esCoordinador()) { ?>

                <div class="acciones">

                    <a class="boton"
                       href="participantes.php?id=<?= $proyecto["id_proyecto"] ?>">
                        Participantes
                    </a>

                    <a class="boton secundario"
                       href="editar.php?id=<?= $proyecto["id_proyecto"] ?>">
                        Editar
                    </a>

                    <a class="boton peligro"
                       href="eliminar.php?id=<?= $proyecto["id_proyecto"] ?>">
                        Eliminar
                    </a>

                </div>

            <?php } ?>

        </div>

    <?php } ?>

</div>

<?php require_once "../includes/footer.php"; ?>
