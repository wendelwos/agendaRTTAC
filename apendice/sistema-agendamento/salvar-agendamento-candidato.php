<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/enviarEmail.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST["unidade"]) && isset($_REQUEST["anos"]) && isset($_REQUEST['meses']) 
	&& isset($_REQUEST['dia'])
	&& isset($_REQUEST['horario'])
	&& isset($_REQUEST['prova'])
  	&& isset($_REQUEST['usuario'])
){

	$unidade = limpaDados($_REQUEST["unidade"]);
	$ano = limpaDados($_REQUEST["anos"]);
	$mes = limpaDados($_REQUEST["meses"]);
	$dia = limpaDados($_REQUEST["dia"]);
	$horario = limpaDados($_REQUEST["horario"]);
	$usuario = limpaDados($_REQUEST["usuario"]);
	$prova = limpaDados($_REQUEST["prova"]);
	$status = limpaDados($_REQUEST['status']);

	if(isset($_REQUEST['agendamentocandidato'])){
		$tipoEmail = 0;
	}else{
		$tipoEmail = 1;
	}

	//require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/gratuidade.php');
	//$booPagar = funGratuidade();
    //$resultadoBooPagar = funGratuidade();
    //$booPagar = $resultadoBooPagar['booPagar'];

	$idStatusAgendamento = $status;
	/*if($booPagar){
		$idStatusAgendamento = 1;
	}else{			
		$idStatusAgendamento = 3;
	}*/

	$qry = $wpdb->get_results("SELECT 
					       [DataReal]
					      ,[HoraReal]      
					 FROM [dbo].[sa_agendamentos_horarios]
					 WHERE Id=".$horario);

	$possuiAgendamento = 0;

	foreach($qry as $key => $reg) {
		$possuiAgendamento = $wpdb->get_var("SELECT COUNT(*) TOTAL   
						FROM [dbo].[sa_agendamentos_horarios] agh 
			INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
			WHERE agh.IdProva IS NOT NULL  
			AND (Cancelado IS NULL OR Cancelado = 0 )
			AND ag.IdUnidade=".$unidade." 
			AND DataReal ='".$reg->DataReal."' AND HoraReal='".$reg->HoraReal."' ");
	}

	if($possuiAgendamento > 0){
		echo json_encode(array('sucesso' => false , 'mensagem' => 'Já existem um agendamento para seu usuário nesta data e horário. Favor selecionar outra.' ));
	}else{

		$wpdb->query("UPDATE [dbo].[sa_agendamentos_horarios]
				   SET 
				       [UsuarioAgendado] =  ".$usuario."     
				      ,[IdStatusAgendamento] = ".$idStatusAgendamento."
				      ,[IdProva] = ".$prova."
				      ,[DataRealizacaoAgendamento] = GETDATE()
				 WHERE Id=".$horario);	

		$qryUs = $wpdb->get_results("
				SELECT TOP 1 pr.Nome Prova,
					CONVERT(varchar, agh.DataReal ,3) Data,
					CONVERT(VARCHAR(5),agh.HoraReal,108)  Horario,
					un.Nome	Unidade,
					ende.Logradouro,
					ende.Complemento,
					ende.Telefone1,
					wpus.display_name Candidato,
					wpus.user_email Email		
		FROM dbo.sa_agendamentos_horarios agh
		INNER JOIN dbo.sa_agendamentos_provas pr ON pr.Id = agh.IdProva
		INNER JOIN [dbo].[sa_agendamentos] ag ON ag.Id = agh.IdAgendamento
		INNER JOIN $sigop_prefix.dbo.Unidade un ON un.IdUnidade = ag.IdUnidade
		INNER JOIN $sigop_prefix.dbo.Endereco ende ON ende.IdEndereco = un.IdEndereco
		INNER JOIN [dbo].[wp_users] wpus ON wpus.ID = agh.UsuarioAgendado
		WHERE agh.Id =".$horario);

		foreach($qryUs as $keyUs => $regUs) {
			$strMsgProva = '<b>Prova:</b> '.$regUs->Prova.'<br><br>
                            <b>Data:</b> '.$regUs->Data.' '.$regUs->Horario.' <font color="#FF0000"><b>Horário de Brasília</b></font><br><br>
                            <b>Unidade:</b> '.$regUs->Unidade.'<br><br>
                            <b>Endereço:</b> '.$regUs->Logradouro.' '.$regUs->Complemento.'<br><br>
                            <b>Telefone:</b> '.$regUs->Telefone1.'<br><br>';

			agendamentoProva($strMsgProva,$regUs->Candidato,$reg->Email,$tipoEmail);
		}

		echo json_encode(array('sucesso' => true , 'mensagem' => 'Agendamento realizado com sucesso' ));

	}
	

	

}

?>