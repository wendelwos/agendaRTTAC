<?php
	// Exclui uma sala de agendamento
	require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

	if(get_current_user_id() == 0 || current_user_can('administrator')){
		header("Location: /");
	}

	header('Content-Type: application/json');

	$id = isset($_REQUEST['id']) ? intval($_REQUEST['id']) : 0;

	if ($id > 0) {
		$wpdb->query('DELETE FROM sa_agendamentos_salas WHERE Id='.$id);
		if($wpdb->rows_affected > 0) {
			$wpdb->query("INSERT INTO sa_log ([Data],[Ip],[Local],[Request],[User],[Url]) VALUES (GETDATE(),'".$_SERVER['REMOTE_ADDR']."','excluirsala','".$id."',".get_current_user_id().",'".$_SERVER['REQUEST_URI']."')");
			echo json_encode(['sucesso' => true]);
		} else {
			echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao excluir a sala.']);
		}
	} else {
		echo json_encode(['sucesso' => false, 'mensagem' => 'Sala não encontrada.']);
	}
