<?php

/* Template Name: Gerenciar Salas*/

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
	.error{
		color:#f22b2b;
	}
</style>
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

			<form name="formGerenciarSalas" id="formGerenciarSalas" method="post" >
                 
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
				   	<input type="text" name="sala">
				</p>

				<input type="hidden" name="id" >

				<p class="form-row form-row-first validate-required">
				   	<label class="control-label w-cadastro" for="quantidade">QTD. COMPUTADORES</label>
				   	 <select style="max-width: 100%;" name="quantidade">				   	 	
				   	 	<option value="" selected="selected">SELECIONE</option> 
				   	 	<?php
				   	 		for ($i=1; $i <= 100; $i++) { 
				   	 			echo '<option value="'.$i.'">'.$i.'</option>';
				   	 		}
				   	 	?>
				   	 </select>
				</p>
				<div class="c3">					
					<button type="submit" style="margin-top:15px;margin-bottom: 15px;float: right;" class="button alt" >Salvar</button>
				</div>

			
            </form>

		</div>

		<table >
	        <thead>
	           <tr>
	              <th>Sala</th>
	              <th>Qtd. Computadores</th>
	              <th>Ações</th>
	           </tr>
	        </thead>
	        <tbody>

	        	<?php

	        		if($booDEX){
	        			$qry = $wpdb->get_results("SELECT Id
												      ,Nome
												      ,QuantidadeComputadores
												      ,Unidade
												  FROM dbo.sa_agendamentos_salas");
	        		}else{
	        			$qry = $wpdb->get_results("SELECT Id
												      ,Nome
												      ,QuantidadeComputadores
												      ,Unidade
												  FROM dbo.sa_agendamentos_salas WHERE Unidade=".$reg->IdUnidade);
	        		}

	        		

			 		foreach($qry as $key => $reg) {
			 			echo '<tr>
					              <td>		
					              	'.$reg->Nome.'									
					              </td>
					              <td>
				     				'.$reg->QuantidadeComputadores.'			
					              </td>
								  <td>
									<a href="#" 
									class="editar-sala" 
									data-id="' . $reg->Id . '" 
									data-unidade="' . $reg->Unidade . '" 
									data-quantidade="' . $reg->QuantidadeComputadores . '" 
									data-sala="' . $reg->Nome . '">Editar</a> | 

									<a href="#" 
									class="excluir-sala" 
									data-id="' . $reg->Id . '" 
									data-sala="' . $reg->Nome . '">Excluir</a>
								</td>
					           </tr>
							';
			 			}
	        	?>
	           
	        </tbody>
	     </table>

	</div>
</div>


<script src="/wp-content/themes/boxshop/js/jquery.min.js" ></script>
<script type="text/javascript" src='/wp-content/themes/boxshop/js/jquery.maskplugin.min.js'></script>
<script type="text/javascript" src="/wp-content/themes/boxshop/js/jquery.validate.min.js"></script>
<script src="/wp-content/themes/boxshop/js/bootstrap/js/bootstrap.min.js" ></script>   
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@9"></script>
<script src="/wp-content/themes/boxshop/sistema-agendamento/js/gerenciar-salas.js"></script>


<?php echo '<script>alerta = "'.$alerta.'";</script>'; ?>
<script type='text/javascript' src='/wp-content/themes/boxshop/js/scripts.js?ver=5.0'></script>
<?php get_footer(); ?>