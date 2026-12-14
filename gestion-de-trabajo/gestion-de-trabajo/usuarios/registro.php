<?php

require_once("../config/conexion.php");

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $rol = "miembro";

    $sql = "SELECT id_usuario FROM usuarios WHERE email = ?";

    $stmt = mysqli_prepare($conexion, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) > 0) {

        $mensaje = "Ese email ya existe";

    } else {

        $passwordHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO usuarios
                (nombre,email,password,rol)
                VALUES
                (?,?,?,?)";

        $stmt = mysqli_prepare($conexion, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $nombre,
            $email,
            $passwordHash,
            $rol
        );

        mysqli_stmt_execute($stmt);

        $mensaje = "Usuario registrado correctamente";
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Registro</title>
</head>
<body>

<h2>Registro</h2>

<form method="POST">

    <input
        type="text"
        name="nombre"
        placeholder="Nombre"
        required>

    <br><br>

    <input
        type="email"
        name="email"
        placeholder="Email"
        required>

    <br><br>

    <input
        type="password"
        name="password"
        placeholder="Contraseña"
        required>

    <br><br>

    <br><br>

    <button type="submit">
        Registrarse
    </button>

</form>

<p>
    <?= $mensaje ?>
</p>

</body>
</html>