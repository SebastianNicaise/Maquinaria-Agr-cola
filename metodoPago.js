$(document).ready(function(){
    $('#pagar').hide();
    $('#pago_tarjeta').hide(); 


    $( "#btn_pagar" ).click(function() {
        $('#pagar').show(); 
    });


    $( "#radioV" ).change(function() {
        if(this.checked){
        $('#pago_tarjeta').show(); 
        }
    });

    $( "#radioP" ).change(function() {
        if(this.checked){
        $('#pago_tarjeta').hide(); 
        }
    });

});