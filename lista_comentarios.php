<?php
require_once("conexion.php"); 
session_start();
$cedula_us=$_SESSION['cliente'];
$columns=['cedula_us, comentario, calificacion'];
$table = "comentarios";

$sql =("SELECT  ". implode(",", $columns) . " FROM $table");
$resultado = mysqli_query($conexion, $sql);
$num_rows = $resultado->num_rows;

$html='';

if($num_rows > 0){
while($row = $resultado->fetch_assoc()){
    $html.='<tr>';
    $html.='<th>'.$row['cedula_us'].'</th>';
    $html.='<th>'.$row['comentario'].'</th>';
    $html.='<th>'.$row['calificacion'].'</th>';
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