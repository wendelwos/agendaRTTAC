<?php

class Unidade extends TRecord
{
    const TABLENAME  = 'unidades';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'serial';
    const DATABASE   = 'agendamento';
    
    function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
        parent::addAttribute('ativo');
    }
}