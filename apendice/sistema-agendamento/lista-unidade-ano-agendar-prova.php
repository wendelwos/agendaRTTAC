<?php

require_once('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['un'])){

	$intTotal = 0;

	$qry = $wpdb->get_results(" SELECT DISTINCT a.Ano FROM dbo.sa_agendamentos a
		WHERE (SELECT COUNT(*) FROM dbo.sa_agendamentos_horarios WHERE UsuarioAgendado=0 AND IdAgendamento=a.Id) > 0
			 AND a.IdUnidade=".$_REQUEST['un']."
	");
	foreach($qry as $key => $reg) {
		if($intTotal == 0) echo '<option value="">Selecione um Ano</option>';
		echo '<option value="'.$reg->Ano.'" >'.$reg->Ano.'</option>';
		$intTotal++;
	}

}

?>