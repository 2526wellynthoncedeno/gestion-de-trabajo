
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!defined("BASE_URL")) {
    define("BASE_URL", "/gestion-de-trabajo");
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>WorkBoard</title>

    <link rel="stylesheet"
          href="<?= BASE_URL ?>/css/estilos.css">
</head>

<body>

<header class="header">

    <a class="logo" href="<?= BASE_URL ?>/index.php">
        WorkBoard
    </a>

    <?php if (isset($_SESSION["id_usuario"])) { ?>

        <div class="usuario">
            <span>
                <?= htmlspecialchars($_SESSION["nombre"]) ?>
            </span>

            <span class="rol">
                <?= htmlspecialchars($_SESSION["rol"]) ?>
            </span>
        </div>

    <?php } ?>

</header>

<div class="contenedor">

    <?php if (isset($_SESSION["id_usuario"])) { ?>

        <aside class="sidebar">

            <nav>

                <a href="<?= BASE_URL ?>/index.php">
                    Inicio
                </a>

                <a href="<?= BASE_URL ?>/proyectos/listar.php">
                    Mis proyectos
                </a>

                <?php if ($_SESSION["rol"] == "coordinador") { ?>

                    <a href="<?= BASE_URL ?>/proyectos/crear.php">
                        Crear proyecto
                    </a>

                <?php } ?>

                <a class="logout"
                   href="<?= BASE_URL ?>/usuarios/logout.php">
                    Cerrar sesión
                </a>

            </nav>

        </aside>

    <?php } ?>

    <main class="contenido">
