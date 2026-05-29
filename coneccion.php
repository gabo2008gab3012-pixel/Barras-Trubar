<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "trubar";

$conn = mysqli_connect($servidor, $usuario, $password, $baseDatos);

if(!$conn){
    die("Error de conexión: " . mysqli_connect_error());
}

?>