<?php
include 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if($data){
    $email = $data['email'];
    $password = $data['password'];

    $consulta = "SELECT * FROM usuarios WHERE email = '$email' AND password = '$password'";
    $resultado = $conexion->query($consulta);

    if ($resultado->num_rows > 0) {
        echo json_encode(array("token" => "token_valido_local_123"));
    } else {
        echo json_encode(array("message" => "Correo o contraseña incorrectos"));
    }
}
$conexion->close();
?>