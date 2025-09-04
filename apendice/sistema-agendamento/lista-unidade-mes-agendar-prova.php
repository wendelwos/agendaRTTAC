<?php

require_once('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['an'])){

	$intTotal = 0;

	$qry = $wpdb->get_results("
		SELECT MONTH(ah.DataReal) mes FROM dbo.sa_agendamentos_horarios ah
		WHERE (SELECT COUNT(*) FROM dbo.sa_agendamentos_horarios WHERE UsuarioAgendado=0 AND IdAgendamento=ah.IdAgendamento) > 0
			AND YEAR(ah.DataReal)=".$_REQUEST['an']."
		GROUP BY MONTH(ah.DataReal)
		ORDER BY 1
	");
	foreach($qry as $key => $reg) {
		if($intTotal == 0) echo '<option value="">Selecione um Mês</option>';
		echo '<option value="'.$reg->mes.'" >'.$reg->mes.'</option>';
		$intTotal++;
	}

}

?>