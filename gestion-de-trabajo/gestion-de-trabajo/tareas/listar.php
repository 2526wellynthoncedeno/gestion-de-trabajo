
<?php

require_once "../includes/permisos.php";

$id_proyecto = (int) ($_GET["id_proyecto"] ?? 0);

// Obtener proyecto
$sql = "SELECT * FROM proyectos
        WHERE id_proyecto = ?";

$stmt = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$proyecto = mysqli_fetch_assoc($resultado);

if (!$proyecto) {
    header("Location: ../error.php?tipo=no_encontrado");
    exit();
}

// Comprobar permisos
protegerProyecto($conexion, $id_proyecto);

// Obtener filtros
$buscar = trim($_GET["buscar"] ?? "");
$estado = $_GET["estado"] ?? "";

$estados = ["pendiente", "en_progreso", "completada"];

if (!in_array($estado, $estados, true)) {
    $estado = "";
}

$busqueda = "%" . $buscar . "%";

// Buscar y ordenar tareas
$sql = "SELECT tareas.*,
               usuarios.nombre AS responsable,
               padre.titulo AS titulo_padre

        FROM tareas

        LEFT JOIN usuarios
        ON tareas.id_usuario = usuarios.id_usuario

        LEFT JOIN tareas AS padre
        ON tareas.id_tarea_padre = padre.id_tarea

        WHERE tareas.id_proyecto = ?

        AND tareas.titulo LIKE ?

        AND (? = '' OR tareas.estado = ?)

        ORDER BY

        CASE tareas.prioridad
            WHEN 'urgente' THEN 1
            WHEN 'alta' THEN 2
            WHEN 'media' THEN 3
            WHEN 'baja' THEN 4
            ELSE 5
        END,

        tareas.fecha_limite IS NULL,
        tareas.fecha_limite ASC,
        tareas.id_tarea DESC";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param(
    $stmt, "isss",
    $id_proyecto,
    $busqueda,
    $estado,
    $estado
);

mysqli_stmt_execute($stmt);

$tareas = mysqli_stmt_get_result($stmt);

require_once "../includes/header.php";

?>

<div class="titulo-pagina">

    <h1>
        <?= htmlspecialchars($proyecto["nombre"]) ?>
    </h1>

    <a class="boton secundario"
       href="../proyectos/listar.php">
        Volver a proyectos
    </a>

</div>

<p>
    <?= htmlspecialchars($proyecto["descripcion"] ?? "") ?>
</p>

<?php if (esCoordinador()) { ?>

    <a class="boton"
       href="crear.php?id_proyecto=<?= $id_proyecto ?>">
        + Nueva tarea
    </a>

<?php } ?>

<div class="tarjeta filtros">

    <form method="GET" class="form-filtros">

        <input type="hidden"
               name="id_proyecto"
               value="<?= $id_proyecto ?>">

        <div>

            <label>Buscar tarea</label>

            <input type="text"
                   name="buscar"
                   placeholder="Título de la tarea"
                   value="<?= htmlspecialchars($buscar) ?>">

        </div>

        <div>

            <label>Estado</label>

            <select name="estado">

                <option value="">Todos</option>

                <option value="pendiente"
                    <?= $estado == "pendiente" ? "selected" : "" ?>>
                    Pendiente
                </option>

                <option value="en_progreso"
                    <?= $estado == "en_progreso" ? "selected" : "" ?>>
                    En progreso
                </option>

                <option value="completada"
                    <?= $estado == "completada" ? "selected" : "" ?>>
                    Completada
                </option>

            </select>

        </div>

        <button class="boton" type="submit">
            Filtrar
        </button>

        <a class="boton secundario"
           href="listar.php?id_proyecto=<?= $id_proyecto ?>">
            Limpiar
        </a>

    </form>

</div>

<div class="tarjeta">

    <h2>Tareas (<?= mysqli_num_rows($tareas) ?>)</h2>

    <?php if (mysqli_num_rows($tareas) == 0) { ?>

        <p>No se han encontrado tareas.</p>

    <?php } else { ?>

        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>

                    <tr>
                        <th>Tarea</th>
                        <th>Responsable</th>
                        <th>Prioridad</th>
                        <th>Estado</th>
                        <th>Fecha límite</th>

                        <?php if (esCoordinador()) { ?>
                            <th>Acciones</th>
                        <?php } ?>

                    </tr>

                </thead>

                <tbody>

                    <?php while ($tarea = mysqli_fetch_assoc($tareas)) { ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= htmlspecialchars($tarea["titulo"]) ?>
                                </strong>

                                <?php if ($tarea["id_tarea_padre"]) { ?>

                                    <p class="texto-secundario">

                                        Subtarea de:
                                        <?= htmlspecialchars($tarea["titulo_padre"] ?? "") ?>

                                    </p>

                                <?php } ?>

                            </td>

                            <td>
                                <?= htmlspecialchars($tarea["responsable"] ?? "Sin asignar") ?>
                            </td>

                            <td>

                                <span class="etiqueta prioridad-<?= htmlspecialchars($tarea["prioridad"]) ?>">

                                    <?= htmlspecialchars(ucfirst($tarea["prioridad"])) ?>

                                </span>

                            </td>

                            <td>

                                <span class="etiqueta estado-<?= htmlspecialchars($tarea["estado"]) ?>">

                                    <?= htmlspecialchars(ucfirst(str_replace("_", " ", $tarea["estado"]))) ?>

                                </span>

                            </td>

                            <td>

                                <?= $tarea["fecha_limite"]
                                    ? date("d/m/Y", strtotime($tarea["fecha_limite"]))
                                    : "Sin fecha" ?>

                            </td>

                            <?php if (esCoordinador()) { ?>

                                <td>

                                    <?php if (!$tarea["id_tarea_padre"]) { ?>

                                        <a class="boton secundario"
                                           href="crear.php?id_proyecto=<?= $id_proyecto ?>&padre=<?= $tarea["id_tarea"] ?>">
                                            + Subtarea
                                        </a>

                                    <?php } ?>

                                </td>

                            <?php } ?>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</div>

<?php require_once "../includes/footer.php"; ?>
