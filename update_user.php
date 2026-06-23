<?php
include 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if(isset($_GET['id']) && $data){
    $id = $_GET['id'];
    $name = $data['name'];
    $status = $data['status'];

    $consulta = "UPDATE usuarios SET name = '$name', status = '$status' WHERE id = $id";

    if ($conexion->query($consulta) === TRUE) {
        echo json_encode(array("message" => "Usuario actualizado"));
    } else {
        echo json_encode(array("message" => "Error al actualizar"));
    }
}
$conexion->close();
?>