<?php
require_once("conexion.php");

// Asignamos el request desde AJAX, a una variable en PHP
$idReg= $_REQUEST["idRegistro"];

//Consulta Eliminar

$sql="DELETE FROM reservacion WHERE id_reservacion=$idReg";

$result = mysqli_query($conexion, $sql);

//Al realizar la consulta, redirigimos a lista.php para refrescar la tabla
require_once ("listaReservas_usuario.php");

?>