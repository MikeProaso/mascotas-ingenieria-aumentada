<?php

include("conexion.php");

$sql = "SELECT * FROM registro_mascotas";
$resultado = $conexion->query($sql);

while($fila = $resultado->fetch_assoc()){
    echo "
    <tr>
        <td>".$fila['id']."</td>
        <td>".$fila['nombre']."</td>
        <td>".$fila['tipo']."</td>
        <td>".$fila['edad']."</td>
    </tr>
    ";
}

?>