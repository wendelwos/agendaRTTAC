<?php

	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/enviarEmail.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

	global $wpdb;

	setlocale(LC_ALL, "pt_BR", "pt_BR.iso-8859-1", "pt_BR.utf-8", "portuguese");
	header("Content-Type: text/html; charset=utf-8",true);
	date_default_timezone_set('America/Sao_Paulo');
	ini_set('default_charset','ISO-8859-1');

	if(isset($_REQUEST['id'])){
		$id = limpaDados($_REQUEST['id']);
	}

?>
<style type="text/css">
	.error{
		color:#f22b2b;
	}
</style>

 <div class="modal-dialog" style="width: 600px;">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header" style="padding: 5px; border: none;">
      	<h4 style="float: left;padding: 25px;">Visualizar Agendamento</h4>
        <button type="button" class="close" data-dismiss="modal" style="background: none;border: none;  float: right;font-size: 1.5em">&times;</button>
      </div>
      <div class="modal-body" style="padding: 0px 25px  25px 30px; padding-top: 0px;">      
    
      	<form id="formCancelamento">

      			<p class="form-row form-row-first" >

      				<?php 
	      				$qry = $wpdb->get_results("SELECT TOP 1 pr.Nome Prova,
															CONVERT(varchar, agh.DataReal ,3) Data,
															CONVERT(VARCHAR(5),agh.HoraReal,108)  Horario,
															un.Nome	Unidade	
													FROM dbo.sa_agendamentos_horarios agh
													INNER JOIN dbo.sa_agendamentos_provas pr ON pr.Id = agh.IdProva
													INNER JOIN [dbo].[sa_agendamentos] ag ON ag.Id = agh.IdAgendamento
													INNER JOIN $sigop_prefix.dbo.Unidade un ON un.IdUnidade = ag.IdUnidade WHERE agh.Id = ".$id);

	      				foreach($qry as $key => $reg) {
	      					echo '<label class="control-label"><b>Prova:</b> '.$reg->Prova.'</label>';
	      					echo '<label class="control-label"><b>Data:</b> '.$reg->Data.' às '.$reg->Horario.'</label>';
	      					echo '<label class="control-label"><b>Unidade:</b> '.$reg->Unidade.'</label>';
	      				}

      				?>					
									
				</p>
      				
      		
      	</form>        

      </div>

      <div class="modal-footer">
        <button   data-dismiss="modal" style="width: 33%;border-color: #196cb4;background: #337ab7;color:#fff;text-transform: uppercase;cursor: pointer;" >Fechar</button>
       
      </div>
    </div>

  </div>