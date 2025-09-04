<?php

class Aluno extends TRecord
{
    const TABLENAME  = 'alunos';
    const PRIMARYKEY = 'id';
    const IDPOLICY   = 'serial';
    const DATABASE   = 'agendamento';
    
    function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        parent::addAttribute('nome');
        parent::addAttribute('cpf');
        parent::addAttribute('telefone');
        parent::addAttribute('email');
        parent::addAttribute('ativo');
    }
}
