<?php
include ('conexion.php');

$usuario = $_POST ['identificacion'];
$pass = $_POST ['pass'];
var_dump($usuario,$pass);

$verificacion = mysqli_query($conexion, "SELECT * FROM usuarios WHERE 
cedula_us = '$usuario' and 
contrasena = '$pass'");

$fila = mysqli_num_rows($verificacion);

if ($fila > 0 ) {
	session_start();
	$_SESSION['cliente']= $usuario;
	echo $_SESSION;

	header("location:usuario.php");
}else{
	echo '
	<script>
	alert("No fue posible encontrar su cuenta"); 
	location.href = "index.php"
	</script>
	' ; 
}
?>
