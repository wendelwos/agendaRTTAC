<?php
	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

	global $wpdb;

	if(isset($_REQUEST['id'])){
		$id = limpaDados($_REQUEST['id']);

		$idAgendamento = $wpdb->get_var("SELECT top 1 Id FROM sa_agendamentos WHERE  CONVERT(VARCHAR(32), HashBytes('MD5',CONVERT(varchar, Id)), 2)='".$id."'");


		$wpdb->query('DELETE FROM sa_agendamentos_horarios WHERE UsuarioAgendado=0 AND IdAgendamento='.$idAgendamento);

		$realizados = $wpdb->get_var("SELECT COUNT(*) TOTAL FROM sa_agendamentos_horarios WHERE UsuarioAgendado>0 AND IdAgendamento=".$idAgendamento);

		if($realizados == 0){
			$wpdb->query("DELETE FROM sa_agendamentos WHERE Id=".$idAgendamento);

			$wpdb->query("INSERT INTO sa_log ([Data],[Ip],[Local],[Request],[User],[Url]) VALUES (GETDATE(),'".$_SERVER['REMOTE_ADDR']."','excluiragenda','".$id."',".get_current_user_id().",'".$_SERVER['REQUEST_URI']."')");

			echo json_encode(array('sucesso' => true , 'mensagem' => 'Agenda excluída com sucesso!' ));
		}else{
			echo json_encode(array('sucesso' => true , 'mensagem' => 'Horários excluídos com sucesso!' ));
		}



	}
?>
