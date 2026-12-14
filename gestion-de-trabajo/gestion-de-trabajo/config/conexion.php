<?php

$conexion = mysqli_connect(
    "localhost",
    "root",
    "",
    "gestor_tareas"
);

if(!$conexion){
    die("Error al conectar con MySQL");
}