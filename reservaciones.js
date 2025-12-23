//MOSTRAR DATOS DE BD

//Inicia la  funcion al abrir la página
$(document).ready(function() {
    reservaciones();//ejecucion de la  función

    function reservaciones(){//Funcion para mostrar todos los datos existentes
        $.ajax({
            type: 'GET', //GET para traer información
            url: 'reservaciones.php', //Archivo de consulta
            success: function(response){//Si hay exito espera rta del svr
                console.log(response);
                let reservacion =JSON.parse(response);//Archivo JSON a string (respuesta)
                let reservacionM = ''//Variable vacía para mostrar los datos

                // iteramos sobre todos arreglos
                reservacion.forEach(reservaciones =>{
                    //html para mostrar en tabla
                    reservacionM +=`
                        <tr reserve=${reservaciones.id_reservacion}>
                            <td>${reservaciones.id_reservacion}</td>
                            <td>${reservaciones.cedula_us}</td>
                            <td>${reservaciones.estadoMiniTractor}</td>
                            <td>${reservaciones.estadoMonocultor}</td>
                            <td>${reservaciones.estadoMezcladora}</td>
                            <td>${reservaciones.estadoAtomizar}</td>
                            <td>${reservaciones.estadoMotosierra}</td>
                            <td>${reservaciones.estadoRotador}</td>
                            <td>${reservaciones.fecInicial}</td>
                            <td>${reservaciones.fecFinal}</td>
                            <td>${reservaciones.provincia}</td>
                            <td>${reservaciones.precioTotal}</td>
                            <td><input class="actualizar" type="image" src="https://images.vexels.com/media/users/3/131901/isolated/lists/30a7829a3622fd3b61b12fcc47391cb0-recargar-el-icono-del-circulo-de-la-flecha.png" width="50px" heigth="50px"></td>
                        </tr>
                    `
                });
                $('#bodyTable').html(reservacionM);//Tabla para mostrar datos
            }
        })
    }

    //IMPRIMIR DATOS PARA ACTUALIZAR

    //Seleccion del botón actualizar por el evento click
    $(document).on('click', '.actualizar', function(){
        //acceso hasta el id que esta en la fila, osea, el tr
        let actualizar = $(this)[0].parentElement.parentElement;
        //Asignamción al tr de un atributo (backend)
        let id_reservacion = $(actualizar).attr('reserve');
        console.log(id_reservacion);
        $.ajax({
            url:'consultaActualizacion.php', 
            data: {id_reservacion},
            type: 'POST', 
            success: function(response){
                //console.log(response);
                let reservacion = JSON.parse(response);
                let id_reservacion = '';
                let cedula_us = '';
                let estadoMiniTractor = '';
                let estadoMonocultor = '';
                let estadoMezcladora = '';
                let estadoAtomizar = '';
                let estadoMotosierra = '';
                let estadoRotador = '';
                let fecInicial = '';
                let fecFinal = '';
                let provincia = '';
                let precioTotal = '';

                reservacion.forEach(reservaciones=>{
                    id_reservacion +=`${reservaciones.id_reservacion}`
                });
                //console.log(plantillaNombre);
                reservacion.forEach(reservaciones=>{
                    cedula_us +=`${reservaciones.cedula_us}`
                });
                //console.log(plantillaApellido);
                reservacion.forEach(reservaciones=>{
                    estadoMiniTractor +=`${reservaciones.estadoMiniTractor}`
                });
                reservacion.forEach(reservaciones=>{
                    estadoMonocultor +=`${reservaciones.estadoMonocultor}`
                });
                reservacion.forEach(reservaciones=>{
                    estadoMezcladora +=`${reservaciones.estadoMezcladora}`
                });
                reservacion.forEach(reservaciones=>{
                    estadoAtomizar +=`${reservaciones.estadoAtomizar}`
                });
                reservacion.forEach(reservaciones=>{
                    estadoMotosierra +=`${reservaciones.estadoMotosierra}`
                });
                reservacion.forEach(reservaciones=>{
                    estadoRotador +=`${reservaciones.estadoRotador}`
                });
                reservacion.forEach(reservaciones=>{
                    fecInicial +=`${reservaciones.fecInicial}`
                });
                reservacion.forEach(reservaciones=>{
                    fecFinal +=`${reservaciones.fecFinal}`
                });
                reservacion.forEach(reservaciones=>{
                    provincia +=`${reservaciones.provincia}`
                });
                reservacion.forEach(reservaciones=>{
                    precioTotal +=`${reservaciones.precioTotal}`
                });
                
                $('#id_reservacion').val(id_reservacion); 
                $('#cedula_us').val(cedula_us);
                $('#estadoMiniTractor').val(estadoMiniTractor);
                $('#estadoMonocultor').val(estadoMonocultor);
                $('#estadoMezcladora').val(estadoMezcladora);
                $('#estadoAtomizar').val(estadoAtomizar);
                $('#estadoMotosierra').val(estadoMotosierra);
                $('#estadoRotador').val(estadoRotador);
                $('#fecInicial').val(fecInicial);
                $('#fecFinal').val(fecFinal);
                $('#provincia').val(provincia);
                $('#precioTotal').val(precioTotal);
            }
        });
    });

    //ACTUALIZAR DATOS

    //Seleccion del formulario y se aplica su evento submit (envío)
    $('#formReservaciones').submit(function(e){
        e.preventDefault();//No permite refrescar la pagina al presionar el botón
        const datos = {//Guarda los valores de los inputs en una constante para enviarla al backend(actualizar.php)
            id_reservacion: $('#id_reservacion').val(),//Valor del input con id = id (no visible)
            cedula_us: $('#cedula_us').val(),
            estadoMiniTractor: $('#estadoMiniTractor').val(),
            estadoMonocultor: $('#estadoMonocultor').val(),
            estadoMezcladora: $('#estadoMezcladora').val(),
            estadoAtomizar: $('#estadoAtomizar').val(),
            estadoMotosierra: $('#estadoMotosierra').val(),
            estadoRotador: $('#estadoRotador').val(),
            fecInicial: $('#fecInicial').val(),
            fecFinal: $('#fecFinal').val(),
            provincia: $('#provincia').val(),
            precioTotal: $('#precioTotal').val()
        };
        //Envío la constante al backend 
        $.post('actualizar.php', datos, function(response){
            reservaciones();//Retoma la funcion, para refrescar el navegador(permite ver el cambio al instante en la tabla)
            $('#formReservaciones').trigger('reset');//Reset a los inputs cuando se lanzaa la actualización
        });
    });
});