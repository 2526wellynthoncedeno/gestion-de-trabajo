
<?php

require_once "../includes/auth.php";
require_once "../config/conexion.php";

soloCoordinador();

$id_proyecto = (int) ($_GET["id"] ?? 0);

// Buscar el proyecto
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

// Crear token de seguridad para el formulario
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Procesar formularios
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Comprobar token de seguridad
    if (!hash_equals(
        $_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? ""
    )) {
        header("Location: ../error.php?tipo=permisos");
        exit();
    }

    $id_usuario = (int) ($_POST["id_usuario"] ?? 0);
    $accion = $_POST["accion"] ?? "";

    if ($id_usuario <= 0) {
        header("Location: ../error.php?tipo=campos");
        exit();
    }

    // Añadir participante
    if ($accion == "agregar") {

        // Comprobar que el usuario existe
        $sql = "SELECT id_usuario FROM usuarios
                WHERE id_usuario = ?
                AND rol != 'coordinador'";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param($stmt, "i", $id_usuario);
        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) == 0) {
            header("Location: ../error.php?tipo=no_encontrado");
            exit();
        }

        // Comprobar si ya pertenece al proyecto
        $sql = "SELECT * FROM proyecto_usuarios
                WHERE id_proyecto = ?
                AND id_usuario = ?";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ii",
            $id_proyecto, $id_usuario
        );

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) > 0) {
            header("Location: ../error.php?tipo=duplicado");
            exit();
        }

        // Añadir usuario al proyecto
        $sql = "INSERT INTO proyecto_usuarios
                (id_proyecto, id_usuario)
                VALUES (?, ?)";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ii",
            $id_proyecto, $id_usuario
        );

        mysqli_stmt_execute($stmt);

    // Retirar participante
    } elseif ($accion == "eliminar") {

        // Comprobar si tiene tareas asignadas
        $sql = "SELECT COUNT(*) AS total
                FROM tareas
                WHERE id_proyecto = ?
                AND id_usuario = ?";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ii",
            $id_proyecto, $id_usuario
        );

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);
        $tareas = mysqli_fetch_assoc($resultado);

        if ($tareas["total"] > 0) {
            header("Location: ../error.php?tipo=relaciones");
            exit();
        }

        // Eliminar la asociación, no la cuenta
        $sql = "DELETE FROM proyecto_usuarios
                WHERE id_proyecto = ?
                AND id_usuario = ?";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt, "ii",
            $id_proyecto, $id_usuario
        );

        mysqli_stmt_execute($stmt);

    } else {

        header("Location: ../error.php?tipo=inesperado");
        exit();
    }

    header("Location: participantes.php?id=" . $id_proyecto);
    exit();
}

// Obtener usuarios disponibles
$sql = "SELECT id_usuario, nombre, email
        FROM usuarios
        WHERE rol != 'coordinador'
        AND id_usuario NOT IN (
            SELECT id_usuario
            FROM proyecto_usuarios
            WHERE id_proyecto = ?
        )
        ORDER BY nombre ASC";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
mysqli_stmt_execute($stmt);

$disponibles = mysqli_stmt_get_result($stmt);

// Obtener participantes actuales
$sql = "SELECT usuarios.id_usuario,
               usuarios.nombre,
               usuarios.email,
               proyecto_usuarios.fecha_union
        FROM proyecto_usuarios
        INNER JOIN usuarios
        ON proyecto_usuarios.id_usuario = usuarios.id_usuario
        WHERE proyecto_usuarios.id_proyecto = ?
        ORDER BY usuarios.nombre ASC";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "i", $id_proyecto);
mysqli_stmt_execute($stmt);

$participantes = mysqli_stmt_get_result($stmt);

require_once "../includes/header.php";

?>

<div class="titulo-pagina">

    <h1>Gestionar participantes</h1>

    <a class="boton secundario" href="listar.php">
        Volver a proyectos
    </a>

</div>

<p>
    Proyecto:
    <strong>
        <?= htmlspecialchars($proyecto["nombre"]) ?>
    </strong>
</p>

<div class="tarjeta">

    <h2>Añadir participante</h2>

    <?php if (mysqli_num_rows($disponibles) > 0) { ?>

        <form method="POST">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= $_SESSION["csrf_token"] ?>">

            <input type="hidden"
                   name="accion"
                   value="agregar">

            <label>Seleccionar usuario</label>

            <select name="id_usuario" required>

                <option value="">
                    Selecciona un usuario
                </option>

                <?php while ($usuario = mysqli_fetch_assoc($disponibles)) { ?>

                    <option value="<?= $usuario["id_usuario"] ?>">

                        <?= htmlspecialchars($usuario["nombre"]) ?>

                        (<?= htmlspecialchars($usuario["email"]) ?>)

                    </option>

                <?php } ?>

            </select>

            <button class="boton" type="submit">
                Añadir participante
            </button>

        </form>

    <?php } else { ?>

        <p>No hay más usuarios disponibles.</p>

    <?php } ?>

</div>

<div class="tarjeta">

    <h2>
        Participantes actuales
        (<?= mysqli_num_rows($participantes) ?>)
    </h2>

    <?php if (mysqli_num_rows($participantes) == 0) { ?>

        <p>Este proyecto todavía no tiene participantes.</p>

    <?php } else { ?>

        <div class="tabla-contenedor">

            <table class="tabla">

                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Fecha de incorporación</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($usuario = mysqli_fetch_assoc($participantes)) { ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($usuario["nombre"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($usuario["email"]) ?>
                            </td>

                            <td>
                                <?= date("d/m/Y", strtotime($usuario["fecha_union"])) ?>
                            </td>

                            <td>

                                <form method="POST"
                                      onsubmit="return confirm('¿Retirar este participante?');">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= $_SESSION["csrf_token"] ?>">

                                    <input type="hidden"
                                           name="accion"
                                           value="eliminar">

                                    <input type="hidden"
                                           name="id_usuario"
                                           value="<?= $usuario["id_usuario"] ?>">

                                    <button class="boton peligro"
                                            type="submit">
                                        Retirar
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</div>

<?php require_once "../includes/footer.php"; ?>
