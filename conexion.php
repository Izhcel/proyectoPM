<?php
$hostname = "localhost";
$database = "app_android";
$username = "root";
$password = "";

$conexion = new mysqli($hostname, $username, $password, $database);
if ($conexion->connect_errno) {
    echo "Error de conexion: " . $conexion->connect_error;
}
?>


""