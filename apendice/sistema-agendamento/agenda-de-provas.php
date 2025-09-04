<?php
/* Template Name: Agenda de provas*/

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $boxshop_page_datas, $boxshop_theme_options,$wpdb;
get_header();

	$intProvasANTT = $wpdb->get_var("
		SELECT COUNT(*)
		FROM sa_usuario_ambiente
		WHERE IdAmbiente=17 AND IdUsuario=".get_current_user_id()."
	");
	if(!$booDEX && $intProvasANTT == 0) header("Location: /");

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

			<form name="formDetalhesCobranca" method="post" >
                 
				<p class="form-row form-row-first validate-required" >
					<label class="control-label w-cadastro" for="unidade">UNIDADE:</label>
					 <select style="max-width: 50%;" name="unidade">
					 	<option value="" selected="selected">SELECIONE</option> 
					 	<?php

					 		$booDEX = $wpdb->get_var("
								SELECT IdUsuarioAmbiente
								FROM sa_usuario_ambiente
								WHERE IdAmbiente=11 AND IdUsuario=".get_current_user_id()."
							");

							if(!$booDEX){
								$idUnidade = $wpdb->get_var("
									SELECT us.Unidade FROM sa_usuario us
									INNER JOIN [dbo].[vw_wp_user_x_sa_usuario] wpus ON wpus.user_sa_usuario = us.IdUsuario
									INNER JOIN wp_users wps ON wps.ID = wpus.user_wordpress
									WHERE wps.ID =".get_current_user_id());

								$qry = $wpdb->get_results("SELECT
					 									IdUnidade,
					 									Nome
													FROM $sigop_prefix.dbo.Unidade
													WHERE Ativo = 1 
													AND IdUnidade = ".$idUnidade."
													ORDER BY Nome
													 ");

						 		foreach($qry as $key => $reg) {
					 				echo '<option value="'.$reg->IdUnidade.'" selected>'.$reg->Nome.'</option>';
						 		}


							}else{

								$qry = $wpdb->get_results("SELECT 
					 									IdUnidade,
					 									Nome
													FROM $sigop_prefix.dbo.Unidade
													WHERE Ativo = 1
													ORDER BY Nome");

						 		foreach($qry as $key => $reg) {
					 				echo '<option value="'.$reg->IdUnidade.'" >'.$reg->Nome.'</option>';
						 		}
							}					 		
					 	?>
					 </select>

					 <a href="" id="agendar-agora" style="margin-left: 10px;">Agendar Candidato Agora</a>
				</p>
			
            </form>

		</div>

		<div id="lista-agenda-de-provas">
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
<script type="text/javascript" src='/wp-content/themes/boxshop/js/jquery.maskplugin.min.js'></script>
<script type="text/javascript" src="/wp-content/themes/boxshop/js/jquery.validate.min.js"></script>
<script src="/wp-content/themes/boxshop/js/bootstrap/js/bootstrap.min.js" ></script>   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="/wp-content/themes/boxshop/sistema-agendamento/js/agenda-de-provas.js"></script>

<?php echo '<script>alerta = "'.$alerta.'";</script>'; ?>
<?php get_footer(); ?>