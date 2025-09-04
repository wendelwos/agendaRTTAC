<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST["un"]) && isset($_REQUEST["ano"]) && isset($_REQUEST['mes']) && isset($_REQUEST['dia'])){

	$unidade = limpaDados($_REQUEST["un"]);
	$ano     = limpaDados($_REQUEST["ano"]);
	$mes     = limpaDados($_REQUEST["mes"]);
	$dia     = limpaDados($_REQUEST["dia"]);

	$strHorarios = '<option value="">Selecione o horário</option>';

	$qry = $wpdb->get_results("

	/*	WITH horariosDisponiveis AS (SELECT agh.*,ROW_NUMBER() OVER(PARTITION BY agh.HoraReal ORDER BY agh.Id DESC) AS RN
			FROM dbo.sa_agendamentos_horarios agh 
			INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
			WHERE agh.IdProva IS NULL 
			AND (Cancelado IS NULL OR Cancelado = 0 ) 
			AND ag.IdUnidade=".$unidade." 
			AND DataReal = '".$ano."-".$mes."-".$dia."'	
		)

		SELECT Id,CONVERT(VARCHAR(5),HoraReal,108) HoraReal FROM horariosDisponiveis
		WHERE RN = 1
		GROUP BY Id,HoraReal
	*/
	
		SELECT 
			MIN(agh.Id) AS Id,
			CONVERT(VARCHAR(5), agh.HoraReal, 108) AS HoraReal
		FROM dbo.sa_agendamentos_horarios agh
		INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
		WHERE 
			ag.IdUnidade = $unidade
			AND agh.DataReal = '$ano-$mes-$dia'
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

");

	foreach($qry as $key => $reg) {
		$strHorarios .= '<option value="'.$reg->Id.'" >'.$reg->HoraReal.'</option>';
	}	

	echo json_encode(array('html' => $strHorarios),JSON_FORCE_OBJECT);

}

?>