<?php
include('conexion.php');

session_start();

$sesion = $_SESSION['cliente'];

$datos = mysqli_query($conexion, "SELECT * FROM usuarios WHERE cedula_us= '$sesion'");

    while ($consulta = mysqli_fetch_array($datos)) {
        $rol = $consulta['roles'];
    }

    if ($rol == "admin") {
        include('admin.php');

    }else if ($rol == "cliente"){
        include('cliente.php');
    }
?>
<script src="usuario.js"></script>