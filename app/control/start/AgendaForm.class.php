<?php

class AgendaForm extends TStandardForm
{
    protected $form;
    
    function __construct()
    {
        parent::__construct();
        parent::setDatabase('agendamento');
        parent::setActiveRecord('Agenda');
        
        $this->form = new BootstrapFormBuilder('form_agenda');
        $this->form->setFormTitle('Agenda');
        
        $id = new TEntry('id');
        $id->setEditable(FALSE);
        
        $unidade_id = new TDBCombo('unidade_id', 'agendamento', 'Unidade', 'id', 'nome');
        $unidade_id->addValidation('Unidade', new TRequiredValidator);
        
        $data_agenda = new TDate('data_agenda');
        $data_agenda->setMask('dd/mm/yyyy');
        $data_agenda->addValidation('Data', new TRequiredValidator);
        
        $horario = new TTime('horario');
        $horario->setMask('hh:ii');
        $horario->addValidation('Horário', new TRequiredValidator);
        
        $vagas = new TEntry('vagas');
        $vagas->addValidation('Vagas', new TRequiredValidator);
        $vagas->setValue('10');
        
        $ativo = new TCombo('ativo');
        $ativo->addItems(array(
            '1' => 'Ativo',
            '0' => 'Inativo'
        ));
        $ativo->setValue('1');
        
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('Unidade *')], [$unidade_id]);
        $this->form->addFields([new TLabel('Data *')], [$data_agenda]);
        $this->form->addFields([new TLabel('Horário *')], [$horario]);
        $this->form->addFields([new TLabel('Vagas *')], [$vagas]);
        $this->form->addFields([new TLabel('Status')], [$ativo]);
        
        $btn_save = $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save');
        $btn_save->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction([$this, 'onEdit']), 'fa:eraser red');
        $btn_new->class = 'btn btn-sm btn-default';
        
        $btn_list = $this->form->addAction('Voltar', new TAction(['AgendaList', 'onReload']), 'fa:table blue');
        $btn_list->class = 'btn btn-sm btn-default';
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->form);
        
        parent::add($container);
    }
}
