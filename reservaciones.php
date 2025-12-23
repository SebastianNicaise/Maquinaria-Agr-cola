<?php
    //conexión a BD
    require_once("conexion.php");
    //Consulta a BD
    $consulta = "SELECT * FROM reservacion";
    $resultado = mysqli_query($conexion, $consulta);
    if (!$resultado) {
        die('error de consulta'.mysqli_error($conexion));
    }
    //Var tipo array para tranformar en arreglo
    $json = array();
    while ($filas = mysqli_fetch_array($resultado)) {
        //Se itera sobre toda la tabla, asignando una propidad y el valor es cada campo de la base de datos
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