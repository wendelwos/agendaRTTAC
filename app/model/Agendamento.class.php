<?php

class Agendamento extends TRecord
{
    const TABLENAME  = 'agendamentos';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'serial';
    const DATABASE   = 'agendamento';
    
    function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('unidade_id');
        parent::addAttribute('candidato_nome');
        parent::addAttribute('candidato_cpf');
        parent::addAttribute('prova');
        parent::addAttribute('data_agendamento');
        parent::addAttribute('horario');
        parent::addAttribute('status');
        parent::addAttribute('compareceu');
        parent::addAttribute('created_at');
    }
    
    function get_unidade()
    {
        return parent::loadAggregate('Unidade', 'id', $this->unidade_id);
    }
}