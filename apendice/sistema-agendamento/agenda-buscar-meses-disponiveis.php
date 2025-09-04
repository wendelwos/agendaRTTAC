<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
$mes = array('Janeiro', 'Fevereiro', 'Mar&ccedil;o', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST["un"]) && isset($_REQUEST["ano"])){

	$unidade = limpaDados($_REQUEST["un"]);
	$ano     = limpaDados($_REQUEST["ano"]);

	$strMeses = '<option value="0">Selecione um ano</option>';

	$qry = $wpdb->get_results("SELECT MONTH(DataReal) Mes
								FROM dbo.sa_agendamentos_horarios agh 
								INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
								WHERE UsuarioAgendado = 0 AND ag.IdUnidade=".$unidade ." AND YEAR(agh.DataReal) = ".$ano."
								group by MONTH(DataReal)");

	foreach($qry as $key => $reg) {
		$strMeses .= '<option value="'.$reg->Mes.'" >'.$mes[$reg->Mes - 1].'</option>';
	}	

	echo json_encode(array('html' => $strMeses),JSON_FORCE_OBJECT);

}

?>