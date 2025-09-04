<?php

class Agenda extends TRecord
{
    const TABLENAME  = 'agenda';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'serial';
    const DATABASE   = 'agendamento';
    
    function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('unidade_id');
        parent::addAttribute('data_agenda');
        parent::addAttribute('horario');
        parent::addAttribute('vagas');
        parent::addAttribute('ativo');
    }
    
    function get_unidade()
    {
        return parent::loadAggregate('Unidade', 'id', $this->unidade_id);
    }
}
