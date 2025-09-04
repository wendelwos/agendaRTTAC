<?php

require_once('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['da'])){

	$intTotal = 0;

	$qry = $wpdb->get_results("
		SELECT ah.Id, DAY(ah.DataReal) dia, CONVERT(VARCHAR(5), CAST(ah.HoraReal AS TIME), 108) horario FROM dbo.sa_agendamentos_horarios ah
		WHERE (SELECT COUNT(*) FROM dbo.sa_agendamentos_horarios WHERE UsuarioAgendado=0 AND IdAgendamento=ah.IdAgendamento) > 0
			AND ah.IdProva IS NULL AND MONTH(ah.DataReal)=".$_REQUEST['da']." AND YEAR(ah.DataReal)=".date('Y')." AND ah.DataReal >= GETDATE()
		GROUP BY ah.Id, DAY(ah.DataReal), ah.HoraReal
	");
	foreach($qry as $key => $reg) {
		if($intTotal == 0) echo '<option value="">Selecione um Horário</option>';
		echo '<option value="'.$reg->Id.'">Dia '.$reg->dia.' às '.$reg->horario.'</option>';
		$intTotal++;
	}

}

?>