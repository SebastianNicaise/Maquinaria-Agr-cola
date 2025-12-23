<?php
include ('conexion.php');

session_start();

$sesion = $_SESSION['cliente'];

$datos = mysqli_query($conexion, "SELECT * FROM usuarios WHERE usuario= '$sesion'");

    while ($consulta = mysqli_fetch_array($datos)) {
        $rol = $consulta['roles'];
    }

    if ($rol == "cliente") {
        echo '
	<script>
	alert("No tienes acceso"); 
	location.href = "usuario.php"
	</script>
	' ;
    die();
    }
?>