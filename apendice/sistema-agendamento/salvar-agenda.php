<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['unidade']) 
	&& isset($_REQUEST['sala']) 
	&& isset($_REQUEST["quantidade_computadores"])
	&& isset($_REQUEST["ano"])
	&& isset($_REQUEST["mes"])){

		$wpdb->query("INSERT INTO [dbo].[sa_agendamentos]
           ([IdWordpressUserCadastro]
           ,[IdSala]
           ,[IdUnidade]
           ,[IdProva]
           ,[QuantidadeComputadores]
           ,[Ano]
           ,[Mes]
           ,[DataCadastro])
     VALUES
           (".get_current_user_id()."
           ,".$_REQUEST['sala']."
           ,".$_REQUEST['unidade']."
           ,0
           ,".$_REQUEST["quantidade_computadores"]."
           ,".$_REQUEST["ano"]."
           ,".$_REQUEST["mes"]."
           ,GETDATE())");

	$idAgendamento = $wpdb->insert_id;
	$strQtdPc = $_REQUEST["quantidade_computadores"];
	$strSala = limpaDados($_REQUEST['sala']);	
	$strAno = limpaDados($_REQUEST['ano']);
	$strMes = limpaDados($_REQUEST['mes']);
	$strSemanas = limpaDados($_REQUEST['semanas']);
	$strDias = limpaDados($_REQUEST['dias']);
	$strData = $strAno.'-'.$strMes.'-';

	for($h=1; $h<=$strQtdPc; $h++){
        for($i=1; $i<=$strDias; $i++){
            for($j=1; $j<=6; $j++){
                if(isset($_REQUEST['dc_'.$j.'_'.$i])){
                    $strPC = 'PC_'.$h;
                    $strHorario = $_REQUEST['dt_'.$j.'_'.$i];

                    if(strlen($strHorario) == 1){$strHorario = '0'.$_REQUEST['dt_'.$j.'_'.$i].':00';}
                    elseif(strlen($strHorario) == 2){$strHorario = $_REQUEST['dt_'.$j.'_'.$i].':00';}


                    $wpdb->query("INSERT INTO [dbo].[sa_agendamentos_horarios]
					           ([DataCadastro]
					           ,[IdAgendamento]
					           ,[Computador]
					           ,[UsuarioAgendado]
					           ,[DataReal]
					           ,[HoraReal]
					           ,[IdStatusAgendamento]
					           ,[IdStatusProva])
					     VALUES
					           (GETDATE()
					           ,".$idAgendamento."
					           ,'".$strPC."'
					           ,0
					           ,'".$strData.$i."'
					           ,'".$strHorario."'
					       	   ,1,1)");
                
                }
            }
        }
    }

	$objeto = array("sucesso" => true,"mensagem" => 'Agenda cadastrada com sucesso!' ); 
    echo json_encode($objeto,JSON_FORCE_OBJECT);



}

?>