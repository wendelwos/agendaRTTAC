<?php

class AgendamentoList extends TStandardList
{
    protected $form;
    protected $datagrid;
    protected $pageNavigation;
    
    function __construct()
    {
        parent::__construct();
        
        // Verificar login
        if (!TSession::getValue('usuario_nome')) {
            TApplication::gotoPage('LoginForm');
            return;
        }
        
        parent::setDatabase('agendamento');
        parent::setActiveRecord('Agendamento');
        parent::setDefaultOrder('id', 'asc');
        
        $this->form = new BootstrapFormBuilder('form_search_agendamento');
        $this->form->setFormTitle('Agendamentos');
        
        $nome = new TEntry('candidato_nome');
        $cpf = new TEntry('candidato_cpf');
        $cpf->setMask('999.999.999-99');
        
        $this->form->addFields([new TLabel('Nome')], [$nome]);
        $this->form->addFields([new TLabel('CPF')], [$cpf]);
        
        $btn_search = $this->form->addAction('Buscar', new TAction([$this, 'onSearch']), 'fa:search');
        $btn_search->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction(['AgendamentoForm', 'onEdit']), 'fa:plus green');
        $btn_new->class = 'btn btn-sm btn-primary';
        
        $this->datagrid = new BootstrapDatagridWrapper(new TDataGrid);
        $this->datagrid->style = 'width: 100%';
        $this->datagrid->datatable = 'true';
        
        $column_id = new TDataGridColumn('id', 'ID', 'center', 50);
        $column_nome = new TDataGridColumn('candidato_nome', 'Candidato', 'left');
        $column_cpf = new TDataGridColumn('candidato_cpf', 'CPF', 'center');
        $column_prova = new TDataGridColumn('prova', 'Prova', 'left');
        $column_data = new TDataGridColumn('data_agendamento', 'Data', 'center');
        $column_horario = new TDataGridColumn('horario', 'Horário', 'center');
        $column_status = new TDataGridColumn('status', 'Status', 'center');
        
        $column_data->setTransformer(function($value) {
            return TDate::date2br($value);
        });
        
        $column_status->setTransformer(function($value) {
            $class = '';
            switch($value) {
                case 'Agendado': $class = 'label label-info'; break;
                case 'Confirmado': $class = 'label label-success'; break;
                case 'Cancelado': $class = 'label label-danger'; break;
                case 'Realizado': $class = 'label label-primary'; break;
            }
            return "<span class='{$class}'>{$value}</span>";
        });
        
        $this->datagrid->addColumn($column_id);
        $this->datagrid->addColumn($column_nome);
        $this->datagrid->addColumn($column_cpf);
        $this->datagrid->addColumn($column_prova);
        $this->datagrid->addColumn($column_data);
        $this->datagrid->addColumn($column_horario);
        $this->datagrid->addColumn($column_status);
        
        $action_edit = new TDataGridAction(['AgendamentoForm', 'onEdit']);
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
    
    public function onReload($param = null)
    {
        try {
            TTransaction::open('agendamento');
            
            $criteria = new TCriteria;
            
            // Filtrar por unidade do gestor
            $usuario_unidade_id = TSession::getValue('usuario_unidade_id');
            $usuario_perfil = TSession::getValue('usuario_perfil');
            
            if ($usuario_perfil == 'gestor' && $usuario_unidade_id) {
                $criteria->add(new TFilter('unidade_id', '=', $usuario_unidade_id));
            }
            
            $criteria->setProperty('order', 'data_agendamento DESC, horario ASC');
            
            $agendamentos = Agendamento::getObjects($criteria);
            $this->datagrid->clear();
            
            if ($agendamentos) {
                foreach ($agendamentos as $agendamento) {
                    $this->datagrid->addItem($agendamento);
                }
            }
            
            TTransaction::close();
            
        } catch (Exception $e) {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    }
    
    public function onDelete($param)
    {
        try {
            TTransaction::open('agendamento');
            
            $object = new Agendamento($param['id'], FALSE);
            $object->delete();
            
            TTransaction::close();
            
            $this->onReload();
            new TMessage('info', 'Agendamento excluído com sucesso');
            
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
            TTransaction::rollback();
        }
    }
}