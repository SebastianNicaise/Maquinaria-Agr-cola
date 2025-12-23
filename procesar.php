<?php
require_once("conexion.php");

session_start();

$pagoTotal=0;
$posicion=0;
$_REQUEST["fecFinal"];
$_REQUEST["fecInicio"];
$_REQUEST["provincia"];
$estadoMiniTractor= $_REQUEST["estadoMiniTractor"];
$estadoMotocultor= $_REQUEST["estadoMotocultor"];
$estadoMezcladora= $_REQUEST["estadoMezcladora"];
$estadoMaquinaA= $_REQUEST["estadoMaquinaA"];
$estadoMotosierra= $_REQUEST["estadoMotosierra"];
$estadoRotador= $_REQUEST["estadoRotador"];



$estados=array($estadoMiniTractor, $estadoMotocultor, $estadoMezcladora, 
$estadoMaquinaA, $estadoMotosierra, $estadoRotador);


$sel= "SELECT precio FROM maquinaria";
$ejecutar = mysqli_query($conexion, $sel);
$datos=array();
if (mysqli_num_rows($ejecutar) > 0) {
    while($row=mysqli_fetch_assoc($ejecutar)){
        $datos[]=$row;
    }
}
while ($posicion<6){
foreach($datos[$posicion] as $dato){
    if($estados[$posicion]=="reservado"){
        $pagoTotal=$pagoTotal+$dato;
    }
    $posicion=$posicion+1;

    //falta buscar cómo obtener número de registros para condicionar donde está el 6
    //Recordar que hay que adaptarla para sacar los precios de la tabla maquinaria

}
}



$insertar= "INSERT INTO reservacion (cedula_us,estadoMiniTractor,estadoMonocultor,estadoMezcladora,estadoAtomizar,estadoMotosierra,estadoRotador,fecInicial, fecFinal, provincia, precioTotal) 
VALUES( 
    '".$_SESSION["cliente"]."',
    '".$estadoMiniTractor."', 
    '".$estadoMotocultor."', 
    '".$estadoMezcladora."', 
    '".$estadoMaquinaA."', 
    '".$estadoMotosierra."', 
    '".$estadoRotador."', 
    '".$_REQUEST["fecInicio"]."', 
    '".$_REQUEST["fecFinal"]."', 
    '".$_REQUEST["provincia"]."', 
    ".$pagoTotal."
    )";

    $ejecutar = mysqli_query($conexion, $insertar);

echo "Reserva Agendada con éxito, el saldo a pagar es de: ".$pagoTotal;


?>