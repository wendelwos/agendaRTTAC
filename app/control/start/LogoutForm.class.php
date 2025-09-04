<?php

class LogoutForm extends TPage
{
    function __construct()
    {
        parent::__construct();
        
        TSession::delValue('usuario_id');
        TSession::delValue('usuario_nome');
        TSession::delValue('usuario_perfil');
        TSession::delValue('usuario_unidade_id');
        
        TApplication::gotoPage('LoginForm');
        new TMessage('info', 'Logout realizado com sucesso!');
    }
}
