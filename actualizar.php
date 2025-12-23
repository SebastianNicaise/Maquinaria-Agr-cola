<?php 
require_once("conexion.php");
    //datos enviados por ajax
    $id_reservacion = $_POST['id_reservacion']; 
    $cedula_us = $_POST['cedula_us'];
    $estadoMiniTractor = $_POST['estadoMiniTractor'];
    $estadoMonocultor = $_POST['estadoMonocultor'];
    $estadoMezcladora = $_POST['estadoMezcladora'];
    $estadoAtomizar = $_POST['estadoAtomizar'];
    $estadoMotosierra = $_POST['estadoMotosierra'];
    $estadoRotador = $_POST['estadoRotador'];
    $fecInicial= $_POST['fecInicial'];
    $fecFinal= $_POST['fecFinal'];
    $provincia= $_POST['provincia'];
    $precioTotal= $_POST['precioTotal'];

$pagoTotal=0;
$posicion=0;

$estados=array($estadoMiniTractor, $estadoMonocultor, $estadoMezcladora, 
$estadoAtomizar, $estadoMotosierra, $estadoRotador);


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



    //Actualización de los campos de la BD dependiendo del ID (llave primaria PK)
    $consulta = "UPDATE reservacion SET estadoMiniTractor = '$estadoMiniTractor', estadoMonocultor = '$estadoMonocultor', 
    estadoMezcladora='$estadoMezcladora', estadoAtomizar='$estadoAtomizar', estadoMotosierra= '$estadoMotosierra',
    estadoRotador= '$estadoRotador', fecInicial='$fecInicial', fecFinal='$fecFinal', provincia='$provincia', precioTotal='$pagoTotal' WHERE id_reservacion = '$id_reservacion'";
    $resultado = mysqli_query($conexion, $consulta);

    if (!$resultado) {
        die('Error de actualizacion'.mysqli_error($conexion));
            //puedes mostrar lo que gustes y como quieras
    }
    echo "actualizacion exitosa";
    //puedes mostrar lo que gustes y como quieras*/

?>