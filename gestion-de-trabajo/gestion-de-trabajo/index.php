
<?php

require_once __DIR__ . "/includes/auth.php";
require_once __DIR__ . "/includes/header.php";

?>

<h1>
    Bienvenido, <?= htmlspecialchars($_SESSION["nombre"]) ?>
</h1>

<p>Este es tu espacio de trabajo.</p>

<?php if (esCoordinador()) { ?>

    <div class="tarjeta">

        <h2>Panel de coordinación</h2>

        <p>
            Gestiona tus proyectos, organiza el equipo
            y asigna tareas a los miembros.
        </p>

        <a class="boton"
           href="<?= BASE_URL ?>/proyectos/crear.php">
            Crear proyecto
        </a>

        <a class="boton"
           href="<?= BASE_URL ?>/proyectos/listar.php">
            Ver proyectos
        </a>

    </div>

<?php } else { ?>

    <div class="tarjeta">

        <h2>Mi espacio de trabajo</h2>

        <p>
            Consulta tus proyectos, organiza tus tareas
            y colabora con tus compañeros.
        </p>

        <a class="boton"
           href="<?= BASE_URL ?>/proyectos/listar.php">
            Mis proyectos
        </a>

    </div>

<?php } ?>

<?php

require_once __DIR__ . "/includes/footer.php";

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Trabajo</title>
</head>
<body>

    <h1>Gestión de Trabajo</h1>

    <p>Bienvenido <?= $_SESSION["nombre"] ?></p>

    <p>Rol: <?= $_SESSION["rol"] ?></p>

    <hr>

    <h3>Menú</h3>

    <ul>
        <li>
            <a href="proyectos/listar.php">
                Gestión de proyectos
            </a>
        </li>

        <li>
            <a href="tareas/listar.php">
                Gestión de tareas
            </a>
        </li>

        <li>
            <a href="usuarios/logout.php">
                Cerrar sesión
            </a>
        </li>
    </ul>

    

</body>
</html>