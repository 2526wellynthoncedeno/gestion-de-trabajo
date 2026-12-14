
<?php

require_once "../includes/permisos.php";

soloCoordinador();

$id_proyecto = (int) ($_GET["id_proyecto"] ?? 0);
$id_tarea_padre = (int) ($_GET["padre"] ?? 0);

// Buscar proyecto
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

// Comprobar si estamos creando una subtarea
$tarea_padre = null;

if ($id_tarea_padre > 0) {

    $sql = "SELECT * FROM tareas
            WHERE id_tarea = ?
            AND id_proyecto = ?
            AND id_tarea_padre IS NULL";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ii",
        $id_tarea_padre, $id_proyecto
    );

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);
    $tarea_padre = mysqli_fetch_assoc($resultado);

    if (!$tarea_padre) {
        header("Location: ../error.php?tipo=no_encontrado");
        exit();
    }

} else {
    $id_tarea_padre = null;
}

$token = generarToken();

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    validarToken();

    $titulo = trim($_POST["titulo"] ?? "");
    $descripcion = trim($_POST["descripcion"] ?? "");
    $prioridad = $_POST["prioridad"] ?? "";
    $fecha_limite = $_POST["fecha_limite"] ?? "";
    $id_usuario = (int) ($_POST["id_usuario"] ?? 0);

    $estado = "pendiente";

    // Validar campos
    if (
        $titulo === "" ||
        mb_strlen($titulo) > 100 ||
        $id_usuario <= 0
    ) {
        header("Location: ../error.php?tipo=campos");
        exit();
    }

    // Validar prioridad
    $prioridades = ["baja", "media", "alta", "urgente"];

    if (!in_array($prioridad, $prioridades, true)) {
        header("Location: ../error.php?tipo=campos");
        exit();
    }

    // Validar fecha límite
    if ($fecha_limite === "") {

        $fecha_limite = null;

    } else {

        $fecha = DateTime::createFromFormat(
            "Y-m-d", $fecha_limite
        );

        if (
            !$fecha ||
            $fecha->format("Y-m-d") !== $fecha_limite
        ) {
            header("Location: ../error.php?tipo=fecha");
            exit();
        }
    }

    // Comprobar que el responsable pertenece al proyecto
    $sql = "SELECT id_usuario
            FROM proyecto_usuarios
            WHERE id_proyecto = ?
            AND id_usuario = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ii",
        $id_proyecto, $id_usuario
    );

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) == 0) {
        header("Location: ../error.php?tipo=permisos");
        exit();
    }

    // Crear tarea
    $sql = "INSERT INTO tareas
            (
                titulo,
                descripcion,
                estado,
                prioridad,
                id_proyecto,
                id_usuario,
                fecha_limite,
                id_tarea_padre
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param(
        $stmt, "ssssiisi",
        $titulo,
        $descripcion,
        $estado,
        $prioridad,
        $id_proyecto,
        $id_usuario,
        $fecha_limite,
        $id_tarea_padre
    );

    mysqli_stmt_execute($stmt);

    header("Location: listar.php?id_proyecto=" . $id_proyecto);
    exit();
}

// Obtener participantes del proyecto
$sql = "SELECT usuarios.id_usuario, usuarios.nombre
        FROM usuarios
        INNER JOIN proyecto_usuarios
        ON usuarios.id_usuario = proyecto_usuarios.id_usuario
        WHERE proyecto_usuarios.id_proyecto = ?
        ORDER BY usuarios.nombre ASC";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
mysqli_stmt_execute($stmt);

$participantes = mysqli_stmt_get_result($stmt);

require_once "../includes/header.php";

?>

<div class="titulo-pagina">

    <h1>
        <?= $tarea_padre ? "Crear subtarea" : "Crear tarea" ?>
    </h1>

    <a class="boton secundario"
       href="listar.php?id_proyecto=<?= $id_proyecto ?>">
        Volver
    </a>

</div>

<p>
    Proyecto:
    <strong>
        <?= htmlspecialchars($proyecto["nombre"]) ?>
    </strong>
</p>

<?php if ($tarea_padre) { ?>

    <p>
        Tarea principal:
        <strong>
            <?= htmlspecialchars($tarea_padre["titulo"]) ?>
        </strong>
    </p>

<?php } ?>

<div class="tarjeta">

    <?php if (mysqli_num_rows($participantes) == 0) { ?>

        <p class="error">
            Debes añadir participantes al proyecto
            antes de crear tareas.
        </p>

        <a class="boton"
           href="../proyectos/participantes.php?id=<?= $id_proyecto ?>">
            Añadir participantes
        </a>

    <?php } else { ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $token ?>">

            <label>Título</label>

            <input type="text"
                   name="titulo"
                   maxlength="100"
                   required>

            <label>Descripción</label>

            <textarea name="descripcion"
                      rows="5"></textarea>

            <label>Responsable</label>

            <select name="id_usuario" required>

                <option value="">
                    Selecciona un participante
                </option>

                <?php while ($usuario = mysqli_fetch_assoc($participantes)) { ?>

                    <option value="<?= $usuario["id_usuario"] ?>">

                        <?= htmlspecialchars($usuario["nombre"]) ?>

                    </option>

                <?php } ?>

            </select>

            <label>Prioridad</label>

            <select name="prioridad" required>

                <option value="baja">Baja</option>
                <option value="media" selected>Media</option>
                <option value="alta">Alta</option>
                <option value="urgente">Urgente</option>

            </select>

            <label>Fecha límite</label>

            <input type="date" name="fecha_limite">

            <button class="boton" type="submit">
                Guardar tarea
            </button>

            <a class="boton secundario"
               href="listar.php?id_proyecto=<?= $id_proyecto ?>">
                Cancelar
            </a>

        </form>

    <?php } ?>

</div>

<?php require_once "../includes/footer.php"; ?>
