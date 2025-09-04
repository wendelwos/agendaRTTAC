<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/enviarEmail.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['unidade']) 
	&& isset($_REQUEST['prova']) 
	&& isset($_REQUEST['usuario'])
	&& isset($_REQUEST['ano'])
	&& isset($_REQUEST['mes'])
	&& isset($_REQUEST['dia'])
	&& isset($_REQUEST['hora'])
	&& isset($_REQUEST['minuto'])){

	$prova = limpaDados($_REQUEST['prova']);
	$usuario = limpaDados($_REQUEST['usuario']);
	$ano = limpaDados($_REQUEST['ano']);
	$mes = limpaDados($_REQUEST['mes']);
	$dia = limpaDados($_REQUEST['dia']);
	$hora = limpaDados($_REQUEST['hora']);
	$minuto = limpaDados($_REQUEST['minuto']);
	$unidade = limpaDados($_REQUEST['unidade']);
	$status = limpaDados($_REQUEST['status']);
	$strData = $ano.'-'.$mes.'-';

	//require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/gratuidade.php');
	//$booPagar = funGratuidade();
    //$resultadoBooPagar = funGratuidade();
    //$booPagar = $resultadoBooPagar['booPagar'];


	$idAgendamento = $wpdb->get_var("SELECT Id
								FROM dbo.sa_agendamentos
								WHERE IdUnidade =".$unidade." AND Ano = ".$ano." 
								AND Mes =".$mes);

	if($idAgendamento > 0){
		$idStatusAgendamento = $status;
		/*if($booPagar){
			$idStatusAgendamento = 1;
		}else{			
			$idStatusAgendamento = 3;
		}*/

		$strHorario = $hora.':'.$minuto.':00';
		$wpdb->query("INSERT INTO [dbo].[sa_agendamentos_horarios]
				           ([DataCadastro]
				           ,[IdAgendamento]
				           ,[Computador]
				           ,[UsuarioAgendado]
				           ,[DataReal]
				           ,[HoraReal]
				           ,[IdStatusAgendamento]
				           ,[IdStatusProva]
				           ,[IdProva])
				     VALUES
				           (GETDATE()
				           ,".$idAgendamento."
				           ,'PC_0'
				           ,".$usuario."
				           ,'".$strData.$dia."'
				           ,'".$strHorario."'
				       	   , ".$idStatusAgendamento."
				       	   , 1
				       	   , ".$prova.")");		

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
		WHERE agh.Id =".$wpdb->insert_id);

		
		foreach($qryUs as $keyUs => $regUs) {
			$strMsgProva = '<b>Prova:</b> '.$regUs->Prova.'<br><br>
                            <b>Data:</b> '.$regUs->Data.' '.$regUs->Horario.' <font color="#FF0000"><b>Horário de Brasília</b></font><br><br>
                            <b>Unidade:</b> '.$regUs->Unidade.'<br><br>
                            <b>Endereço:</b> '.$regUs->Logradouro.' '.$regUs->Complemento.'<br><br>
                            <b>Telefone:</b> '.$regUs->Telefone1.'<br><br>';

			agendamentoProva($strMsgProva,$regUs->Candidato,$reg->Email,1);
		}


		echo json_encode(array('sucesso' => true , 'mensagem' => 'Agendamento realizado com sucesso' ));
	}else{
		echo json_encode(array('sucesso' => false , 'mensagem' => 'Impossivel agendar. Cadastre uma agenda da sua Unidade para este mes, e agende o candidato novamente.' ));
	}
}



?>