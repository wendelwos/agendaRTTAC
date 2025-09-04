<?php
/* Template Name: Presença Candidatos Agendados */
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

if(isset($_REQUEST['id'])){
	$idAgenda = limpaDados($_REQUEST['id']);
}else{
	return;
}

	echo '
			<style>
			    .tabela-presenca {
			        width: 100%;
			        border-collapse: collapse;
			        font-family: Arial, sans-serif;
			        font-size: 14px;
			    }

			    .tabela-presenca th, .tabela-presenca td {
			        border: 1px solid #000;
			        padding: 8px 12px;
			        text-align: left;
			    }

			    .tabela-presenca thead {
			        background-color: #f2f2f2;
			    }

			    .tabela-presenca th {
			        font-weight: bold;
			        text-align: center;
			    }

			    .tabela-presenca td.assinatura {
			        height: 40px;
			    }
			</style>

			<table class="tabela-presenca">
	        <thead>
	           <tr>
	              <th>Prova</th>
	              <th>Data/Horário</th>
	              <th>Sala</th>
	              <th>Candidato</th>
	              <th>Status do Agendamento</th>
	              <th>Assinatura</th>
	           </tr>
	        </thead>
	        <tbody> 
	';

					$strWhere = '';
					if(isset($_REQUEST['hoje'])) $strWhere = " AND agh.DataReal = '".date('Y-m-d')."'";

	        		$qry = $wpdb->get_results("
        				SELECT  	agh.Id,
									pro.Nome Prova,
								CONVERT(varchar, agh.DataReal ,3) Data,
								CONVERT(VARCHAR(5),agh.HoraReal,108)  Horario,
								us.display_name Candidato,
								agest.Nome StatusAgendamento,
								sl.Nome Sala
						FROM dbo.sa_agendamentos_horarios agh
						INNER JOIN dbo.sa_agendamentos_provas pro ON pro.Id = agh.IdProva
						LEFT JOIN dbo.sa_agendamentos_status agest ON agest.Id = agh.IdStatusAgendamento
						INNER JOIN wp_users us ON us.ID = agh.UsuarioAgendado
						INNER JOIN dbo.sa_agendamentos age ON age.Id = agh.IdAgendamento
						INNER JOIN dbo.sa_agendamentos_salas sl ON sl.Id = age.IdSala
						WHERE IdAgendamento = ".$idAgenda." AND (Cancelado IS NULL OR Cancelado = 0) ".$strWhere."
						ORDER BY pro.Nome, agh.DataReal, agh.HoraReal, us.display_name
					");

			 		foreach($qry as $key => $reg) {
			 			if(is_null($reg->StatusAgendamento)) $reg->StatusAgendamento = 'Em aberto';
			 			echo '<tr>
					              <td>	
					              	'.$reg->Prova.'									
					              </td>
					              <td>	
					              	'.$reg->Data.'&nbsp;'.$reg->Horario.' 									
					              </td>
					              <td>	
					              	'.$reg->Sala.'									
					              </td>
					              <td>	
					              	'.$reg->Candidato.'									
					              </td>
					              <td>	
					              	'.$reg->StatusAgendamento.'									
					              </td>
					              <td class="assinatura">_________________________</td>
					           </tr>';
			 		}
	echo '           
	        </tbody>
	     </table>
	';