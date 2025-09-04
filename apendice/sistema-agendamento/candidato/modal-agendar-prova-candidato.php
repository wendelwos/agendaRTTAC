<?php

	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

	global $wpdb;

	setlocale(LC_ALL, "pt_BR", "pt_BR.iso-8859-1", "pt_BR.utf-8", "portuguese");
	header("Content-Type: text/html; charset=utf-8",true);
	date_default_timezone_set('America/Sao_Paulo');
	ini_set('default_charset','ISO-8859-1');

	if(isset($_REQUEST['mat'])){
		$idMatricula = limpaDados($_REQUEST['mat']);
		$idMatricula = $wpdb->get_var("SELECT TOP 1 IdMatricula FROM
							sa_matricula
							WHERE CONVERT(VARCHAR(32), HashBytes('MD5', CONVERT(VARCHAR,IdMatricula)), 2)  = '".$idMatricula."'
");
	}

?>
<style type="text/css">
	.error{
		color:#f22b2b;
	}
	#swal2-content {
	    text-align: left;
	}
  	.swal2-container{
    	z-index: 99999 !important;
    	font-size: 1.425em !important;
  	}
  	.swal2-content{
    	font-size: 1.325em !important;
  	}

</style>
 <div class="modal-dialog" style="width: 600px;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="padding: 5px; border: none;">
        <button type="button" class="close" data-dismiss="modal" style="background: none;border: none;  float: right;font-size: 1.5em">&times;</button>
      </div>
      <div class="modal-body" style="padding: 0px 25px  25px 30px; padding-top: 0px;">      

      	<form id="formAgendarCandidato">

	      		<p class="form-row form-row-first validate-required" >
					<label class="control-label w-cadastro" for="unidade">SELECIONE O ESTADO:</label>
					<select style="max-width: 100%;" name="estado">
			   	 	<option value="" selected="selected">SELECIONE</option>
			   	 		<?php		   	 			

			 			  $countries_obj   = new WC_Countries();
			              	$default_county_states = $countries_obj->get_states('BR');

			           		foreach ($default_county_states as $key => $value) { 		               		
		               			echo '<option value="'.$key.'">'.$value.'</option>';		               		
			                                          
			           		}
			            ?> 
			   	 </select>
			   	</p>

	      		<p class="form-row form-row-first validate-required" >
					<label class="control-label w-cadastro" for="unidade">UNIDADE:</label>
					 <select name="unidade">
					 	
					 </select>
				</p>

				<input type="hidden" name="agendamentocandidato" value="0">

	      		<p class="form-row form-row-first validate-required">
	      			<div id="endereco-candidato"></div>
	      		</p>

	      		<p class="form-row form-row-first validate-required" >
					<?php
				 		$qry = $wpdb->get_results("SELECT 
				 									pr.Id,pr.Nome Prova 
									 			FROM [dbo].[sa_educacaocorporativa_matricula] edmat
												INNER JOIN [dbo].[sa_educacaocorporativa] ec ON ec.IdEducacaoCorporativa = edmat.IdEducacaoCorporativa
												INNER JOIN [dbo].[sa_agendamento_prova_educacao_corporativa_grade] ecpr ON ecpr.IdEducacaoCorporativaGrade = ec.Grade
												INNER JOIN [dbo].[sa_agendamentos_provas] pr ON pr.Id = ecpr.IdAgendamentoProva
												WHERE Confirmado = ".$idMatricula."");

					 		foreach($qry as $key => $reg) {				 				
								echo '<label class="control-label w-cadastro" for="prova">PROVA: <b>'.$reg->Prova.'</b></label>';
								echo '<input type="hidden" name="prova" value="'.$reg->Id.'">';
					 		}
					 	?>			 
				</p>
		

				<input type="hidden" name="usuario" value="<?php echo get_current_user_id();?>">		

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="ano">ANO/MÊS:</label>
				   	<select style="max-width: 49%;" name="anos">			   			
				   		</select>
				   	 </select>
				   	 <select style="max-width: 50%;" name="meses">
				   	 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="dia">DIA:</label>
				   	<div id="dia">
				   		
				   	</div>
					<input type="hidden" name="dia">
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="horario">HORÁRIO:</label>
				   	<select name="horario"></select>		
				</p>

      	</form>       


      </div>

      <div class="modal-footer">
        <button  id="salvar-agendar-candidato" style="width: 50%;border-color: #196cb4;background: #337ab7;color:#fff;text-transform: uppercase;cursor: pointer;" >Salvar</button>
      </div>
    </div>

  </div>