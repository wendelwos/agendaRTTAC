<?php

class AlunoForm extends TStandardForm
{
    protected $form;
    
    function __construct()
    {
        parent::__construct();
        parent::setDatabase('agendamento');
        parent::setActiveRecord('Aluno');
        
        $this->form = new BootstrapFormBuilder('form_aluno');
        $this->form->setFormTitle('Aluno');
        
        $id = new TEntry('id');
        $id->setEditable(FALSE);
        
        $nome = new TEntry('nome');
        $nome->addValidation('Nome', new TRequiredValidator);
        
        $cpf = new TEntry('cpf');
        $cpf->setMask('999.999.999-99');
        $cpf->addValidation('CPF', new TRequiredValidator);
        
        $telefone = new TEntry('telefone');
        $telefone->setMask('(99) 99999-9999');
        
        $email = new TEntry('email');
        $email->addValidation('Email', new TEmailValidator);
        
        $ativo = new TCombo('ativo');
        $ativo->addItems(array(
            '1' => 'Ativo',
            '0' => 'Inativo'
        ));
        $ativo->setValue('1');
        
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('Nome *')], [$nome]);
        $this->form->addFields([new TLabel('CPF *')], [$cpf]);
        $this->form->addFields([new TLabel('Telefone')], [$telefone]);
        $this->form->addFields([new TLabel('Email')], [$email]);
        $this->form->addFields([new TLabel('Status')], [$ativo]);
        
        $btn_save = $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save');
        $btn_save->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction([$this, 'onEdit']), 'fa:eraser red');
        $btn_new->class = 'btn btn-sm btn-default';
        
        $btn_list = $this->form->addAction('Voltar', new TAction(['AlunoList', 'onReload']), 'fa:table blue');
        $btn_list->class = 'btn btn-sm btn-default';
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->form);
        
        parent::add($container);
    }
}
