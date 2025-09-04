<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['ia']) && isset($_REQUEST['pv'])){

	$cntExists = $wpdb->get_var("
		SELECT COUNT(*) 
		FROM dbo.sa_agendamentos_horarios
		WHERE IdStatusProva <> 1 AND IdProva=".$_REQUEST['pv']." AND UsuarioAgendado =".get_current_user_id()
	);

	if($cntExists > 0) $wpdb->query("UPDATE dbo.sa_agendamentos_horarios SET DataRealizacaoAgendamento=GETDATE(), UsuarioAgendado=".get_current_user_id().", IdProva=".$_REQUEST['pv']." WHERE Id=".$_REQUEST['ia']);
	else echo 0;

}

?>