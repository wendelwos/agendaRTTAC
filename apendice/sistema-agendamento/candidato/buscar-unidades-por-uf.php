<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST["uf"])){

	$uf = limpaDados($_REQUEST["uf"]);

	$strUnidade = '<option value="0">Selecione a unidade</option>';

	$qry = $wpdb->get_results("SELECT 
								un.IdUnidade,
								un.Nome
							FROM $sigop_prefix.dbo.Unidade un
							INNER JOIN $sigop_prefix.dbo.Endereco ENDE ON ENDE.IdEndereco = un.IdEndereco
							WHERE un.Ativo = 1 
							-- AND ENDE.UF = '".$uf."'
							ORDER BY Nome");

	foreach($qry as $key => $reg) {
		$strUnidade .= '<option value="'.$reg->IdUnidade.'" >'.$reg->Nome.'</option>';
	}	

	echo json_encode(array('html' => $strUnidade),JSON_FORCE_OBJECT);

}

?>