<?php

include("conexion.php");

$nombre = $_POST['nombre'];
$tipo = $_POST['tipo'];
$edad = $_POST['edad'];

$sql = "INSERT INTO registro_mascotas(nombre, tipo, edad)
VALUES('$nombre', '$tipo', '$edad')";

if($conexion->query($sql)){
    echo "ok";
}else{
    echo "error";
}

?>