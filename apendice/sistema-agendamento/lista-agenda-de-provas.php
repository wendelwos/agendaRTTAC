<?php

require_once('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

 $mes = array('Janeiro', 'Fevereiro', 'Mar&ccedil;o', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro');

if(isset($_REQUEST['un'])){

?>

<table class="table-agenda" >
	        <thead>
	           <tr>
	              <th style="width: 15%;">Unidade</th>
	              <th style="width: 15%;">Mês</th>
	              <th style="width: 13%;">Sala</th>
	              <th style="width: 33%;"></th>
	              <th>Ações</th>
	           </tr>
	        </thead>
	        <tbody>

	        	<?php
	        		$qry = $wpdb->get_results("SELECT 
        										ag.Id
										       ,IdSala
										      ,sala.Nome Sala
											  ,un.Nome Unidade
										      ,Ano
										      ,Mes
										      ,ag.QuantidadeComputadores
										  FROM dbo.sa_agendamentos ag
										  LEFT JOIN sa_agendamentos_salas sala ON sala.Id = ag.IdSala
										  INNER JOIN $sigop_prefix.dbo.Unidade un ON un.IdUnidade = ag.IdUnidade
										  WHERE un.IdUnidade =".$_REQUEST['un']."
										  ORDER BY 5 DESC, 6 DESC");

				 		foreach($qry as $key => $reg) {

				 			$horariosDisponiveis = $wpdb->get_var("SELECT 
				 				COUNT(*) HorariosDisponiveis								
								FROM dbo.sa_agendamentos_horarios agh 
                                INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
                                WHERE agh.IdProva IS NULL  
								AND (Cancelado IS NULL OR Cancelado = 0 )AND IdAgendamento=".$reg->Id
							);

				 			$agendamentosRealizados = $wpdb->get_var("SELECT 
				 				COUNT(*) AgendamentosRealizados								
								FROM dbo.sa_agendamentos_horarios agh 
                                INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
                                WHERE agh.IdProva IS NOT NULL  
								AND (Cancelado IS NULL OR Cancelado = 0 )
								--AND UsuarioAgendado > 0 
								AND IdAgendamento=".$reg->Id
							);


				 			$disponibilidade = $horariosDisponiveis - $agendamentosRealizados;

				 			echo '
					 			<tr>
					              <td>		
					              	'.$reg->Unidade.'										
					              </td>
					              <td>
				     				'.$mes[$reg->Mes - 1].' de '.$reg->Ano.'
					              </td>
					              <td>
					                 '.$reg->Sala.'						
					              </td>
					              <td>	
					              	<table class="table table-striped table-bordered table-hover" style=" font-size:11px;">
				                        <tbody>
				                        	<tr>
				                        		<td>Computadores</td>
				                        		<td>'.$reg->QuantidadeComputadores.'</td>
				                        	</tr>
				                        	<tr>
				                        		<td>Horários&nbsp;Disponíveis</td>
				                        		<td>'.$horariosDisponiveis.'</td>
				                        	</tr>
				                        	<tr>
				                        		<td>Agendamentos&nbsp;Realizados</td>
				                        		<td>'.$agendamentosRealizados.'</td>
				                        	</tr>
				                        	<tr>
				                        		<td>Disponibilidade</td>
				                        		<td>'.$disponibilidade.'</td>
				                        	</tr>
				                    </tbody>
				                </table>				
					              </td>
					              <td>
					                 <a href="#" class="agendar-candidato">Agendar Candidato</a><br>
					                 <a href="#" data-id="'.md5($reg->Id).'" class="excluir-agenda">Excluir</a><br>
					                 ';
					                 if($agendamentosRealizados > 0){
					                 	echo '<a href="/meu-ambiente/candidatos-agendados?id='.$reg->Id.'">Visualizar</a><br>';
					                 	echo '<a href="/wp-content/themes/boxshop/sistema-agendamento/lista-presenca-candidatos-agendados.php?id='.$reg->Id.'&hoje" target="_blank">Lista Presença Hoje</a><br>';
					                 	echo '<a href="/wp-content/themes/boxshop/sistema-agendamento/lista-presenca-candidatos-agendados.php?id='.$reg->Id.'" target="_blank">Lista Presença Mês</a>';
					                 }
					              echo '</td>
					           		</tr>';
				 		}
	        	?>

	           
	        </tbody>
	     </table>

 <?php
}
?>