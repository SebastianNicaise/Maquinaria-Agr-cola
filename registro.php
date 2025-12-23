
<?php 
session_start();

require_once("conexion.php");
$ideN= $_REQUEST["ideN"];
$nombreN= $_REQUEST["nombreN"];
$apellidosN= $_REQUEST["apellidosN"];
$contrasenaN= $_REQUEST["contrasenaN"];
$rolUs="cliente";


$sel= "SELECT * FROM usuarios WHERE cedula_us='$ideN'";

$ejecutar = mysqli_query($conexion, $sel);

$existencia= mysqli_num_rows($ejecutar);

if($existencia ==1){
    echo "La identificación ya se encuentra registrada, por favor ingrese otra";
    exit();
}else{
    $insertar= "INSERT INTO usuarios (cedula_us, nombre, apellidos, contrasena, roles) 
    VALUES( 
        '".$_REQUEST["ideN"]."',
        '".$_REQUEST["nombreN"]."',
        '".$_REQUEST["apellidosN"]."', 
        '".$_REQUEST["contrasenaN"]."', 
        '".$rolUs."'
    )";

    $ejecutar = mysqli_query($conexion, $insertar);
    if ($ejecutar){
        echo "Registro satisfactorio";
    }

    }
?>
