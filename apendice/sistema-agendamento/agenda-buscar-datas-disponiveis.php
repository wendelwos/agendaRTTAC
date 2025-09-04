<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;
$diapre = array('Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'S&aacute;b');
if(isset($_REQUEST["ano"]) && isset($_REQUEST["mes"])){

	$strFontSize = '14px';
	$strAno = $_REQUEST["ano"];
	$strMes = $_REQUEST["mes"];
	$strTipo = 1;
	$strUnidade = $_REQUEST["uu"];

	echo '<table border="0" style="width:100%;"><tr>';
	for($i=1; $i<=7; $i++){
	    echo '<td><b>'.$diapre[date('w',strtotime($strAno.'-'.$strMes.'-'.$i))].'</b></td>';
	    $intSemana++;
	}
	$intSemana = 7;
	for($i=1; $i<=date('t',strtotime($strAno.'-'.$strMes.'-1')); $i++){

	    if($intSemana == 7){
	        $ttSemana++;
	        $intSemana = 0;
	        echo '</tr><tr height="25">';
	    }


	   $idAgenda =  $wpdb->get_var("SELECT agh.Id
						FROM dbo.sa_agendamentos_horarios agh 
						INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
						WHERE agh.IdProva IS NULL 
						AND (Cancelado IS NULL OR Cancelado = 0 )
						AND ag.IdUnidade=".$strUnidade." AND agh.DataReal='".$strAno.'-'.$strMes.'-'.$i."' ");


	    if($idAgenda > 0){
	    	echo '<td style="text-align:center;"><a href="" class="selecionar-dia" data-dia-selecionado="'.$i.'" ><b>'.$i.'</b></a></td>';
	    }
	    else{
	    	echo '<td style="text-align:center;"><font color="#aaa">'.$i.'</font></td>';
	    }

	    $intSemana++;

	}
echo '</table><br>';
}

?>