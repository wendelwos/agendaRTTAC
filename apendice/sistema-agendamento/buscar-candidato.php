<?php
require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

if(get_current_user_id() == 0 || current_user_can('administrator')){
	header("Location: /");
}

global $wpdb;

if(isset($_REQUEST['cpf']) && isset($_REQUEST['prova'])){

	$intProva = 0;
	if($_REQUEST['prova'] == 17) $intProva = 30;
	else $intProva = 34;

	$arr;
	$qry = $wpdb->get_results("SELECT top 1 
								ID,
								display_name 
								FROM wp_users
								WHERE user_login = '".$_REQUEST['cpf']."'");

	foreach($qry as $key => $reg) {
		$provas = $wpdb->get_var("
				SELECT	(
					SELECT TOP 1 dateadd(S, timemodified, '1970-01-01')
		      	FROM dbo.mdl_course_modules_completion cmc
					JOIN dbo.mdl_course_modules cm ON cm.id = cmc.coursemoduleid
		      	WHERE cm.module=7 AND cmc.completionstate=1 AND cmc.userid=(CASE WHEN ISNUMERIC(wm.user_md_user) = 1 THEN wm.user_md_user ELSE 0 END) AND cm.course=ep.Moodle
		      	ORDER BY timemodified DESC
				) Conclusao
				FROM dbo.sa_matricula ep
				JOIN dbo.vw_wp_user_x_md_user wm ON wm.user_wordpress = ep.IdUsuario
				WHERE ep.Moodle=".$intProva." AND ep.IdUsuario=".$reg->ID."
		");

		// if($provas > 0){
			$arr = array('sucesso'=> true,'dados'=> array('id' => $reg->ID, 'nome' => $reg->display_name));
		// }else{
		// 	$arr = array('sucesso'=> false,'mensagem'=> 'O usuário deve ter concluído o curso para agendar a prova' );
		// }

	}

	echo json_encode($arr,JSON_FORCE_OBJECT);


}



?>