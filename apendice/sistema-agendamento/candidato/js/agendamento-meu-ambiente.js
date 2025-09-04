$(document).ready(function () {

    $(".cancelar-agendamento-prova").on('click',function(e){
            e.preventDefault();
            var id = $(this).data("id");

            $.ajax({
                url: "/wp-content/themes/boxshop/sistema-agendamento/candidato/modal-cancelar-agendamento-candidato.php",
                type: "POST",  
                dataType: 'html',
                data:{id:id},
                success: function( response ) { 
                    $("#modal-cancelar-agendamento").html(response); 
                    $("#modal-cancelar-agendamento").modal();
                    cancelarAgendamento();
                    validacaoCancelamento();
                     
                },           
                error: function (request, status, error) {

                }
            });

        });

    $(".visualizar-agendamento-prova").on('click',function(e){
        e.preventDefault();
        var id = $(this).data("id");

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/candidato/modal-visualizar-agendamento.php",
            type: "POST",  
            dataType: 'html',
            data:{id:id},
            success: function( response ) { 
                $("#modal-visualizar-agendamento").html(response); 
                $("#modal-visualizar-agendamento").modal();
                 
            },           
            error: function (request, status, error) {

            }
        });

    });

    $(".agendar-prova").on('click',function(e){    
        e.preventDefault();
        var mat = $(this).data("id-mat");

        Swal.fire({
          title: 'Aguarde!',
          text:"",
          icon:'warning',
          showConfirmButton:false,          
          allowOutsideClick: false
        });

        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/candidato/modal-agendar-prova-candidato.php",
            type: "GET",  
            dataType: 'html',
            data:{mat:mat},
            success: function( response ) { 
                Swal.close();
                $("#modal-agendar-candidato").html(response); 
                $("#modal-agendar-candidato").modal();
                 selecionarUnidadeAgendarCandidato();
                 selecionarAnoAgendarCandidato();
                 selecionarMesAgendarCandidato();
                 selecionarUF();
                 salvarAgendarCandidato();
                 validacaoAgendarCandidato();
            },           
            error: function (request, status, error) {

            }
        });

    });

    function validacaoCancelamento(){
        $( "#formCancelamento" ).validate({
            onkeyup: false,
            rules: {                  
                observacoes: {
                  required: true
                }          
            },
            messages:{              
                observacoes:{
                    required:'Informe uma observação'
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
                estado: {
                  required: true
                },
                prova: {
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
                estado: {
                  required: 'Selecione o estado'
                },         
                unidade: {
                  required: 'Selecione a unidade'
                },
                prova: {
                  required: 'Selecione a prova'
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

    function cancelarAgendamento(){
        $("#salvar-cancelamento").on('click',function(e){
            e.preventDefault();

            Swal.fire({
              title: 'Aguarde!',
              text:"",
              icon:'warning',
              showConfirmButton:false,
              allowOutsideClick: false
            });  

            if($("#formCancelamento").valid()){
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

    function buscarEnderecoUnidade(unidade){
        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/candidato/buscar-endereco-unidade.php",
            type: "GET",  
            dataType: 'json',
            data:{unidade:unidade},
            success: function( response ) {

                $("#endereco-candidato").append(response.html); 
            },           
            error: function (request, status, error) {

            }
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

        $("#formAgendarCandidato select[name=unidade]").on("change",function(e){
                var un = $(this).val();

                $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/agendar-buscar-anos-disponiveis.php",
                    type: "GET",  
                    dataType: 'json',
                    data:{un:un},
                    success: function( response ) { 
                        buscarEnderecoUnidade(un);
                        $("#formAgendarCandidato select[name=anos]").html(null);  
                        $("#formAgendarCandidato select[name=anos]").append(response.html);
                    },
                    error: function (request, status, error) {

                    }
                });
        });
    }

    function selecionarUF(){
        $("#formAgendarCandidato select[name=estado]").on("change",function(e){
                var uf = $(this).val(); 

                $.ajax({
                    url: "/wp-content/themes/boxshop/sistema-agendamento/candidato/buscar-unidades-por-uf.php",
                    type: "GET",  
                    dataType: 'json',
                    data:{uf:uf},
                    success: function( response ) { 
                        $("#formAgendarCandidato select[name=unidade]").html(null);    
                        $("#formAgendarCandidato select[name=unidade]").append(response.html);                        
                    },
                    error: function (request, status, error) {

                    }
                });
        });
    }

    function salvarAgendarCandidato(){
        $("#salvar-agendar-candidato").on('click',function(e){
            e.preventDefault();

            if($("#formAgendarCandidato").valid())
            {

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
                            }).then((result) => {
                              if (result.isConfirmed) {
                                    window.location.reload();
                              }
                            })  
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


});