<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

 $mes = array('Janeiro', 'Fevereiro', 'Mar&ccedil;o', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro');

if(isset($_REQUEST["ano"]) && isset($_REQUEST["un"])){

	$strMeses = '';
    $strMes = 0;
    $strAno = $_REQUEST["ano"];
    $strUnidade = $_REQUEST["un"];

    $arrMesesCadastradados = [];

    $qry = $wpdb->get_results("SELECT Mes
							FROM dbo.sa_agendamentos
							WHERE Ano = ".$strAno." AND IdUnidade =".$strUnidade);

	foreach($qry as $key => $reg) {
		array_push($arrMesesCadastradados,$reg->Mes);
	}

	if($strAno == date('Y')){$strMes = date('m');}

	$strMeses .= '<option value="0">Selecione um M&ecirc;s</option>';
	for($i=$strMes; $i <= 12; $i++){
		if(!in_array($i,$arrMesesCadastradados)){
	    	$strMeses .='<option value="'.$i.'">'.$mes[$i-1].'</option>';
		}
	}

	echo json_encode(array('html' => $strMeses),JSON_FORCE_OBJECT);

}

?>