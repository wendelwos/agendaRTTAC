<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
global $wpdb;

$results = $wpdb->get_results("SELECT Id, Nome FROM sa_agendamentos_provas WHERE Id IN (17,18)", ARRAY_A);
echo json_encode($results);
?>