<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST["unidade"])){

	$unidade = limpaDados($_REQUEST["unidade"]);

	$strEndereco = '';

	$qry = $wpdb->get_results("SELECT 
								 ENDE.Logradouro,
								 ENDE.Complemento,
								 ENDE.CEP,
								 ENDE.Bairro,
								 ENDE.Telefone1
							FROM $sigop_prefix.dbo.Unidade un
							INNER JOIN $sigop_prefix.dbo.Endereco ENDE ON ENDE.IdEndereco = un.IdEndereco
							WHERE un.Ativo = 1 AND un.IdUnidade = ".$unidade."
						");

	foreach($qry as $key => $reg) {
		$strEndereco .='<label><b>Endereço da Unidade:</b></br>'.$reg->Logradouro.' '.$reg->Complemento.' '.$reg->CEP.' '.$reg->Bairro.'</label>';
	}	

	echo json_encode(array('html' => $strEndereco),JSON_FORCE_OBJECT);

}

?>