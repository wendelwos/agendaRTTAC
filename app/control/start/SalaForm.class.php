<?php

class SalaForm extends TStandardForm
{
    protected $form;
    
    function __construct()
    {
        parent::__construct();
        parent::setDatabase('agendamento');
        parent::setActiveRecord('Sala');
        
        $this->form = new BootstrapFormBuilder('form_sala');
        $this->form->setFormTitle('Sala');
        
        $id = new TEntry('id');
        $id->setEditable(FALSE);
        
        $unidade_id = new TDBCombo('unidade_id', 'agendamento', 'Unidade', 'id', 'nome');
        $unidade_id->addValidation('Unidade', new TRequiredValidator);
        
        $nome = new TEntry('nome');
        $nome->addValidation('Nome', new TRequiredValidator);
        
        $quantidade_computadores = new TEntry('quantidade_computadores');
        $quantidade_computadores->addValidation('Quantidade', new TRequiredValidator);
        $quantidade_computadores->setValue('20');
        
        $ativo = new TCombo('ativo');
        $ativo->addItems(array(
            '1' => 'Ativo',
            '0' => 'Inativo'
        ));
        $ativo->setValue('1');
        
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('Unidade *')], [$unidade_id]);
        $this->form->addFields([new TLabel('Nome *')], [$nome]);
        $this->form->addFields([new TLabel('Qtd. Computadores *')], [$quantidade_computadores]);
        $this->form->addFields([new TLabel('Status')], [$ativo]);
        
        $btn_save = $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save');
        $btn_save->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction([$this, 'onEdit']), 'fa:eraser red');
        $btn_new->class = 'btn btn-sm btn-default';
        
        $btn_list = $this->form->addAction('Voltar', new TAction(['SalaList', 'onReload']), 'fa:table blue');
        $btn_list->class = 'btn btn-sm btn-default';
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->form);
        
        parent::add($container);
    }
}
