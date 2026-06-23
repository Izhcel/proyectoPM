<?php
include 'conexion.php';
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if($data){
    $email = $data['email'];
    $name = $data['name'];
    $first_name = $data['first_name'];
    $last_name = $data['last_name'];
    $password = $data['password'];
    $phone = $data['phone_numer'];
    $lat = $data['latitude'];
    $lng = $data['longitude'];
    $status = "Invitado";

    $consulta = "INSERT INTO usuarios (email, name, first_name, last_name, password, phone_numer, latitude, longitude, status)
                 VALUES ('$email', '$name', '$first_name', '$last_name', '$password', '$phone', '$lat', '$lng', '$status')";

    if ($conexion->query($consulta) === TRUE) {
        echo json_encode(array("message" => "Usuario registrado como Invitado"));
    } else {
        echo json_encode(array("message" => "Error SQL: " . $conexion->error));
    }
}
$conexion->close();
?>