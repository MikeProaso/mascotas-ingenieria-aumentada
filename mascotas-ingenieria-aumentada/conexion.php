<?php

$conexion = new mysqli("localhost", "root", "", "mascotas");

if ($conexion->connect_error) {
    die("Error de conexión");
}

?>