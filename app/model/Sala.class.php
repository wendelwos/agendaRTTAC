<?php

class Sala extends TRecord
{
    const TABLENAME  = 'salas';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'serial';
    const DATABASE   = 'agendamento';
    
    function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('unidade_id');
        parent::addAttribute('nome');
        parent::addAttribute('quantidade_computadores');
        parent::addAttribute('ativo');
    }
    
    function get_unidade()
    {
        return parent::loadAggregate('Unidade', 'id', $this->unidade_id);
    }
}
