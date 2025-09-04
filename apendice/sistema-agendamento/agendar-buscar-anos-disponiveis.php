<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST["un"])){

	$unidade = limpaDados($_REQUEST["un"]);

	$strAnos = '<option value="0">Selecione um ano</option>';

	$qry = $wpdb->get_results("SELECT YEAR(DataReal) Ano
								FROM dbo.sa_agendamentos_horarios agh 
								INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
								WHERE UsuarioAgendado = 0 AND ag.IdUnidade=".$unidade ."
								group by YEAR(DataReal)");

	foreach($qry as $key => $reg) {
		$strAnos .= '<option value="'.$reg->Ano.'" >'.$reg->Ano.'</option>';
	}	

	echo json_encode(array('html' => $strAnos),JSON_FORCE_OBJECT);

}

?>