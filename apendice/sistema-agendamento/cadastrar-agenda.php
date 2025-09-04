<?php

/* Template Name: Cadastrar Agenda*/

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

<!-- Page slider -->
<?php if( $boxshop_page_datas['ts_page_slider'] && $boxshop_page_datas['ts_page_slider_position'] == 'before_main_content' ): ?>
<div class="top-slideshow">
	<div class="top-slideshow-wrapper">
		<?php boxshop_show_page_slider(); ?>
	</div>
</div>
<?php endif; ?>

<style type="text/css">
	#calendario table td{
		padding: 5px;
	}

	.dia-da-semana{
		display: block;
		text-align: center;
		font-size: 13px;
	    text-transform: uppercase;
	    color: #505050;
	}

	.dia-numero{
		display: block;
		text-align: center;    
		margin-top: 5px;
    	font-size: 34px;
	}

	.caixa-dia{
		padding: 20px !important;
		color: #000;
		background: #f1f1f1;
	}

	.dias-horarios{
		width: 76%;
		padding: 0px 8px;
		margin-left: 0px;
		float: right;

	}

	table tr td input.dias-horarios-d{
		width: 76%;
		padding: 3px 8px;
		margin-left: 0px;
		float: right;
		margin:0;
	}

	table tr td .checkbox-dias-horarios{
		display: inline-block;
    	vertical-align: middle;
    	top:0;
    	cursor: pointer;
	}

	.semana{
		position: absolute;
	    top: 16px;
	    font-size: 26px;
	    left: 97px;
	    width: 250px;
	    text-transform: uppercase;
	    background: none;
	    transform-origin: 0 0;
	    transform: rotate(90deg);
	}

	.proximo-mes{
		padding: 20px !important;
		color: #928c8c;
		font-size: 14px;
		background: #f7f7f7;
		text-align: center;
	}

</style>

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

			<form name="formCadastrarAgenda" id="formCadastrarAgenda" method="post" >
                 
				<p class="form-row form-row-first validate-required" >
					<label class="control-label w-cadastro" for="unidade">UNIDADE:</label>
					 <select style="max-width: 100%;" name="unidade">

					 	<option value="" selected="selected">SELECIONE</option>
					 	<?php

					 		$booDEX = $wpdb->get_var("
								SELECT IdUsuarioAmbiente
								FROM sa_usuario_ambiente
								WHERE IdAmbiente=11 AND IdUsuario=".get_current_user_id()."
							");

							if(get_current_user_id() == 31){
								$booDEX = false;
							}

							if(!$booDEX){
								$idUnidade = $wpdb->get_var("
									SELECT us.Unidade FROM sa_usuario us
									INNER JOIN [dbo].[vw_wp_user_x_sa_usuario] wpus ON wpus.user_sa_usuario = us.IdUsuario
									INNER JOIN wp_users wps ON wps.ID = wpus.user_wordpress
									WHERE wps.ID =".get_current_user_id());

								$qry = $wpdb->get_results("SELECT TOP 1
					 									IdUnidade,
					 									Nome
													FROM $sigop_prefix.dbo.Unidade
													WHERE Ativo = 1 AND IdUnidade = ".$idUnidade);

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
				</p>
			
				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="sala">SALA</label>
				   	 <select style="max-width: 100%;" name="sala">
				   	 	<option value="" selected="selected">SELECIONE</option> 
				   	 </select>
				</p>


				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="quantidade_computadores">QTD. COMPUTADORES</label>
				   	 <select style="max-width: 100%;" name="quantidade_computadores">
				   	 	<option value="" selected="selected">SELECIONE</option> 
				   	 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="anomes">ANO/MÊS</label>
				   	<select style="max-width: 49%;text-transform: uppercase;" name="ano">
				   	 	<option value="" selected="selected">SELECIONE UM ANO</option> 
				   	 </select>
				   	 <select style="max-width: 50%;" name="mes">
				   	 	<option value="" selected="selected">SELECIONE UM MÊS</option> 
				   	 </select>
				</p>

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="unidade">HORÁRIOS SEMANAIS</label>				
				</p>
				<div class="c3">

					<div id="calendario"></div>
					
					<button type="button" id="cadastrar-agenda" style="margin-top:15px;margin-bottom: 15px;float: right;" class="button alt">CADASTRAR AGENDA</button>

				</div>

			
            </form>

		</div>		

	</div>
</div>

<script src="/wp-content/themes/boxshop/js/jquery.min.js" ></script>
<script type="text/javascript" src='/wp-content/themes/boxshop/js/jquery.maskplugin.min.js'></script>
<script type="text/javascript" src="/wp-content/themes/boxshop/js/jquery.validate.min.js"></script>
<script src="/wp-content/themes/boxshop/js/bootstrap/js/bootstrap.min.js" ></script>   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="/wp-content/themes/boxshop/sistema-agendamento/js/cadastrar-agenda.js"></script>

<?php echo '<script>alerta = "'.$alerta.'";</script>'; ?>
<script type='text/javascript' src='/wp-content/themes/boxshop/js/scripts.js?ver=5.0'></script>
<?php get_footer(); ?>