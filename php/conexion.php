<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$basedatos = "tiempo_de_cambio";

$conn = new mysqli($servidor, $usuario, $password, $basedatos);

if($conn->connect_error){
    die("Error de conexión: " . $conn->connect_error);
}


?>