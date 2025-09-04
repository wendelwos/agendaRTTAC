$(document).ready(function () {

    if($("select[name=unidade]").val() !=""){
        listaAgendaDeProvas($("select[name=unidade]").val());
    }

    $("select[name=unidade]").on("change",function(e){
		var un = $(this).val();
        listaAgendaDeProvas(un);
	});

    function listaAgendaDeProvas(unidade){

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/lista-agenda-de-provas.php",
            type: "GET",  
            dataType: 'html',
            data:{un:unidade},
            success: function( response ) { 
                $("#lista-agenda-de-provas").html(response); 
                excluirAgenda();
                agendarCandidato();
            },           
            error: function (request, status, error) {

            }
        });
    }

    $("#agendar-agora").on('click',function(e){
        e.preventDefault();

        Swal.fire({
          title: 'Aguarde!',
          text:"",
          icon:'warning',
          showConfirmButton:false,          
          allowOutsideClick: false
        });

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/modal-agendar-candidato-agora.php",
            type: "GET",  
            dataType: 'html',
            success: function( response ) {
                Swal.close();
                $("#modal-agendar-candidato-agora").html(response); 
                $("#modal-agendar-candidato-agora").modal();
                 buscarCandidato();
                 salvarAgendarAgora();
                 validacaoAgendarCandidatoAgora();

                 $("select[name=prova]").on("change",function(e){
                        if($(this).val() != ""){
                            $("input[name=cpf]").prop('disabled',false);
                        }                        
                    });

                $(".cpf").mask("000.000.000-00");
            },           
            error: function (request, status, error) {

            }
        });

    });
    
    function validacaoAgendarCandidatoAgora(){

        $("#formAgendarAgora").validate({           
            ignore: [],
            onkeyup: false,
            rules: {                  
                unidade: {
                  required: true
                },
                prova: {
                  required: true
                },
                cpf: {
                    required: true
                },
                dia:{
                    required: true
                },
                meses: {
                  required: true
                },
                anos: {
                  required: true
                },
                horario: {
                  required: true
                }        
            },
            messages:{              
                unidade: {
                  required: 'Selecione a unidade'
                },
                prova: {
                  required: 'Selecione a prova'
                },
                cpf: {
                    required: 'Digite o cpf'
                },
                dia:{
                    required:"Selecione um dia"
                },
                meses: {
                  required: 'Selecione um mês'
                },
                anos: {
                  required: 'Selecione um ano'
                },
                horario: {
                  required: 'Selecione um horário'
                }      
            }
            
        });
    }

    function validacaoAgendarCandidato(){

        $("#formAgendarCandidato").validate({           
            ignore: [],
            onkeyup: false,
            rules: {                  
                unidade: {
                  required: true
                },
                prova: {
                  required: true
                },
                cpf: {
                    required: true
                },
                dia:{
                    required: true
                },
                meses: {
                  required: true
                },
                anos: {
                  required: true
                },
                horario: {
                  required: true
                }        
            },
            messages:{              
                unidade: {
                  required: 'Selecione a unidade'
                },
                prova: {
                  required: 'Selecione a prova'
                },
                cpf: {
                    required: 'Digite o cpf'
                },
                dia:{
                    required:"Selecione um dia"
                },
                meses: {
                  required: 'Selecione um mês'
                },
                anos: {
                  required: 'Selecione um ano'
                },
                horario: {
                  required: 'Selecione um horário'
                }      
            }
            
        });
    }

    function agendarCandidato(){

        $(".agendar-candidato").on('click',function(e){
            e.preventDefault();

            Swal.fire({
              title: 'Aguarde!',
              text:"",
              icon:'warning',
              showConfirmButton:false,          
              allowOutsideClick: false
            });

            $.ajax({
                url: "/wp-content/themes/boxshop/sistema-agendamento/modal-agendar-candidato.php",
                type: "GET",  
                dataType: 'html',
                success: function( response ) {
                    Swal.close();
                    $("#modal-agendar-candidato").html(response); 
                    $("#modal-agendar-candidato").modal();
                     buscarCandidato();
                     //salvarAgendarAgora();
                     selecionarUnidadeAgendarCandidato();
                     selecionarAnoAgendarCandidato();
                     selecionarMesAgendarCandidato();
                     salvarAgendarCandidato();
                     validacaoAgendarCandidato();

                    $("select[name=prova]").on("change",function(e){
                        if($(this).val() != ""){
                            $("input[name=cpf]").prop('disabled',false);
                        }                        
                    });

                    $(".cpf").mask("000.000.000-00");
                },           
                error: function (request, status, error) {

                }
            });

        });
    }

    function selecionarDiaAgendarCandidato(){
        $("#formAgendarCandidato .selecionar-dia").on("click",function(e){
            e.preventDefault();

            $('#formAgendarCandidato .selecionar-dia').parent().css("background-color","#fff");
            $(this).parent().css("background-color","#51b129");
            $("#formAgendarCandidato input[name=dia]").val($(this).data('dia-selecionado'));

            var un = $("#formAgendarCandidato select[name=unidade]").val();
            var ano = $("#formAgendarCandidato select[name=anos]").val();                
            var mes = $("#formAgendarCandidato select[name=meses]").val();               
            var dia = $("#formAgendarCandidato input[name=dia]").val(); 
            $( "#formAgendarCandidato" ).valid();

            $.ajax({
                url: "/wp-content/themes/boxshop/sistema-agendamento/agenda-buscar-horarios-disponiveis.php",
                type: "GET",  
                dataType: 'json',
                data:{un:un,ano:ano,mes:mes,dia:dia},
                success: function( response ) { 
                    $("#formAgendarCandidato select[name=horario]").html(null);
                    $("#formAgendarCandidato select[name=horario]").append(response.html);                  
                },
                error: function (request, status, error) {

                }
            });
      });
    }

    function selecionarMesAgendarCandidato(){
        $("#formAgendarCandidato select[name=meses]").on("change",function(){
            var un = $("#formAgendarCandidato select[name=unidade]").val();
            var ano = $("#formAgendarCandidato select[name=anos]").val();                
            var mes = $(this).val();
            $("#formAgendarCandidato input[name=dia]").val("");

            $("#dia").load('/wp-content/themes/boxshop/sistema-agendamento/agenda-buscar-datas-disponiveis.php?ano=' + ano + '&mes='+mes+'&uu='+un, function(){
                selecionarDiaAgendarCandidato();
            });
            
        });
    }

    function selecionarAnoAgendarCandidato(){
        $("#formAgendarCandidato select[name=anos]").on("change",function(e){
                var un = $("#formAgendarCandidato select[name=unidade]").val();
                var ano = $(this).val(); 

                $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/agenda-buscar-meses-disponiveis.php",
                    type: "GET",  
                    dataType: 'json',
                    data:{un:un,ano:ano},
                    success: function( response ) { 
                        $("#formAgendarCandidato select[name=meses]").html(null);
                        $("#formAgendarCandidato select[name=meses]").append(response.html);
                     
                    },
                    error: function (request, status, error) {

                    }
                });
        });
    }

    function selecionarUnidadeAgendarCandidato(){

        if($("select[name=unidade]").val() !=""){
            buscarAnosDisponiveisService($("select[name=unidade]").val());
        }

        $("#formAgendarCandidato select[name=unidade]").on("change",function(e){
            var un = $(this).val();
            buscarAnosDisponiveisService(un);            
        });
    }

    function buscarAnosDisponiveisService(unidade){
        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/agendar-buscar-anos-disponiveis.php",
            type: "GET",  
            dataType: 'json',
            data:{un:unidade},
            success: function( response ) { 
                $("#formAgendarCandidato select[name=anos]").html(null);
                $("#formAgendarCandidato select[name=anos]").append(response.html);                  
            },
            error: function (request, status, error) {

            }
        });
    }

    function salvarAgendarCandidato(){
        $("#salvar-agendar-candidato").on('click',function(e){
            e.preventDefault();

            if($("#formAgendarCandidato").valid()){ 

                Swal.fire({
                  title: 'Aguarde!',
                  text:"",
                  icon:'warning',
                  showConfirmButton:false,          
                  allowOutsideClick: false
                });

                $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-agendamento-candidato.php",
                    type: "GET",  
                    dataType: 'json',
                    data:$("#formAgendarCandidato").serialize(),
                    success: function( response ) { 

                        if(response.sucesso){
                            Swal.fire({
                              title: 'Atenção!',
                              text: response.mensagem,
                              icon:'success'
                            });  
                            $("#modal-agendar-candidato").modal('hide');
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

    function salvarAgendarAgora(){
        $("#salvar-agendar-agora").on('click',function(e){
            e.preventDefault();

            if($("#formAgendarAgora").valid()){

                Swal.fire({
                  title: 'Aguarde!',
                  text:"",
                  icon:'warning',
                  showConfirmButton:false,          
                  allowOutsideClick: false
                });  

               $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-agendar-agora.php",
                    type: "GET",  
                    dataType: 'json',
                    data:$("#formAgendarAgora").serialize(),
                    success: function( response ) { 

                        if(response.sucesso){
                            Swal.fire({
                              title: 'Atenção!',
                              text: response.mensagem,
                              icon:'success'
                            }).then((result) => {
                              if(result.isConfirmed) {
                                  window.location.reload();
                              }
                            }); 
                            $("#modal-agendar-candidato-agora").modal('hide');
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

    function excluirAgenda(){
        $(".excluir-agenda").on('click',function(e){
            e.preventDefault();

            var id = $(this).data('id');

            Swal.fire({
                  title: 'Atenção!',
                  text: "Tem certeza que deseja excluir esta agenda? Todos os horários livres serão excluídos!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Sim, Excluir'
                }).then((result) => {
                  if (result.isConfirmed) {

                        Swal.fire({
                          title: 'Aguarde!',
                          text:"",
                          icon:'warning',
                          showConfirmButton:false,          
                          allowOutsideClick: false
                        });

                        $.ajax({
                            url: "/wp-content/themes/boxshop/sistema-agendamento/excluir-agenda.php",
                            type: "GET",  
                            dataType: 'json',
                            data:{id:id},
                            success: function( response ) { 

                                if(response.sucesso){
                                    Swal.fire({
                                      title: 'Atenção!',
                                      text: response.mensagem,
                                      icon:'success'
                                    }).then((result) => {
                                      if (result.isConfirmed) {
                                            window.location.reload();
                                      }
                                    });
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
            });
    }

    

    function buscarCandidato(){
        $('.cpf').on('keyup',function(){
            var cpf = $(this).val();
            if(cpf.length == 14){
                cpf = cpf.replace(/[^\d]+/g,'');

                var prova = $("select[name=prova]").val();
                 $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/buscar-candidato.php",
                    type: "GET",  
                    dataType: 'json',
                    data:{cpf:cpf,prova:prova},
                    success: function( response ) { 

                        if(response.sucesso){                            
                            $("input[name=nome_candidato]").val(response.dados.nome);
                            $("input[name=usuario]").val(response.dados.id);
                        }else{
                            $("input[name=cpf]").val("");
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