<?php
include 'conexion.php';
header('Content-Type: application/json');

if(isset($_GET['id'])){
    $id = $_GET['id'];
    $consulta = "DELETE FROM usuarios WHERE id = $id";

    if ($conexion->query($consulta) === TRUE) {
        echo json_encode(array("message" => "Usuario eliminado"));
    } else {
        echo json_encode(array("message" => "Error al eliminar"));
    }
}
$conexion->close();
?>