<?php
require_once 'init.php';

$ini = AdiantiApplicationConfig::get();
$theme  = $ini['general']['theme'];
new TSession;

// Verificar se usuário está logado
$usuario_nome = TSession::getValue('usuario_nome');
if (!$usuario_nome && !isset($_REQUEST['class'])) {
    $_REQUEST['class'] = 'LoginForm';
} elseif (!$usuario_nome && $_REQUEST['class'] != 'LoginForm') {
    $_REQUEST['class'] = 'LoginForm';
}

if (isset($_REQUEST['template']) AND $_REQUEST['template'] == 'iframe')
{
	$content = file_get_contents("app/templates/{$theme}/iframe.html");
}
else
{
	$content  = file_get_contents("app/templates/{$theme}/layout.html");
}

$menu_string = '';
if ($usuario_nome) {
    $menu_string = AdiantiMenuBuilder::parse('menu.xml', $theme);
}
$content     = ApplicationTranslator::translateTemplate($content);
$content     = str_replace('{LIBRARIES}', file_get_contents("app/templates/{$theme}/libraries.html"), $content);
$content     = str_replace('{class}', isset($_REQUEST['class']) ? $_REQUEST['class'] : '', $content);
$content     = str_replace('{template}', $theme, $content);
$content     = str_replace('{MENU}', $menu_string, $content);
$content     = str_replace('{MENUTOP}', AdiantiMenuBuilder::parseNavBar('menu-top-public.xml', $theme), $content);
$content     = str_replace('{MENUBOTTOM}', AdiantiMenuBuilder::parseNavBar('menu-bottom-public.xml', $theme), $content);
$content     = str_replace('{lang}', $ini['general']['language'], $content);
$content     = str_replace('{title}', $ini['general']['title'] ?? '', $content);
$content     = str_replace('{template_options}',  json_encode($ini['template'] ?? []), $content);
$content     = str_replace('{adianti_options}',  json_encode($ini['general']), $content);

// Adicionar info do usuário no topo
$user_info = '';
if ($usuario_nome) {
    $user_info = '<div style="position: fixed; top: 10px; right: 10px; background: #fff; padding: 8px 12px; border-radius: 4px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); z-index: 1000; font-size: 12px;">
        <strong>' . $usuario_nome . '</strong> | 
        <a href="index.php?class=LogoutForm" style="color: #d9534f; text-decoration: none;">Sair</a>
    </div>';
}
$content = str_replace('</body>', $user_info . '</body>', $content);

$css         = TPage::getLoadedCSS();
$js          = TPage::getLoadedJS();
$content     = str_replace('{HEAD}', $css.$js, $content);

echo $content;

if (isset($_REQUEST['class']))
{
    $method = isset($_REQUEST['method']) ? $_REQUEST['method'] : NULL;
    AdiantiCoreApplication::loadPage($_REQUEST['class'], $method, $_REQUEST);
}
