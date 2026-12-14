
<?php

$tipo = $_GET["tipo"] ?? "";

switch ($tipo) {

    case "permisos":
        http_response_code(403);
        $mensaje = "No tienes permisos para realizar esta acción.";
        break;

    case "campos":
        $mensaje = "Debes completar todos los campos obligatorios.";
        break;

    case "email":
        $mensaje = "El correo electrónico no es válido.";
        break;

    case "duplicado":
        $mensaje = "El registro ya existe.";
        break;

    case "no_encontrado":
        http_response_code(404);
        $mensaje = "El elemento solicitado no existe.";
        break;

    case "relaciones":
        $mensaje = "No se puede eliminar porque tiene elementos relacionados.";
        break;

    case "password":
        $mensaje = "Las contraseñas no coinciden.";
        break;

    case "fecha":
        $mensaje = "La fecha introducida no es válida.";
        break;

    default:
        $mensaje = "Ha ocurrido un error inesperado.";
        break;
}

require_once __DIR__ . "/includes/header.php";

?>

<div class="tarjeta">

    <h1>Error</h1>

    <p class="error">
        <?= htmlspecialchars($mensaje) ?>
    </p>

    <a class="boton" href="<?= BASE_URL ?>/index.php">
        Volver al inicio
    </a>

</div>

<?php

require_once __DIR__ . "/includes/footer.php";

?>
