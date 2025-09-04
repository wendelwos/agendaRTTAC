<?php

class Usuario extends TRecord
{
    const TABLENAME  = 'usuarios';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'serial';
    const DATABASE   = 'agendamento';
    
    function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
        parent::addAttribute('email');
        parent::addAttribute('senha');
        parent::addAttribute('perfil');
        parent::addAttribute('unidade_id');
        parent::addAttribute('ativo');
    }
    
    function get_unidade()
    {
        return parent::loadAggregate('Unidade', 'id', $this->unidade_id);
    }
}
