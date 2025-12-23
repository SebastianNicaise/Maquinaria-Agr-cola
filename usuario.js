$(document).ready(function(){

    //Validaciones de formulario junto con traspaso al servidor mediante ajax


    $( "#btn_procesar" ).click(function procesar() {
        var fecInicio= $("#fecInicio").val();

        

        var fecFinal= $("#fecFin").val();

        var provincia= $("#provincia").val();


        //ValidaciÃ³n de los checkbox
        let miniTractor=$('#miniTractor');
        if (miniTractor.prop('checked') ) {
            var estadoMiniTractor="reservado";
        }else{
            var estadoMiniTractor="sin reservar";
        }
        

        let motocultor= $("#motocultor");
        if (motocultor.prop('checked') ) {
            var estadoMotocultor="reservado";
        }else{
            var estadoMotocultor="sin reservar";
        }




        let mezcladoraAlimento=$("#mezcladoraAlimento");
        if (mezcladoraAlimento.prop('checked') ) {
            var estadoMezcladora="reservado";
        }else{
            var estadoMezcladora="sin reservar";
        }


        let maquinaAtomizar=$("#maquinaAtomizar");
        if (maquinaAtomizar.prop('checked') ) {
            var estadoMaquinaA="reservado";
        }else{
            var estadoMaquinaA="sin reservar";
        }

        let motosierra=$("#motosierra");
        if (motosierra.prop('checked') ) {
            var estadoMotosierra="reservado";
        }else{
            var estadoMotosierra="sin reservar";
        }

        let rotadorTierra=$("#rotadorTierra");
        if (rotadorTierra.prop('checked') ) {
            var estadoRotador="reservado";
        }else{
            var estadoRotador="sin reservar";
        }

        console.log(estadoMiniTractor, estadoMotocultor, estadoMezcladora, estadoMaquinaA, estadoMotosierra, estadoRotador, fecFinal, fecInicio,provincia);

        $.ajax
        
        ({
            url:"procesar.php",
            method:"POST",

            data:{fecInicio: fecInicio, fecFinal:fecFinal, provincia:provincia, estadoMiniTractor: estadoMiniTractor, estadoMotocultor: estadoMotocultor, estadoMezcladora: estadoMezcladora,
            estadoMaquinaA:estadoMaquinaA, estadoMotosierra:estadoMotosierra, estadoRotador:estadoRotador},


            success: function(dataresponse, statustext, response){
                console.log(dataresponse, statustext, response)
                alert(dataresponse);
            },
            error: function(request, errorcode, errortext){
                console.log(request, errorcode, errortext)

            }
        });



    });




});

function eliminar(idRegistro) {
    //Confirmar para eliminar 
    var confirmacion = confirm("¿Desea cancelar su reservación?");

    if (confirmacion) {
        var xmlhttpd = new XMLHttpRequest();
        xmlhttpd.open("POST", "eliminar.php");
        xmlhttpd.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        //Asignamos un valor a la variable registro para enviarla a AJAX - PHP
        xmlhttpd.send("idRegistro=" + idRegistro);

        xmlhttpd.onload = function () {
            if (xmlhttpd.readyState == 4 && xmlhttpd.status == 200) {
                document.getElementById("tabla").innerHTML = xmlhttpd.responseText;
                alert("¡Reserva Cancelada!");
            }else{
                alert("¡No se ha cancelado la reserva!");
            }
    }
    }else{
        alert("¡No se ha cancelado ninguna reserva!")
        return false;
    }
}

function eliminardos(idRegistro) {
    //Confirmar para eliminar 
    var confirmacion = confirm("¿Desea cancelar su reservación?");

    if (confirmacion) {
        var xmlhttp = new XMLHttpRequest();
        xmlhttp.open("POST", "eliminar_admin.php");
        xmlhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        //Asignamos un valor a la variable registro para enviarla a AJAX - PHP
        xmlhttp.send("idRegistro=" + idRegistro);

        xmlhttp.onload = function () {
            if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {
                document.getElementById("tabla").innerHTML = xmlhttp.responseText;
                alert("¡Reserva Cancelada!");
            }else{
                alert("¡No se ha cancelado la reserva!");
            }
    }
    }else{
        alert("¡No se ha cancelado ninguna reserva!")
        return false;
    }
}