$(document).ready(function(){
    $( "#btn_procesar" ).click(function mostrar_usuario() {


    $.ajax
    
            ({
                url:"listaReservas_usuario.php",
                method:"POST",
                success: function(dataresponse, statustext, response){
                    console.log(dataresponse, statustext, response)
                    //alert("obtenido");
                    $("#tabla").html(dataresponse);
                },
                error: function(request, errorcode, errortext){
                    console.log(request, errorcode, errortext)
    
                }
            });
    
        });

        $( "#btn_usuariosad" ).click(function() {
            $.ajax
            
                    ({
                        url:"listaReservas_admin.php",
                        method:"POST",
                        success: function(dataresponse, statustext, response){
                            console.log(dataresponse, statustext, response)
                            //alert("obtenido");
                            $("#tabla").html(dataresponse);
                        },
                        error: function(request, errorcode, errortext){
                            console.log(request, errorcode, errortext)
            
                        }
                    });
            
                });

                
        $( "#btn_comentariosad" ).click(function() {


            $.ajax
            
                    ({
                        url:"lista_comentarios.php",
                        method:"POST",
                        success: function(dataresponse, statustext, response){
                            console.log(dataresponse, statustext, response)
                            //alert("obtenido");
                            $("#comentarios").html(dataresponse);
                        },
                        error: function(request, errorcode, errortext){
                            console.log(request, errorcode, errortext)
            
                        }
                    });
            
                });
        
});