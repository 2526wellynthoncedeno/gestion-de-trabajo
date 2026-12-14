
<?php

require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/../config/conexion.php";

// Comprobar si el usuario tiene acceso al proyecto
function tieneAccesoProyecto($conexion, $id_proyecto) {

    if (esCoordinador()) {
        return true;
    }

    $id_usuario = $_SESSION["id_usuario"];

    $sql = "SELECT id_proyecto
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

    return mysqli_num_rows($resultado) > 0;
}

// Impedir el acceso a proyectos ajenos
function protegerProyecto($conexion, $id_proyecto) {

    if (!tieneAccesoProyecto($conexion, $id_proyecto)) {

        header("Location: " . BASE_URL . "/error.php?tipo=permisos");
        exit();
    }
}

// Generar token de seguridad
function generarToken() {

    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

// Validar token de seguridad
function validarToken() {

    $token = $_POST["csrf_token"] ?? "";

    if (
        empty($_SESSION["csrf_token"]) ||
        !is_string($token) ||
        !hash_equals($_SESSION["csrf_token"], $token)
    ) {
        header("Location: " . BASE_URL . "/error.php?tipo=permisos");
        exit();
    }
}
