<?php
/* Template Name: Candidatos Agendados */
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $boxshop_page_datas, $boxshop_theme_options,$wpdb;
get_header();

$extra_class = "";

$page_column_class = boxshop_page_layout_columns_class($boxshop_page_datas['ts_page_layout']);

$show_breadcrumb = ( !is_home() && !is_front_page() && isset($boxshop_page_datas['ts_show_breadcrumb']) && absint($boxshop_page_datas['ts_show_breadcrumb']) == 1 );
$show_page_title = ( !is_home() && !is_front_page() && absint($boxshop_page_datas['ts_show_page_title']) == 1 );

if( function_exists('is_bbpress') && is_bbpress() ){
   $show_page_title = true;
   $show_breadcrumb = true;
}

if( ($show_breadcrumb || $show_page_title) && isset($boxshop_theme_options['ts_breadcrumb_layout']) ){
   $extra_class = 'show_breadcrumb_'.$boxshop_theme_options['ts_breadcrumb_layout'];
}

boxshop_breadcrumbs_title($show_breadcrumb, $show_page_title, get_the_title());

if(isset($_REQUEST['id'])){
	$idAgenda = limpaDados($_REQUEST['id']);
}else{
	return;
}

?>


<style type="text/css">
	.table-agenda tr td{
		vertical-align: top;
		width: 10%;
	}

	.swal2-container{
		z-index: 99999 !important;
		font-size: 1.425em !important;
	}

</style>

<link rel="stylesheet" href="/wp-content/themes/boxshop/js/bootstrap/css/bootstrap.min.css">
<!-- Page slider -->
<?php if( $boxshop_page_datas['ts_page_slider'] && $boxshop_page_datas['ts_page_slider_position'] == 'before_main_content' ): ?>
<div class="top-slideshow">
	<div class="top-slideshow-wrapper">
		<?php boxshop_show_page_slider(); ?>
	</div>
</div>
<?php endif; ?>

<div class="page-container <?php echo esc_attr($extra_class) ?>">
	<!-- Left Sidebar -->
	<?php if( $page_column_class['left_sidebar'] ): ?>
		<aside id="left-sidebar" class="ts-sidebar <?php echo esc_attr($page_column_class['left_sidebar_class']); ?>">
		<?php

			require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/menuEsquerdo.php');
			
		?>	
		</aside>
	<?php endif; ?>		
	
	<!-- Main Content -->
	<div id="main-content" class="<?php echo esc_attr($page_column_class['main_class']); ?>">	
		<div id="primary" class="site-content">
			<table class="table-agenda" >
	        <thead>
	           <tr>
	              <th style="width: 15%;">Prova</th>
	              <th>Data / Horário</th>
	              <th>Sala</th>
	              <th>Candidato</th>
	              <th>Status do Agendamento</th>
	              <th>Ações</th>
	           </tr>
	        </thead>
	        <tbody> 
	        	<?php 

	        		$qry = $wpdb->get_results("SELECT  	agh.Id,
	        											pro.Nome Prova,
														CONVERT(varchar, agh.DataReal ,3) Data,
														CONVERT(VARCHAR(5),agh.HoraReal,108)  Horario,
														us.display_name Candidato,
														agest.Nome StatusAgendamento,
														sl.Nome Sala
												FROM dbo.sa_agendamentos_horarios agh
												INNER JOIN dbo.sa_agendamentos_provas pro ON pro.Id = agh.IdProva
												LEFT JOIN dbo.sa_agendamentos_status agest ON agest.Id = agh.IdStatusAgendamento
												LEFT JOIN wp_users us ON us.ID = agh.UsuarioAgendado
												LEFT JOIN dbo.sa_agendamentos age ON age.Id = agh.IdAgendamento
												LEFT JOIN dbo.sa_agendamentos_salas sl ON sl.Id = age.IdSala
												WHERE IdAgendamento = ".$idAgenda." AND (Cancelado IS NULL OR Cancelado = 0)
												AND IdStatusAgendamento IS NOT NULL");

			 		foreach($qry as $key => $reg) {
			 			echo '<tr>
					              <td>	
					              	'.$reg->Prova.'									
					              </td>
					              <td>	
					              	'.$reg->Data.' </br> '.$reg->Horario.' 									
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
					              
					              <td>
					                 <a href="#" data-id="'.$reg->Id.'" class="cancelar-agendamento">Cancelar</a><br>
					              </td>
					           </tr>';
			 		}

	        	?> 	           
	        </tbody>
	     </table>

	     <!--Modal-->
		<div id="modal-cancelar-agendamento" class="modal fade" data-backdrop="static" role="dialog" style="z-index: 99999;top:0%;">
		 
		</div>


		</div>	
	</div>
</div>

<script src="/wp-content/themes/boxshop/js/jquery.min.js" ></script>
<script type="text/javascript" src='/wp-content/themes/boxshop/js/jquery.maskplugin.min.js'></script>
<script type="text/javascript" src="/wp-content/themes/boxshop/js/jquery.validate.min.js"></script>
<script src="/wp-content/themes/boxshop/js/bootstrap/js/bootstrap.min.js" ></script>   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="/wp-content/themes/boxshop/sistema-agendamento/js/candidatos-agendados.js"></script>

<?php echo '<script>alerta = "'.$alerta.'";</script>'; ?>
<?php get_footer(); ?>