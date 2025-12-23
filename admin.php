<?
include('denegaciones.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador</title>
    <script src="jquery-3.6.4.min.js"></script>
    <script src="mostrar.js"></script>
	<link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
	<script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <!-- CDN Bootsrap y CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/admin.css">
</head>
<body>
	<div class="container">
		<div class="row">
			<div>
                <nav class="navbar navbar-expand-lg bg-body-tertiary">
                    <div class="container-fluid">  
                    <a class="navbar-brand" href="#" style="display: block;
                        text-align: center;
                        text-decoration: none;
                        color: #999;
                        font-size: 1rem;
                        transition: .3s;">Administrador: <?php echo $_SESSION['cliente']; ?> 
					</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                          <li class="nav-item">
                            <a class="nav-link" href="#"></a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="#"></a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" style="display: block;
                              text-align: center;
                              text-decoration: none;
                              color: #999;
                              font-size: 1rem;
                              transition: .3s;"  href="cerrar.php">Cerrar sesion
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </nav>
            </div>
		</div>
		<br>
		<div class="row">
			<h1>Bienvenido Admin</h1>
			<br>
			<div><h3>Mostrar las reservaciones de los usuarios</h3></div>
			<div>
				<br>
				<button type="button" class="btn btn-success" id="btn_usuariosad">Mostrar Reservaciones</button>
			</div>
			<div class="table-responsive">
			<br>
				<table class="table table-bordered mb-0" id="tab">
					<thead>
						<tbody>
							<tr>
								<th>Registro</th>
								<th>Identificaci&oacute;n</th>
								<th>Mini Tractor</th>
								<th>Monocultor</th>
								<th>Mezcladora</th>
								<th>Atomizador</th>
								<th>Moto Sierra</th>
								<th>Rotador</th>
								<th>Fecha Incial Reserva </th>
								<th>Fecha Final Reserva</th>
								<th>Provincia de Entrega</th>
								<th>Total a Pagar</th>
								<th>Cancelar Reserva</th>	
																																										
							</tr>
						<tbody>
					</thead>
					<tbody id="tabla"> </tbody>
				</table>
			</div>
			<div>
				<br>
				<a href="vistaeditar.html">
					<button class="btn btn-success" id="">Editar Reservaciones</button>
				</a>
			</div>
			<div>
				<br>
				<h3>Mostrar las reservaciones de los usuarios</h3>
			</div>
			<div>
				<br>
				<button type="button" class="btn btn-success" id="btn_comentariosad">Mostrar valoraciones de usuarios</button>
			</div>
			<div class="table-responsive">
				<br>
				<table class="table table-bordered mb-0" id="tab">
					<thead>
						<tbody>
							<tr>
								<th>Usuario</th>
								<th>Mensaje</th>
								<th>Valoracion</th>																																	
							</tr>
						<tbody>
					</thead>
			<tbody id="comentarios"> </tbody>
				</table>
			</div>
		</div>
	</div>
</body>
</html>