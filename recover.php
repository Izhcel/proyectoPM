<?php
include 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if($data){
    $phone = $data['phone_numer'];

    $consulta = "SELECT password FROM usuarios WHERE phone_numer = '$phone'";
    $resultado = $conexion->query($consulta);

    if ($resultado->num_rows > 0) {
        $fila = $resultado->fetch_assoc();
        $password = $fila['password'];
        // Ahora devolvemos la contraseña real encontrada en la base de datos
        echo json_encode(array("success" => true, "message" => "Usuario encontrado. Tu contraseña es: " . $password));
    } else {
        echo json_encode(array("success" => false, "message" => "El número de teléfono no está registrado."));
    }
}
$conexion->close();
?>