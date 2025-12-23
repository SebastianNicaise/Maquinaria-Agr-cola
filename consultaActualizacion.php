<?php
require_once("conexion.php");

$id_reservacion = $_POST['id_reservacion']; //variable que envia la petición ajax
$consulta = "SELECT * FROM reservacion WHERE id_reservacion = '$id_reservacion'";
$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
        die('error de consulta'.mysqli_error($conexion));
}

//Var tipo array para tranformar en arreglo
    $json = array();
while ($filas = mysqli_fetch_array($resultado)) {
    //Se itera sobre todos, asignando una propidad y el valor son los campos de la BD
    $json[] = array(

        'id_reservacion' => $filas['id_reservacion'],
        'cedula_us' => $filas['cedula_us'],
        'estadoMiniTractor' => $filas['estadoMiniTractor'],
        'estadoMonocultor' => $filas['estadoMonocultor'],
        'estadoMezcladora' => $filas['estadoMezcladora'],
        'estadoAtomizar' => $filas['estadoAtomizar'],
        'estadoMotosierra' => $filas['estadoMotosierra'],
        'estadoRotador' => $filas['estadoRotador'],
        'fecInicial'=> $filas['fecInicial'],
        'fecFinal'=> $filas['fecFinal'],
        'provincia'=> $filas['provincia'],
        'precioTotal'=> $filas['precioTotal']



    );
}
$texto = json_encode($json);//Tranforma a JSON la información
echo $texto;
?>