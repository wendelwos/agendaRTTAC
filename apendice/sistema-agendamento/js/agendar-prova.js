$(document).ready(function () {

    if($("select[name=unidade]").val() !=""){
        listaAgendaDeProvas($("select[name=unidade]").val());
    }

    $("select[name=unidade]").on("change",function(e){
        listaAgendaDeProvas($(this).val());
    });

    $("select[name=ano]").on("change",function(e){
        listaMesAgendaProvas($(this).val());
    });

    $("select[name=mes]").on("change",function(e){
        listaDiaAgendaProvas($(this).val());
    });

    function listaAgendaDeProvas(unidade){

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/lista-unidade-ano-agendar-prova.php",
            type: "GET",  
            dataType: 'html',
            data:{un:unidade},
            success: function( response ) { 
                $("#ano").html(response);
            },           
            error: function (request, status, error) {

            }
        });
        
    }

    function listaMesAgendaProvas(ano){

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/lista-unidade-mes-agendar-prova.php",
            type: "GET",  
            dataType: 'html',
            data:{an:ano},
            success: function( response ) { 
                $("#mes").html(response);
            },           
            error: function (request, status, error) {

            }
        });
        
    }

    function listaDiaAgendaProvas(dia){

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/lista-unidade-dia-agendar-prova.php",
            type: "GET",  
            dataType: 'html',
            data:{da:dia},
            success: function( response ) { 
                $("#dia").html(response);
            },           
            error: function (request, status, error) {

            }
        });
        
    }

    $("#agendar-prova").on('click',function(e){
        e.preventDefault();

        if(!$("#prova").val() || !$("#unidade").val() || !$("#ano").val() || !$("#mes").val() || !$("#dia").val()){

            Swal.fire({
              title: 'Campos Obrigatórios!',
              text:"Selecione um item de cada campo no formulário.",
              icon:'warning',
              showConfirmButton:false,          
              allowOutsideClick: true
            });

        }
        else{

            Swal.fire({
              title: 'Aguarde!',
              text:"",
              icon:'warning',
              showConfirmButton:false,          
              allowOutsideClick: false
            });

            $.ajax({
                url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-agendar-prova.php",
                type: "GET",  
                dataType: 'html',
                data:{ia:$("#dia").val(),pv:$("#prova").val()},
                success: function( response ) {
                    Swal.close(); 
                    if(response == 0){
                        Swal.fire({
                          title: 'Agendamento pendente!',
                          text:"Já existe um agendamente pendente para esta prova. Por favor, entre em contato com nossa Unidade Operacional.",
                          icon:'warning',
                          showConfirmButton:false,          
                          allowOutsideClick: true
                        });
                        $("#agendar-prova").hide()
                    }
                    else{
                        Swal.fire({
                          title: 'Agendamento realizado!',
                          text:"O agendamento está confirmado para a data selecionada.",
                          icon:'success',
                          showConfirmButton:false,          
                          allowOutsideClick: true
                        });
                        $("#agendar-prova").hide()
                        location = '/meu-ambiente/agendar-prova/';
                    }
                },
                error: function (request, status, error) {
                    Swal.close();
                }
            });

        }

    });    

});