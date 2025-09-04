$(document).ready(function () {
	$(".cancelar-agendamento").on('click',function(e){
        e.preventDefault();
        var id = $(this).data("id");

        Swal.fire({
          title: 'Aguarde!',
          text:"",
          icon:'warning',
          showConfirmButton:false,          
          allowOutsideClick: false
        });

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/modal-cancelar-agendamento.php",
            type: "POST",  
            dataType: 'html',
            data:{id:id},
            success: function( response ) { 
                Swal.close();
                $("#modal-cancelar-agendamento").html(response); 
                $("#modal-cancelar-agendamento").modal();
                cancelarAgendamento();
                validacaoCancelamento();
                 
            },           
            error: function (request, status, error) {

            }
        });

    });

    function validacaoCancelamento(){
        $( "#formCancelamento" ).validate({
            onkeyup: false,
            rules: {    
                motivo: {
                  required: true
                },
                observacoes: {
                  required: true
                }          
            },
            messages:{
                motivo:{
                    required:'Selecione um motivo'
                },
                observacoes:{
                    required:'Informe uma observação'
                }      
            }
            
        });
    }



    function cancelarAgendamento(){
        $("#salvar-cancelamento").on('click',function(e){
            e.preventDefault();

            if($("#formCancelamento").valid()){

                Swal.fire({
                  title: 'Aguarde!',
                  text:"",
                  icon:'warning',
                  showConfirmButton:false,          
                  allowOutsideClick: false
                });
                
                $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-cancelamento.php",
                    type: "GET",  
                    dataType: 'json',
                    data:$("#formCancelamento").serialize(),
                    success: function( response ) { 

                        if(response.sucesso){
                            $("#modal-cancelar-agendamento").modal('hide');
                            Swal.fire({
                              title: 'Atenção!',
                              text: response.mensagem,
                              icon:'success'
                            }).then((result) => {
                              if (result.isConfirmed) {
                                    window.location.reload();
                              }
                            }) 
                            
                        }else{
                            Swal.fire({
                              title: 'Atenção!',
                              text: response.mensagem,
                              icon:'error'
                            });  
                        }

                    },           
                    error: function (request, status, error) {

                    }
                });
            }

        });
    }
});