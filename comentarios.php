<?php 
session_start();
require_once("conexion.php");
$sesion = $_SESSION['cliente'];
$comentario= $_REQUEST["comentario"];
$valorRadio= $_REQUEST["valorRadio"];

$insertar= "INSERT INTO comentarios (cedula_us, comentario, calificacion) 
VALUES( 
".$sesion.",
'".$comentario."', 
'".$valorRadio."'
)";

$ejecutar = mysqli_query($conexion, $insertar);

echo "Comentario exitoso";