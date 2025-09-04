<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
global $wpdb;

$prova = $_GET['prova'];
$unidade = $_GET['unidade'];

// $sql = "
//     SELECT DISTINCT DATE(DataHora) as data
//     FROM sa_agendamentos_disponiveis
//     WHERE IdProva = %d AND IdUnidade = %d
// ";

$sql = "
    SELECT DISTINCT DataReal
	FROM dbo.sa_agendamentos_horarios agh 
    INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
    WHERE agh.IdProva IS NULL  
    AND (Cancelado IS NULL OR Cancelado = 0 )
    AND ag.IdUnidade = %d
";

$datas = $wpdb->get_col($wpdb->prepare($sql, $unidade));

echo json_encode($datas);