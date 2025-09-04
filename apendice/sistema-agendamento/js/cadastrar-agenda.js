$(document).ready(function () {

    if($("select[name=unidade]").val() !=""){
        buscarSalaService($("select[name=unidade]").val());
    }

	$("select[name=unidade]").on("change",function(e){
		$("select[name=sala]").html('<option value="" selected="selected">SELECIONE</option>');
		var un = $(this).val();
        buscarSalaService(un);		
	});

    function buscarSalaService(unidade){
        $.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/agenda-buscar-salas.php",
            type: "GET",  
            dataType: 'json',
            data:{un:unidade},
            success: function( response ) { 

            $("select[name=sala]").append(response.html);
              console.log(response);
            },
            error: function (request, status, error) {

            }
        });
    }

	$("select[name=sala]").on("change",function(){
		$("select[name=quantidade_computadores]").html('<option value="" selected="selected">SELECIONE</option>');
		var quantidade = $(this).find(':selected').data('quantidade-computadores');

		for (var i = 1; i <= quantidade; i++) {
			$("select[name=quantidade_computadores]").append('<option value='+(i)+'>'+(i)+'</option>');				
		}


		$.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/agenda-buscar-anos.php",
            type: "GET",  
            dataType: 'json',
            success: function( response ) { 

            $("select[name=ano]").html(response.html);
	          console.log(response);
            },
            error: function (request, status, error) {

            }
        });

	});


	$("select[name=ano]").on("change",function(){

		var ano = $(this).val();
		var un  = $("select[name=unidade]").val();

		$.ajax({
            url: "/wp-content/themes/boxshop/sistema-agendamento/agenda-buscar-mes.php",
            type: "GET",  
            dataType: 'json',
            data:{ano:ano,un:un},
            success: function( response ) { 

            $("select[name=mes]").html(response.html);
	          console.log(response);
            },
            error: function (request, status, error) {

            }
        });
	});


	$("select[name=mes]").on("change",function(){
		var ano = $("select[name=ano]").val();
		var mes = $("select[name=mes]").val();

        $("#calendario").load('/wp-content/themes/boxshop/sistema-agendamento/agenda-provas-calendario.php?ano=' + ano + '&mes='+mes);
/*
		$.ajax({
                  url: "/wp-content/themes/boxshop/sistema-agendamento/agenda-provas-calendario.php",
                  type: "GET",  
                  dataType: 'html',
                  data:{ano:ano,mes:mes},
                  success: function( response ) { 
                  	document.getElementById("calendario").innerHTML = response;
                  //$("#calendario").append(response);
                  },
                  error: function (request, status, error) {

                  }
            });*/
	});

      $("#cadastrar-agenda").on("click",function(){

            if(funValidar()){                 

                  Swal.fire({
                        title: 'Aguarde!',
                        text: "Validando suas informações",
                        showCancelButton: false,
                        showCloseButton: false,
                        icon:'warning',
                        showConfirmButton: false,
                        allowOutsideClick:false
                  }); 


                  $.ajax({
                  url: "/wp-content/themes/boxshop/sistema-agendamento/salvar-agenda.php",
                  type: "POST",  
                  dataType: 'json',
                  data:$("#formCadastrarAgenda").serialize(),
                  success: function( response ) { 
                      if(response.sucesso){

                        Swal.fire({
                          title: 'Atenção!',
                          text: response.mensagem
                      }); 
                        location.reload();
                              
                      }
                  },
                  error: function (request, status, error) {

                  }
              });
           
            }
      });
});

function funSHdiv(id) {
    if (document.getElementById(id).style.display == 'block') {
        document.getElementById(id).style.display = 'none';
    }
    else {
        document.getElementById(id).style.display = 'block';
    }
}



function funDiaHorarios(ii, dd, ss) {
    if (document.getElementById('dc_' + ii + '_' + dd).checked == 1) {
        arrHorario = document.getElementById('dt_1_' + dd).options[document.getElementById('dt_1_' + dd).selectedIndex].value.split(':');
        intHorario = arrHorario[0];
        intMinutos = arrHorario[1];
        for (i = 2; i <= 6; i++) {
            //intHorario = parseInt(intHorario) + 3;
            intHorario = parseInt(intHorario) + 2;
            if (intHorario < 10) { intHorario = '0' + intHorario; }
            if (intHorario < 21) {
                document.getElementById('dc_' + i + '_' + dd).disabled = "";
                document.getElementById('dt_' + i + '_' + dd).value = intHorario + ':' + intMinutos;
            }
            else {
                document.getElementById('dc_' + i + '_' + dd).disabled = "disabled";
                document.getElementById('dt_' + i + '_' + dd).value = '';
            }
        }
    }
}

function funDiaCK(ii, dd, ss) {
    if (ii == 1) {
        intSemanaTT = document.getElementById('st_' + ss).value;
        if (document.getElementById('dc_' + ii + '_' + dd).checked == 1) {
            document.getElementById('dt_' + ii + '_' + dd).disabled = "";
            document.getElementById('da_' + dd).style.backgroundColor = "#E7FBE6";
            intSemanaTT++;
        }
        else {
            intSemanaTT--;
            for (i = 2; i <= 6; i++) {
                if (document.getElementById('dc_' + i + '_' + dd).checked == 1) { intSemanaTT--; }
                document.getElementById('dc_' + i + '_' + dd).disabled = "disabled";
                document.getElementById('dc_' + i + '_' + dd).checked = 0;
            }
            document.getElementById('dt_' + ii + '_' + dd).disabled = "disabled";
            document.getElementById('da_' + dd).style.backgroundColor = "#FFF";
        }
        funDiaHorarios(ii, dd, ss);
        document.getElementById('st_' + ss).value = intSemanaTT;
        funSemanaCK();
    }
}

function funHoraCK(ii, dd, ss) {
    intSemanaTT = document.getElementById('st_' + ss).value;
    if (document.getElementById('dc_' + ii + '_' + dd).checked == 1) { intSemanaTT++; }
    else if (intSemanaTT > 0) { intSemanaTT--; }
    if (intSemanaTT > 0) {
        document.getElementById('da_' + dd).style.backgroundColor = "#E7FBE6";
        document.getElementById('st_' + ss).value = intSemanaTT;
    }
    else {
        document.getElementById('da_' + dd).style.backgroundColor = "#FFF";
        document.getElementById('dc_1_' + dd).checked = 0;
        funDiaCK(1, dd, ss);
        document.getElementById('st_' + ss).value = 0;
    }
    funSemanaCK();
}

function funSemanaCK() {
    for (i = 1; i <= ttSemana; i++) {
        if (parseInt(document.getElementById('st_' + i).value) > 0) {
            document.getElementById('sm_' + i).parentNode.style.backgroundColor = "#4cb057";
            //document.getElementById('sm_' + i +'.semana').style.color = "#fff";
        }
        else {
            document.getElementById('sm_' + i).parentNode.style.backgroundColor = "#f1f1f1";
        }
    }
}

function addHidden(form, key, value) {
    var input = document.createElement('input');
    input.type = 'hidden';
    input.name = key;
    input.value = value;
    form.appendChild(input);
}

function funValidar() {

    form = document.formCadastrarAgenda;
    erro = new Array;
    err = false;

    if (form.unidade.selectedIndex == 0) {
        erro[0] = "\nSelecione uma unidade"
        err = true
    }

    if (form.sala.selectedIndex == 0) {
        erro[1] = "\nSelecione uma Sala"
        err = true
    }

    if (form.quantidade_computadores.selectedIndex == 0) {
        erro[2] = "\nSelecione a Qtd de computadores"
        err = true
    }



    if (form.sala.selectedIndex > 0) {
        if (form.ano.selectedIndex == 0) {
            erro[3] = "\nSelecione um Ano"
            err = true
        }
        if (form.ano.selectedIndex > 0) {
            if (form.mes.selectedIndex == 0) {
                erro[4] = "\nSelecione um Mes"
                err = true
            }
            if (form.mes.selectedIndex > 0) {
                intSemanas = 0;
                for (i = 1; i <= ttSemana; i++) {
                    if (parseInt(document.getElementById('st_' + i).value) > 0) { intSemanas++; }
                }
                console.log(ttSemana != intSemanas,ttSemana,intSemanas,"INT")
                if (ttSemana != intSemanas && (form.ano!=2017 && form.mes!=1)) {
                    erro[5] = "\nSelecionar ao menos um horário por semana"
                    err = true
                }
            }
        }
    }

    if (err) {
        Alerta = 'Favor preencher corretamente os campos listados abaixo:\n'
        for (i = 0; i < erro.length; i++) {
            if (erro[i] != null) {
                Alerta = Alerta + erro[i]
            }
        }
        alert(Alerta)
        return false;
    }
    else {
        dias = document.getElementById('dias').value;
        addHidden(form, 'semanas', document.getElementById('semanas').value);
        addHidden(form, 'dias', dias);
        for (i = 1; i <= dias; i++) {
            for (j = 1; j <= 6; j++) {

                  if(document.getElementById('dc_' + j + '_' + i) != null){                 
                
                        if(document.getElementById('dc_' + j + '_' + i).hasAttribute('checked')){
                             if (document.getElementById('dc_' + j + '_' + i).checked == 1) {
                                addHidden(form, 'dc_' + j + '_' + i, document.getElementById('dc_' + j + '_' + i).checked);
                                addHidden(form, 'dt_' + j + '_' + i, document.getElementById('dt_' + j + '_' + i).value);
                            }  
                        }

                   }           
               
            }
        }

        return true;
    }
}
function funExibirInfo(aa) {
    arrAA = document.getElementById('pp_' + aa).value.split('|');
    document.getElementById('cTitulo').innerHTML = 'Informações do Agendamento';
    document.getElementById('cProva').innerHTML = arrAA[0];
    document.getElementById('cUnidade').innerHTML = arrAA[1];
    document.getElementById('cData').innerHTML = arrAA[2];
    document.getElementById('divCancelar').style.display = 'block';
    document.getElementById('divTransparente').style.display = 'block';
    document.getElementById('cCC').style.display = 'none';
    document.getElementById('cII').style.display = 'block';
}
function funCancelar(nn, aa) {
    if (nn == 1) {
        arrAA = document.getElementById('pp_' + aa).value.split('|');
        document.getElementById('ah').value = aa;
        document.getElementById('cTitulo').innerHTML = 'Cancelar Agendamento';
        document.getElementById('cProva').innerHTML = arrAA[0];
        document.getElementById('cUnidade').innerHTML = arrAA[1];
        document.getElementById('cData').innerHTML = arrAA[2];
        document.getElementById('divCancelar').style.display = 'block';
        document.getElementById('divTransparente').style.display = 'block';
        document.getElementById('cCC').style.display = 'block';
        document.getElementById('cII').style.display = 'none';
    }
    else {
        document.getElementById('divCancelar').style.display = 'none';
        document.getElementById('divTransparente').style.display = 'none';
    }
}
function funValidarProva() {

    form = document.frmCancelar;
    erro = new Array;
    err = false;


    if (form.observacoes.value.length == 0) {
        erro[0] = "\nDigite as observações"
        err = true
    }

    if (err) {
        Alerta = 'Favor preencher corretamente os campos listados abaixo:\n'
        for (i = 0; i < erro.length; i++) {
            if (erro[i] != null) {
                Alerta = Alerta + erro[i]
            }
        }
        alert(Alerta)
        return false;
    }
    else {
        form.submit();
        document.getElementById('divCancelar').style.display = 'none';
        document.getElementById('divTransparente').style.display = 'none';
    }

}

function funHoraPM(ii, dd, ss) {
    intSemanaTT = document.getElementById('st_' + ss).value;
    if (document.getElementById('dc_' + ii + '_' + dd).checked == 1) { intSemanaTT++; }
    else if (intSemanaTT > 0) { intSemanaTT--; }
    if (intSemanaTT > 0) {
        document.getElementById('st_' + ss).value = intSemanaTT;
    }
    else {
        document.getElementById('dc_1_' + dd).checked = 0;
        document.getElementById('st_' + ss).value = 0;
    }
    funSemanaCK();
}

function funValidarAgenda() {

    form = document.frmAgendar;
    erro = new Array;
    err = false;

    if (form.uf.selectedIndex == 0) {
        erro[0] = "\nSelecione um Estado"
        err = true
    }
    if (form.uf.selectedIndex > 0) {
        if (form.unidade.selectedIndex == 0) {
            erro[1] = "\nSelecione uma Unidade"
            err = true
        }
        if (form.unidade.selectedIndex > 0) {
            if (form.ano.selectedIndex == 0) {
                erro[2] = "\nSelecione um Ano"
                err = true
            }
            if (form.ano.selectedIndex > 0) {
                if (form.mes.selectedIndex == 0) {
                    erro[3] = "\nSelecione um Mes"
                    err = true
                }
                if (form.mes.selectedIndex > 0) {
                    if (form.data.value.length == 0) {
                        erro[4] = "\nClique em um dia no calendario"
                        err = true
                    }
                    if (form.data.value.length > 0) {
                        if (form.horarioh.value.length == 0) {
                            erro[5] = "\nSelecione um Horario"
                            err = true
                        }
                    }
                }
            }
        }
    }

    if (err) {
        Alerta = 'Favor preencher corretamente os campos listados abaixo:\n'
        for (i = 0; i < erro.length; i++) {
            if (erro[i] != null) {
                Alerta = Alerta + erro[i]
            }
        }
        alert(Alerta)
        return false;
    }
    else {
        tData = document.getElementById('data').value.split('-');
        tHora = document.getElementById("horario").options[document.getElementById("horario").selectedIndex].text;
        document.getElementById('cData').innerHTML = tData[2] + '.' + tData[1] + '.' + tData[0] + ' às ' + tHora;
        document.getElementById('cUnidade').innerHTML = document.getElementById("unidade").options[document.getElementById("unidade").selectedIndex].text;
        document.getElementById('cEndereco').innerHTML = document.getElementById('endereco').innerHTML;
        document.getElementById('cTelefone').innerHTML = document.getElementById('telefone').innerHTML;
        document.getElementById('divConteudo').style.display = 'block';
        document.getElementById('divTransparente').style.display = 'block';
    }
}
function funDiaMes(uu,dd,pp) {
    $(document).ready(function () {
        var objHorario = jQuery('#horario');
        var ssData = document.getElementById('data');
        ssData.value = dd;
        objHorario.load('/sa/as_a_agendarprova_horarios.php?uu=' + uu + '&dd=' + dd + '&pp=' + pp);
    });
}
function funConfirmar(nn) {
    if (nn == 0) {
        document.getElementById('divConteudo').style.display = 'none';
        document.getElementById('divTransparente').style.display = 'none';
    }
}