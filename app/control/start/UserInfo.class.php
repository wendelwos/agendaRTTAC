<?php

class UserInfo extends TPage
{
    function __construct()
    {
        parent::__construct();
        
        $usuario_nome = TSession::getValue('usuario_nome');
        $usuario_perfil = TSession::getValue('usuario_perfil');
        
        if (!$usuario_nome) {
            TApplication::gotoPage('LoginForm');
            return;
        }
        
        $info = new TElement('div');
        $info->class = 'user-info';
        $info->style = 'position: fixed; top: 10px; right: 10px; background: #fff; padding: 10px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2); z-index: 1000;';
        
        $info->add('<strong>' . $usuario_nome . '</strong><br>');
        $info->add('<small>Perfil: ' . ucfirst($usuario_perfil) . '</small><br>');
        $info->add('<a href="index.php?class=LogoutForm" class="btn btn-sm btn-danger mt-1">Logout</a>');
        
        parent::add($info);
    }
}
