<?php

	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/enviarEmail.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}


	global $wpdb;
	
	if(isset($_REQUEST["motivo"]) && isset($_REQUEST["observacoes"])){
		$motivo = limpaDados($_REQUEST["motivo"]);
		$observacoes = limpaDados($_REQUEST["observacoes"]);		
		$id = limpaDados($_REQUEST["id"]);

		if(isset($_REQUEST['canceladopelocandidato'])){
			$tipoEmail = 0;
		}else{
			$tipoEmail = 1;
		}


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
			WHERE agh.Id =".$id);

			foreach($qryUs as $keyUs => $regUs) {
				$strMsgProva = '<b>Prova:</b> '.$regUs->Prova.'<br><br>
	                            <b>Data:</b> '.$regUs->Data.' '.$regUs->Horario.' <font color="#FF0000"><b>Horário de Brasília</b></font><br><br>
	                            <b>Unidade:</b> '.$regUs->Candidato.'<br><br>
	                            <b>Endereço:</b> '.$regUs->Logradouro.' '.$regUs->Complemento.'<br><br>
	                            <b>Telefone:</b> '.$regUs->Telefone1.'<br><br>';

				cancelarAgendamento($strMsgProva,$regUs->Candidato,$reg->Email,$tipoEmail);
			}


		$wpdb->query("INSERT INTO [dbo].[sa_agendamentos_cancelados]
					  SELECT TOP (1) 
					       GETDATE()
					      ,IdAgendamento
					      ,Computador
					      ,UsuarioAgendado
					      ,DataReal
					      ,HoraReal
					      ,IdStatusAgendamento
						  ,".$motivo."
					      ,'".$observacoes."'
					      ,DataRealizacaoAgendamento
					  FROM dbo.sa_agendamentos_horarios
					  WHERE Id = ".$id);

		if($wpdb->insert_id > 0){
			if(isset($_REQUEST['hindisponivel'])){

				$wpdb->query("UPDATE dbo.sa_agendamentos_horarios
							   SET Cancelado = 1
							 WHERE Id =".$id);
				
			}else{
				$wpdb->query("UPDATE dbo.sa_agendamentos_horarios
							   SET UsuarioAgendado = 0
							      ,IdStatusAgendamento = NULL
							      ,IdStatusProva = NULL
							      ,Compareceu = NULL
							      ,Cancelado = NULL
							      ,IdProva = NULL
							      ,DataRealizacaoAgendamento = NULL
							 WHERE Id =".$id);
			}	


			echo json_encode(array('sucesso' => true , 'mensagem' => 'Agendamento Cancelado com sucesso !' ));
		}else{
			echo json_encode(array('sucesso' => false , 'mensagem' => 'Erro ao cancelar agendamento' ));
		}




	}
?>