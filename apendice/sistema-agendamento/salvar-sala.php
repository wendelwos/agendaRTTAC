<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['sala']) && isset($_REQUEST['quantidade']) && isset($_REQUEST['unidade']) && empty($_REQUEST['id'])){


	$wpdb->query("INSERT INTO dbo.sa_agendamentos_salas
           (Nome
           ,QuantidadeComputadores
           ,Unidade)
     VALUES
           ('".$_REQUEST['sala']."'
           ,".$_REQUEST['quantidade']."
           ,".$_REQUEST['unidade'].")");

	$objeto = array("sucesso" => true,"mensagem" => 'Sala cadastrada com sucesso' ); 
    echo json_encode($objeto,JSON_FORCE_OBJECT);
}
else if(isset($_REQUEST['sala']) && isset($_REQUEST['quantidade']) && isset($_REQUEST['unidade']) && !empty($_REQUEST['id'])){

	$wpdb->query("UPDATE 
				dbo.sa_agendamentos_salas SET 
						Nome='".$_REQUEST['sala']."',     
						QuantidadeComputadores = '".$_REQUEST['quantidade']."',
			            Unidade = '".$_REQUEST['unidade']."'
			     WHERE Id =".$_REQUEST['id']);

	$objeto = array("sucesso" => true,"mensagem" => 'Sala alterada com sucesso' ); 
    echo json_encode($objeto,JSON_FORCE_OBJECT);
}



?>