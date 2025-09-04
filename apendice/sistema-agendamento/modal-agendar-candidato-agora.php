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

	$intProvasANTT = $wpdb->get_var("
		SELECT COUNT(*)
		FROM sa_usuario_ambiente
		WHERE IdAmbiente=17 AND IdUsuario=".get_current_user_id()."
	");
	if($intProvasANTT == 0) header("Location: /");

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

      	<form id="formAgendarAgora">

      		<p class="form-row form-row-first validate-required" >
					<label class="control-label w-cadastro" for="unidade">UNIDADE:</label>
					 <select name="unidade">
					 	<option value="" selected="selected">SELECIONE</option> 
					 	<?php

					 		$booDEX = $wpdb->get_var("
								SELECT IdUsuarioAmbiente
								FROM sa_usuario_ambiente
								WHERE IdAmbiente=11 AND IdUsuario=".get_current_user_id()."
							");

							if(get_current_user_id() == 31){
								$booDEX = false;
							}

							if(!$booDEX){
								$idUnidade = $wpdb->get_var("
									SELECT us.Unidade FROM sa_usuario us
									INNER JOIN [dbo].[vw_wp_user_x_sa_usuario] wpus ON wpus.user_sa_usuario = us.IdUsuario
									INNER JOIN wp_users wps ON wps.ID = wpus.user_wordpress
									WHERE wps.ID =".get_current_user_id());

								$qry = $wpdb->get_results("SELECT TOP 1
					 									IdUnidade,
					 									Nome
													FROM $sigop_prefix.dbo.Unidade
													WHERE Ativo = 1 AND IdUnidade = ".$idUnidade);

						 		foreach($qry as $key => $reg) {
					 				echo '<option value="'.$reg->IdUnidade.'" selected>'.$reg->Nome.'</option>';
						 		}


							}else{

								$qry = $wpdb->get_results("SELECT 
					 									IdUnidade,
					 									Nome
													FROM $sigop_prefix.dbo.Unidade
													WHERE Ativo = 1
													ORDER BY Nome");

						 		foreach($qry as $key => $reg) {
					 				echo '<option value="'.$reg->IdUnidade.'" >'.$reg->Nome.'</option>';
						 		}
							}					 		
					 	?>
					 </select>
				</p>

      		<p class="form-row form-row-first validate-required" >
					<label class="control-label w-cadastro" for="prova">PROVA:</label>
					 <select style="max-width: 100%;" name="prova">
					 	<option value="" selected="selected">SELECIONE</option> 
					 	<?php
					 		$qry = $wpdb->get_results("SELECT 
				 										Id
												      ,Nome
													FROM dbo.sa_agendamentos_provas WHERE Id IN (17,18)");

					 		foreach($qry as $key => $reg) {
				 				echo '<option value="'.$reg->Id.'" >'.$reg->Nome.'</option>';
					 		}
					 	?>
					 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="unidade">CPF:</label>
				   	<input type="text" name="cpf" class="cpf" disabled="">
				</p>

				<input type="hidden" name="usuario">

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="nome_candidato">CANDIDATO:</label>
				   	<input type="text" disabled="" name="nome_candidato">
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="ano">ANO/MÊS:</label>
				   	<select style="max-width: 49%;" name="ano">
				   		<?php echo '<option value="'.date('Y').'">'.date('Y').'</option>';?>				   			
				   		</select>
				   	 </select>
				   	 <select style="max-width: 50%;" name="mes">
				   	 	<?php echo '<option value="'.date('m').'">'.date('m').'</option>';?>
				   	 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="dia">DIA:</label>
				   	<select style="max-width: 49%;" name="dia">
				   	 	<?php echo '<option value="'.date('d').'">'.date('d').'</option>';?>
				   	 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="horario">HORÁRIO:</label>
				   	<select style="max-width: 49%;" name="hora">
				   	 	<?php echo '<option value="'.date('H').'">'.date('H').'</option>';?>
				   	 </select>
				   	 <select style="max-width: 50%;" name="minuto">
				   	 	<?php echo '<option value="'.date('i').'">'.date('i').'</option>';?>
				   	 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="status">Pagamento:</label>
				   	<select name="status">
				   		<option value="1">Agendado (Não Pago)</option>
				   		<option value="2">Agendado (Pago)</option>
				   		<option value="3">Agendado (Gratuito)</option>
				   	</select>		
				</p>
      	</form>
        

<!--
        <button type="button" class="btn btn-primary" data-cpf="93033192149" id="capturar-foto" data-imagem="<?php echo $imagem; ?>" style="margin-bottom: 20px;">Capturar Foto</button>-->

      </div>

      <div class="modal-footer">
        <button  id="salvar-agendar-agora" style="width: 50%;border-color: #196cb4;background: #337ab7;color:#fff;text-transform: uppercase;cursor: pointer;" >Salvar</button>
      </div>
    </div>

  </div>