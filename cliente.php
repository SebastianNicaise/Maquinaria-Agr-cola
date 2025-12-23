<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="jquery-3.6.4.min.js"></script>
    <script src="metodoPago.js"></script>
    <script src="valorar.js"></script>
    <script src="usuario.js"></script>
    <script src="mostrar.js"></script>
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
	  <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <!-- CDN Bootsrap y CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <link rel="stylesheet" type="text/css" href="css/cliente.css">
    
</head>
<body>
    <!-- Container principal -->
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
                        transition: .3s;">Sesión Iniciada como: <?php echo $_SESSION['cliente']; ?> </a>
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
            <!-- Cuerpo -->
            <div class="row">
              <div class="col">
                <br>
                <h1>Maquinaria disponible</h1>
                <br>
                <div class="row">
                  <!-- Inicio Card -->
                  <div class="card" style="width: 18rem;">
                    <img src="img/tractor3.png" style="height:150px;" class="card-img-top" alt="..." >
                    <div class="card-body">
                      <h5 class="card-title">Mini Tractor</h5>
                      <p class="card-text">El tractor es un tipo de vehículo autopropulsado que se usa para arrastrar o empujar remolques u otra maquinaria o cargas pesadas. Este tipo de vehículo se usa en diferentes sectores como la agricultura.</p>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="miniTractor">
                        <label class="form-check-label" for="flexCheckDefault">
                          Reservar
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="card" style="width: 18rem;">
                    <img src="img/Motocultor.jpg" style="height:150px;" class="card-img-top" alt="..." >
                    <div class="card-body">
                      <h5 class="card-title">Motocultor</h5>
                      <p class="card-text">El motocultor se puede considerar como un tractor de un solo eje, que se conduce a pie mediante unos brazos. Se le pueden acoplar implementos agrícolas diferentes, al igual que se hace en los tractores.</p>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="motocultor">
                        <label class="form-check-label" for="flexCheckDefault">
                          Reservar
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="card" style="width: 18rem;">
                    <img src="img/mezcladora.png" style="height:150px;" class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">Mezcladora</h5>
                      <p class="card-text">Una mezcladora industrial de alimentos o mezcladora para alimentos realiza todo tipo de mezclas de ingredientes como puré, carne, grasas, nutrientes y aditivos alimentarios, frutas o verduras.</p>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="mezcladoraAlimento">
                        <label class="form-check-label" for="flexCheckDefault">
                          Reservar
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="row">
                  <div class="card" style="width: 18rem;">
                    <img src="img/OSAKA708.jpg" style="height:150px;" class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">M&aacute;quina de atomizar</h5>
                      <p class="card-text">El atomizador es una máquina que forma parte de las tareas de pre-cosecha y es utilizada para combatir y prevenir plagas y enfermedades en los cultivos </p>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="maquinaAtomizar">
                        <label class="form-check-label" for="flexCheckDefault">
                          Reservar
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="card" style="width: 18rem;">
                    <img src="img/motosierra.jpg" style="height:150px;" class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">Motosierra</h5>
                      <p class="card-text">Herramienta para cortar madera, u otros objetos, que generalmente consiste en una hoja de acero dentada sujeta a una empuñadura.</p>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="motosierra">
                        <label class="form-check-label" for="flexCheckDefault">
                          Reservar
                        </label>
                      </div>
                    </div>
                  </div>
                  <div class="card" style="width: 18rem;">
                    <img src="img/rotador.jpg" style="height:150px;" class="card-img-top" alt="...">
                    <div class="card-body">
                      <h5 class="card-title">Rotador de Tierra</h5>
                      <p class="card-text">Se aplica generalmente para la preparación rápida de suelos de huerta bien estructurados, evitando que se produzca un exceso de tierra fina.</p>
                      <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="rotadorTierra">
                        <label class="form-check-label" for="flexCheckDefault">
                          Reservar
                        </label>
                      </div>
                    </div>
                  </div>
                  <!-- Fin Card -->
                </div>
                <br>
                <div class="row">
                  <h1>Reservacion de Maquinaria</h1>
                  <!-- Inicio form -->
                  <div class="col">
                    <br>
                    <!-- Fecha Inicio -->
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">Fecha Inicio</label>
                      <input type="date" class="form-control" id="fecInicio" name="fecInicio" aria-describedby="emailHelp">
                      <div id="emailHelp" class="form-text">Digite la fecha de inicio de la reservacion.</div>
                    </div>
                    <!-- Fin Fecha Inicio -->
                    <br>
                    <select class="form-select" name="provincia" id="provincia">
                      <option value="0">Seleccione</option>
                      <option value="San Jose">San Jose</option>
                      <option value="Alajuela">Alajuela</option>
                      <option value="Cartago">Cartago</option>
                      <option value="Heredia">Heredia</option>	
                      <option value="Guanacaste">Guanacaste</option>
                      <option value="Puntarenas">Puntarenas</option>	
                      <option value="Limon">Lim&oacute;n</option>								
                  </select>
                  <div id="emailHelp" class="form-text">Seleccione la provincia de entrega.</div>
                  </div>
                  <div class="col">
                    <br>
                    <div class="mb-3">
                      <label for="exampleInputEmail1" class="form-label">Fecha Final</label>
                      <input type="date" class="form-control" id="fecFin" aria-describedby="emailHelp">
                      <div id="emailHelp" class="form-text">Digite la fecha final de la reservación.</div>
                    </div>
                    <br>
                  </div>
                </div>
                <br>
                <div class="row">
                  <button type="button" class="btn btn-success" id="btn_pagar">Mostrar Forma de pago</button>
                </div>
                <div class="row">
                  <div class="col">
                <!-- De aqui arriba -->
                <!-- Fin form -->
                  <div class="col">
                    <br>
                    <div id="pagar">
                      <h1>Método de pago</h1>
                      <div class="form-check">
                        <input class="form-check-input" name="rd_pago" type="radio" value="P" id="radioP">
                        <label class="form-check-label" for="flexRadioDefault1">
                          Presencial
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" name="rd_pago" type="radio" value="V" id="radioV">
                        <label class="form-check-label" for="flexRadioDefault1">
                          Virtual
                        </label>
                      </div>
                    <br>
                    <div class="row">
                    </div>
                    <!-- De aqui arriba -->
                    <div id="pago_tarjeta">
                      <div class="row">
                        <div class="col">
                          <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Numero de Tarjeta</label>
                            <input type="number" class="form-control" id="numT" aria-describedby="emailHelp">
                            <div id="emailHelp" class="form-text">Ingrese el número de tarjeta</div>
                          </div>
                          <div class="col">
                            <div class="mb-3">
                              <label for="exampleInputEmail1" class="form-label">Fecha de Vencimiento</label>
                              <input type="number" class="form-control" id="vto" aria-describedby="emailHelp">
                              <div id="emailHelp" class="form-text">Ingrese la fecha de vencimiento</div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col">
                          <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">CVV</label>
                            <input type="number" class="form-control" id="cvv" aria-describedby="emailHelp">
                            <div id="emailHelp" class="form-text">Digite el CVV</div>
                          </div>
                        </div>
                        <div class="col">
                          <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">Nombre del Remitente </label>
                            <input type="number" class="form-control" id="remitente" aria-describedby="emailHelp">
                            <div id="emailHelp" class="form-text">Ingrese el nombre del remitente</div>
                          </div>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col">
                        <div class="mb-3">
                            <label for="exampleInputEmail1" class="form-label">País </label>
                            <input type="number" class="form-control" id="remitente" aria-describedby="emailHelp">
                            <div id="emailHelp" class="form-text">Ingrese el país de recepci&oacute;n</div>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="row">
                        <button type="button" class="btn btn-success" id="btn_procesar">Realizar Reservación</button>
                    </div>
                    <br>
                    <div class="row" id="valorar">
                      <label for="exampleInputEmail1" class="form-label">Comentarios y sugerencias (no obligatorios) </label>
                      <textarea name="comentarios" rows="5" cols="30" id="comentario" class="form-control"></textarea>
                      <div class="d-flex">
                        <div class="p-2 flex-grow-1">
                          <input id="radioU" type="radio" name="estrellas" value="5">
                          <label for="radioU" class="form-label">★ 5</label>
                          <input id="radioD" type="radio" name="estrellas" value="4">
                          <label for="radioD">★ 4</label>
                          <input id="radioT" type="radio" name="estrellas" value="3">
                          <label for="radioT">★ 3</label>
                          <input id="radioCu" type="radio" name="estrellas" value="2">
                          <label for="radioCu">★ 2</label>
                          <input id="radioCi" type="radio" name="estrellas" value="1">
                          <label for="radioCi">★ 1</label>
                        </div>
                      </div>
                      <div>
                          <button type="button" class="btn btn-success" id="btn_valorar">Valorar</button>
                      </div>
                    </div>
                    <div>
                      <br>
                      <h1>Mis Reservaciones</h1>
                      <br>
                      <div class="table-responsive">
			                  <table class="table table-bordered mb-0" id="tab">
				                  <thead>
					                  <tbody>
						                  <tr>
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
					                  </thead>
				                  <tbody id="tabla"> </tbody>
		                    </table>
		                  </div>
                      <div>
                        <br>
                      </div>
                    </div>
                  </div>

    



    </div>
              </div>
            </div>
        </div>
    </div>
    

    
    </div>



    <!-- CDN Bootsrap y JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>
</html>