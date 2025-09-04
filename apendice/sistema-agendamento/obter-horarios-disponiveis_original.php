<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');
global $wpdb;

$prova = $_GET['prova'];
$unidade = $_GET['unidade'];
$data = $_GET['data'];

// $sql = "
//     SELECT TIME_FORMAT(DataHora, '%H:%i') as horario
//     FROM sa_agendamentos_disponiveis
//     WHERE IdProva = %d AND IdUnidade = %d AND DATE(DataHora) = %s
//       AND DataHora NOT IN (
//         SELECT DataHora FROM sa_agendamentos
//         WHERE IdProva = %d AND IdUnidade = %d AND DATE(DataHora) = %s AND Status = 'pendente'
//       )
// ";

$sql = "
        	SELECT 
			CONVERT(VARCHAR(5), agh.HoraReal, 108) AS HoraReal
		FROM dbo.sa_agendamentos_horarios agh
		INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
		WHERE 
			ag.IdUnidade = %d 
			AND agh.DataReal = %s
			AND agh.IdProva IS NULL
			AND (agh.UsuarioAgendado IS NULL OR agh.UsuarioAgendado = 0)
			AND NOT EXISTS (
				SELECT 1 
				FROM dbo.sa_agendamentos_horarios ocupados
				WHERE 
					ocupados.DataReal = agh.DataReal
					AND ocupados.HoraReal = agh.HoraReal
					AND ocupados.IdProva IS NOT NULL
					AND (ocupados.Cancelado IS NULL OR ocupados.Cancelado = 0)
			)
		GROUP BY agh.HoraReal
		ORDER BY HoraReal
";

$horarios = $wpdb->get_col($wpdb->prepare($sql, $unidade, $data));
// $horarios = $wpdb->get_col($wpdb->prepare($sql, $prova, $unidade, $data, $prova, $unidade, $data));

echo json_encode($horarios);