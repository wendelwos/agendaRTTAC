<?php

class AgendamentoForm extends TStandardForm
{
    protected $form;
    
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
        
        $this->form = new BootstrapFormBuilder('form_agendamento');
        $this->form->setFormTitle('Agendamento');
        
        $id = new TEntry('id');
        $id->setEditable(FALSE);
        
        $candidato_cpf = new TEntry('candidato_cpf');
        $candidato_cpf->setMask('999.999.999-99');
        $candidato_cpf->addValidation('CPF', new TRequiredValidator);
        $candidato_cpf->setExitAction(new TAction([$this, 'onCPFExit']));
        
        $candidato_nome = new TEntry('candidato_nome');
        $candidato_nome->addValidation('Nome', new TRequiredValidator);
        
        // Filtrar unidades por perfil do usuário
        $usuario_perfil = TSession::getValue('usuario_perfil') ?? '';
        $usuario_unidade_id = TSession::getValue('usuario_unidade_id') ?? '';
        
        $unidade_id = new TDBCombo('unidade_id', 'agendamento', 'Unidade', 'id', 'nome');
        
        if ($usuario_perfil == 'gestor' && $usuario_unidade_id) {
            $unidade_nome = TSession::getValue('usuario_unidade_nome') ?? 'Unidade';
            $unidade_id->addItems([$usuario_unidade_id => $unidade_nome]);
            $unidade_id->setValue($usuario_unidade_id);
            $unidade_id->setEditable(FALSE);
        }
        
        $unidade_id->addValidation('Unidade', new TRequiredValidator);
        
        $prova = new TCombo('prova');
        $prova->addItems(array(
            'TAC' => 'TAC - Transporte Autônomo de Cargas',
            'RT' => 'RT - Responsável Técnico'
        ));
        $prova->addValidation('Prova', new TRequiredValidator);
        
        $data_agendamento = new TDate('data_agendamento');
        $data_agendamento->setMask('dd/mm/yyyy');
        $data_agendamento->addValidation('Data', new TRequiredValidator);
        
        $horario = new TTime('horario');
        $horario->setMask('hh:ii');
        $horario->addValidation('Horário', new TRequiredValidator);
        
        $status = new TCombo('status');
        $status->addItems(array(
            'Agendado' => 'Agendado',
            'Confirmado' => 'Confirmado',
            'Cancelado' => 'Cancelado',
            'Realizado' => 'Realizado'
        ));
        $status->setValue('Agendado');
        $status->setDefaultOption(FALSE);
        
        $compareceu = new TCombo('compareceu');
        $compareceu->addItems(array(
            '0' => 'Não',
            '1' => 'Sim'
        ));
        $compareceu->setValue('0');
        $compareceu->setDefaultOption(FALSE);
        
        $this->form->addFields([new TLabel('ID')], [$id]);
        $this->form->addFields([new TLabel('CPF *')], [$candidato_cpf]);
        $this->form->addFields([new TLabel('Nome *')], [$candidato_nome]);
        $this->form->addFields([new TLabel('Unidade *')], [$unidade_id]);
        $this->form->addFields([new TLabel('Prova *')], [$prova]);
        $this->form->addFields([new TLabel('Data *')], [$data_agendamento]);
        $this->form->addFields([new TLabel('Horário *')], [$horario]);
        $this->form->addFields([new TLabel('Status')], [$status]);
        $this->form->addFields([new TLabel('Compareceu')], [$compareceu]);
        
        $btn_save = $this->form->addAction('Salvar', new TAction([$this, 'onSave']), 'fa:save');
        $btn_save->class = 'btn btn-sm btn-primary';
        
        $btn_new = $this->form->addAction('Novo', new TAction([$this, 'onEdit']), 'fa:eraser red');
        $btn_new->class = 'btn btn-sm btn-default';
        
        $btn_list = $this->form->addAction('Voltar', new TAction(['AgendamentoList', 'onReload']), 'fa:table blue');
        $btn_list->class = 'btn btn-sm btn-default';
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->form);
        
        parent::add($container);
    }
    
    public static function onCPFExit($param)
    {
        try {
            if (!empty($param['candidato_cpf'])) {
                TTransaction::open('agendamento');
                
                $cpf = preg_replace('/[^0-9]/', '', $param['candidato_cpf']);
                $cpf_formatado = substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
                
                $aluno = Aluno::where('cpf', '=', $cpf_formatado)->first();
                
                if ($aluno) {
                    $obj = new StdClass;
                    $obj->candidato_nome = $aluno->nome;
                    
                    TForm::sendData('form_agendamento', $obj);
                    new TMessage('info', 'Aluno encontrado na base de dados!');
                }
                
                TTransaction::close();
            }
        } catch (Exception $e) {
            TTransaction::rollback();
        }
    }
}
