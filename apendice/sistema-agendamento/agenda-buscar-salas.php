<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;


if(isset($_REQUEST['un'])){
		$itens = '';
 		$qry = $wpdb->get_results("SELECT 
 				Id
		      ,Nome
		      ,QuantidadeComputadores
		      ,Unidade
		  FROM dbo.sa_agendamentos_salas 
		  WHERE Unidade=".$_REQUEST['un']);

 		foreach($qry as $key => $reg) {
				$itens.='<option data-quantidade-computadores="'.$reg->QuantidadeComputadores.'" value="'.$reg->Id.'" >'.$reg->Nome.'</option>';
 		}

 		echo json_encode(array('html' => $itens ),JSON_FORCE_OBJECT );
}


?>