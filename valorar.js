$(document).ready(function(){
    $('#valorar').hide(); 

    $( "#btn_procesar" ).click(function() {
        $('#valorar').show(); 

    });

    $( "#btn_valorar" ).click(function() {
        var comentario = $("#comentario").val();
        console.log(comentario);
        var radioU =$("input[type=radio][id=radioU]:checked").val();
        var radioD = $("input[type=radio][id=radioD]:checked").val();
        var radioT = $("input[type=radio][id=radioT]:checked").val();
        var radioCu = $("input[type=radio][id=radioCu]:checked").val();
        var radioCi = $("input[type=radio][id=radioCi]:checked").val();
        var valorRadio;
    if(radioU){
        valorRadio=radioU;
    }else if(radioD){
        valorRadio=radioD;
    }else if(radioT){
        valorRadio=radioT;
    }else if(radioCu){
        valorRadio=radioCu;
    }else{
        valorRadio=radioCi;
    }
    console.log(valorRadio);

    
    $.ajax
    
            ({
                url:"comentarios.php",
                method:"POST",
                data:{comentario:comentario, valorRadio:valorRadio},
                success: function(dataresponse, statustext, response){
                    console.log(dataresponse, statustext, response)
                    alert(dataresponse);
                },
                error: function(request, errorcode, errortext){
                    console.log(request, errorcode, errortext)
    
                }
            });



    })
})