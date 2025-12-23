<?php
require_once("conexion.php"); 
session_start();
$cedula_us=$_SESSION['cliente'];
$columns=['id_reservacion ,cedula_us','estadoMiniTractor','estadoMonocultor','estadoMezcladora','estadoAtomizar','estadoMotosierra','estadoRotador','fecInicial', 'fecFinal', 'provincia', 'precioTotal'];
$table = "reservacion";

$sql =("SELECT  ". implode(",", $columns) . " FROM $table");
$resultado = mysqli_query($conexion, $sql);
$num_rows = $resultado->num_rows;

$html='';

if($num_rows > 0){
while($row = $resultado->fetch_assoc()){
    $html.='<tr>';
    $html.='<th>'.$row['id_reservacion'].'</th>';
    $html.='<th>'.$row['cedula_us'].'</th>';
    $html.='<th>'.$row['estadoMiniTractor'].'</th>';
    $html.='<th>'.$row['estadoMonocultor'].'</th>';
    $html.='<th>'.$row['estadoMezcladora'].'</th>';
    $html.='<th>'.$row['estadoAtomizar'].'</th>';
    $html.='<th>'.$row['estadoMotosierra'].'</th>';
    $html.='<th>'.$row['estadoRotador'].'</th>';
    $html.='<th>'.$row['fecInicial'].'</th>';
    $html.='<th>'.$row['fecFinal'].'</th>';
    $html.='<th>'.$row['provincia'].'</th>';
    $html.='<th>'.$row['precioTotal'].'</th>';
    $html.='<th><button class="btn btn-danger"  type="button" onClick="eliminardos('.$row['id_reservacion'].');"> Cancelar </th>';
    $html.='<tr>';
}
}else{
    $html.='<tr>';
    $html.='<th colspan="7">Sin resultados</th>';
    $html.='</tr>';
}

echo $html;

?>
<script src="mostrar.js"></script>