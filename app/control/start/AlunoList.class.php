<?php

class AlunoList extends TStandardList
{
    protected $form;
    protected $datagrid;
    protected $pageNavigation;
    
    function __construct()
    {
        parent::__construct();
        
        parent::setDatabase('agendamento');
        parent::setActiveRecord('Aluno');
        parent::setDefaultOrder('id', 'asc');
        
        $this->form = new BootstrapFormBuilder('form_search_aluno');
        $this->form->setFormTitle('Alunos');
        
        $nome = new TEntry('nome');
        $cpf = new TEntry('cpf');
        $cpf->setMask('999.999.999-99');
        
        $this->form->addFields([new TLabel('Nome')], [$nome]);
        $this->form->addFields([new TLabel('CPF')], [$cpf]);
        
        $btn_search = $this->form->addAction('Buscar', new TAction([$this, 'onSearch']), 'fa:search');
        $btn_search->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction(['AlunoForm', 'onEdit']), 'fa:plus green');
        $btn_new->class = 'btn btn-sm btn-primary';
        
        $this->datagrid = new BootstrapDatagridWrapper(new TDataGrid);
        $this->datagrid->style = 'width: 100%';
        $this->datagrid->datatable = 'true';
        
        $column_id = new TDataGridColumn('id', 'ID', 'center', 50);
        $column_nome = new TDataGridColumn('nome', 'Nome', 'left');
        $column_cpf = new TDataGridColumn('cpf', 'CPF', 'center');
        $column_telefone = new TDataGridColumn('telefone', 'Telefone', 'center');
        $column_email = new TDataGridColumn('email', 'Email', 'left');
        $column_ativo = new TDataGridColumn('ativo', 'Status', 'center');
        
        $column_ativo->setTransformer(function($value) {
            return $value == '1' ? '<span class="label label-success">Ativo</span>' : '<span class="label label-danger">Inativo</span>';
        });
        
        $this->datagrid->addColumn($column_id);
        $this->datagrid->addColumn($column_nome);
        $this->datagrid->addColumn($column_cpf);
        $this->datagrid->addColumn($column_telefone);
        $this->datagrid->addColumn($column_email);
        $this->datagrid->addColumn($column_ativo);
        
        $action_edit = new TDataGridAction(['AlunoForm', 'onEdit']);
        $action_edit->setButtonClass('btn btn-default');
        $action_edit->setLabel('Editar');
        $action_edit->setImage('fa:edit blue');
        $action_edit->setField('id');
        
        $action_delete = new TDataGridAction([$this, 'onDelete']);
        $action_delete->setButtonClass('btn btn-default');
        $action_delete->setLabel('Excluir');
        $action_delete->setImage('fa:trash red');
        $action_delete->setField('id');
        
        $this->datagrid->addAction($action_edit);
        $this->datagrid->addAction($action_delete);
        
        $this->datagrid->createModel();
        
        $this->pageNavigation = new TPageNavigation;
        $this->pageNavigation->setAction(new TAction([$this, 'onReload']));
        $this->pageNavigation->setWidth($this->datagrid->getWidth());
        
        $panel = new TPanelGroup;
        $panel->add($this->datagrid);
        $panel->addFooter($this->pageNavigation);
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->form);
        $container->add($panel);
        
        parent::add($container);
    }
    
    public function onDelete($param)
    {
        try {
            TTransaction::open('agendamento');
            
            $object = new Aluno($param['id'], FALSE);
            $object->delete();
            
            TTransaction::close();
            
            $this->onReload();
            new TMessage('info', 'Aluno excluído com sucesso');
            
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
            TTransaction::rollback();
        }
    }
}
