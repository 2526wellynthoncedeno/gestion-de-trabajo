
<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define("BASE_URL", "/gestion-de-trabajo");

// Comprobar si el usuario ha iniciado sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: " . BASE_URL . "/usuarios/login.php");
    exit();
}

// Comprobar si el usuario es coordinador
function esCoordinador() {
    return $_SESSION["rol"] === "coordinador";
}

// Proteger las páginas exclusivas del coordinador
function soloCoordinador() {

    if (!esCoordinador()) {
        header("Location: " . BASE_URL . "/error.php?tipo=permisos");
        exit();
    }
}
