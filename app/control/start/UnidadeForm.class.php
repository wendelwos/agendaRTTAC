<?php

class UnidadeForm extends TStandardForm
{
    protected $form;
    
    function __construct()
    {
        parent::__construct();
        parent::setDatabase('agendamento');
        parent::setActiveRecord('Unidade');
        
        $this->form = new BootstrapFormBuilder('form_unidade');
        $this->form->setFormTitle('Unidade');
        
        $id = new TEntry('id');
        $id->setEditable(FALSE);
        
        $nome = new TEntry('nome');
        $nome->addValidation('Nome', new TRequiredValidator);
        $nome->addValidation('Nome', new TMinLengthValidator, array(3));
        
        $ativo = new TCombo('ativo');
        $ativo->addItems(array(
            '1' => 'Ativo',
            '0' => 'Inativo'
        ));
        $ativo->setValue('1');
        
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('Nome *')], [$nome]);
        $this->form->addFields([new TLabel('Status')], [$ativo]);
        
        $btn_save = $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save');
        $btn_save->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction([$this, 'onEdit']), 'fa:eraser red');
        $btn_new->class = 'btn btn-sm btn-default';
        
        $btn_list = $this->form->addAction('Voltar', new TAction(['UnidadeList', 'onReload']), 'fa:table blue');
        $btn_list->class = 'btn btn-sm btn-default';
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->form);
        
        parent::add($container);
    }
}
