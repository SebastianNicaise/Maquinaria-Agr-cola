//Ajax

//Funcion de validación y posterior envío al servidor para registro
$(document).ready(function(){
    $("#btn_validar").click(function(){
            var ideN = $("#txt_identificacion").val();
            console.log(ideN);
            var nombreN = $("#txt_nombre").val();
            console.log(nombreN);
            var apellidosN = $("#txt_apellidos").val();
            console.log(apellidosN);
            var contrasenaN = $("#txt_pass").val();
            console.log(contrasenaN);
            conversionideN=parseInt(ideN);
                if(isNaN(conversionideN)){
                alert("Debe ser numérico");
                return false;
            }
            if (ideN.length<=8) {
                alert("Debe ser mayor que 9")
                return false;
            }
            if (ideN.length>=12) {
                alert("Debe ser menor que 12")
                return false;
            }
            if(nombreN.length<=3){
                alert("Su nombre debe poseer más de tres caracteres")
                return false;
            }
            if (apellidosN.length<=3) {
                alert("Su apellido debe poseer más de tres caracteres")
                return false;
            }
            if (contrasenaN.length<=3) {
                alert("Su contraseña debe poseer más de tres caracteres")
                return false;
            }
            $.ajax
    
            ({
                url:"registro.php",
                method:"POST",
                data:{ideN: ideN, nombreN: nombreN, apellidosN:apellidosN, contrasenaN: contrasenaN},
                success: function(dataresponse, statustext, response){
                    console.log(dataresponse, statustext, response)
                    alert(dataresponse);
                },
                error: function(request, errorcode, errortext){
                    console.log(request, errorcode, errortext)
    
                }
            });
    
    
        })
    
    });

