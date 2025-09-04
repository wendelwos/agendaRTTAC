<?php
/* Template Name: Agendar Prova*/

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<!-- Page slider -->
<?php if( $boxshop_page_datas['ts_page_slider'] && $boxshop_page_datas['ts_page_slider_position'] == 'before_main_content' ): ?>
<div class="top-slideshow">
	<div class="top-slideshow-wrapper">
		<?php boxshop_show_page_slider(); ?>
	</div>
</div>
<?php endif; ?>
<link href="/wp-content/themes/boxshop/css/select2.min.css" rel="stylesheet" />
<div class="page-container <?php echo esc_attr($extra_class) ?>">

<?php
	if(get_current_user_id() == 0 || current_user_can('administrator')){
		echo 'É necessário acessar sua conta para realizar um agendamento de prova.';
	}
	else{
?>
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
	              <th>Status Agendamento</th>
	              <th>Status Prova</th>
	              <th>Compareceu</th>
	              <th>Cancelado</th>
	              <th>Data Agendamento</th>
	           </tr>
	        </thead>
	        <tbody> 
	        	<?php 

	        		$qry = $wpdb->get_results("
						SELECT apv.Nome, ah.DataReal, ah.HoraReal, ah.IdStatusAgendamento, ah.IdStatusProva, ah.Compareceu, ah.Cancelado, ah.DataRealizacaoAgendamento
						FROM dbo.sa_agendamentos_horarios ah
						JOIN dbo.sa_agendamentos_provas apv ON apv.Id = ah.IdProva
						LEFT JOIN dbo.sa_agendamentos_status sa ON sa.Id = ah.IdStatusAgendamento
						LEFT JOIN dbo.sa_agendamentos_statusprova ap ON ap.Id = ah.IdStatusProva
						WHERE UsuarioAgendado=".get_current_user_id()."
						ORDER BY apv.Nome, ah.DataReal, ah.HoraReal
	        		");

			 		foreach($qry as $key => $reg) {
			 			echo '<tr>
					              <td>	
					              	'.$reg->Nome.'									
					              </td>
					              <td>	
					              	'.date('d/m/Y',strtotime($reg->DataReal)).' </br> '.date('H:i',strtotime($reg->HoraReal)).' 									
					              </td>
					              <td>	
					              	'.$reg->IdStatusAgendamento.'									
					              </td>
					              <td>	
					              	'.$reg->IdStatusProva.'									
					              </td>
					              <td>	
					              	'.$reg->Compareceu.'									
					              </td>
					              <td>	
					              	'.$reg->Cancelado.'									
					              </td>
					              <td>	
					              	'.date('d/m/Y H:i',strtotime($reg->DataRealizacaoAgendamento)).'									
					              </td>
					           </tr>';
			 		}

	        	?> 	           
	        </tbody>
	     </table>

	    <form id="formAgendamento">
	        <div class="mb-3">
	            <label for="prova" class="form-label">Prova:</label>
	            <select id="prova" style="max-width: 70%;" class="form-select" required></select>
	        </div><br>
	        <div class="mb-3">
	            <label for="unidade" class="form-label">Unidade:</label>
	            <select id="unidade" style="max-width: 70%;" class="form-select" required></select>
	        </div><br>
	        <div class="mb-3">
	            <label for="data" class="form-label">Data:</label>
	            <input type="text" id="data"  style="max-width: 70%;" class="form-control" required placeholder="Selecione uma data" readonly>
	        </div><br>
	        <div class="mb-3">
	            <label for="horario" class="form-label">Horário:</label>
	            <select id="horario" style="max-width: 70%;" class="form-select" required>
	                <option value="">Selecione a data primeiro</option>
	            </select>
	        </div><br>
	        <button type="submit" class="btn btn-primary">Confirmar Agendamento</button>
	    </form>
    <div id="mensagem" class="mt-4"></div>
</div>

		</div>

	</div>
</div>


<!--Modal-->
<div id="modal-agendar-candidato-agora" class="modal fade" data-backdrop="static" role="dialog" style="z-index: 99999;top:0%;">
 
</div>

<!--Modal-->
<div id="modal-agendar-candidato" class="modal fade" data-backdrop="static" role="dialog" style="z-index: 99999;top:0%;">
 
</div>


<script src="/wp-content/themes/boxshop/js/jquery.min.js" ></script>
<script src="/wp-content/themes/boxshop/js/select2.min.js"></script>
<script type="text/javascript" src='/wp-content/themes/boxshop/js/jquery.maskplugin.min.js'></script>
<script type="text/javascript" src="/wp-content/themes/boxshop/js/jquery.validate.min.js"></script>
<script src="/wp-content/themes/boxshop/js/bootstrap/js/bootstrap.min.js" ></script>   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="/wp-content/themes/boxshop/sistema-agendamento/js/agendar-prova.js"></script>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="/wp-content/themes/boxshop/sistema-agendamento/candidato/js/agendar-prova-aluno.js"></script>

<script>
    $(document).ready(function() {
        $('#unidade').select2(); 
    });
</script> 


		<?php
			}
		?>
<?php echo '<script>alerta = "'.$alerta.'";</script>'; ?>
<?php get_footer(); ?>