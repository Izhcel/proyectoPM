<?php
include 'conexion.php';
header('Content-Type: application/json');

$consulta = "SELECT * FROM usuarios";
$resultado = $conexion->query($consulta);

$usuarios = array();
while($fila = $resultado->fetch_assoc()){
    $usuarios[] = $fila;
}

echo json_encode($usuarios);
$conexion->close();
?>