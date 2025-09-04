<?php

class LoginForm extends TPage
{
    protected $form;
    
    function __construct()
    {
        parent::__construct();
        
        $this->form = new BootstrapFormBuilder('form_login');
        $this->form->setFormTitle('Login - Sistema TACRT');
        
        $email = new TEntry('email');
        $email->addValidation('Email', new TRequiredValidator);
        $email->setSize('100%');
        
        $senha = new TPassword('senha');
        $senha->addValidation('Senha', new TRequiredValidator);
        $senha->setSize('100%');
        
        $this->form->addFields([new TLabel('Email')], [$email]);
        $this->form->addFields([new TLabel('Senha')], [$senha]);
        
        $btn_login = $this->form->addAction('Entrar', new TAction([$this, 'onLogin']), 'fa:sign-in-alt');
        $btn_login->class = 'btn btn-primary btn-block';
        
        // Usuários de exemplo
        $info = new TElement('div');
        $info->class = 'alert alert-info mt-3';
        $info->add('<strong>Usuários de Teste:</strong><br>');
        $info->add('<strong>Admin:</strong> admin@tacrt.com / 123456<br>');
        $info->add('<strong>Gestor SP:</strong> gestor.sp@tacrt.com / 123456<br>');
        $info->add('<strong>Gestor RJ:</strong> gestor.rj@tacrt.com / 123456');
        
        $container = new TVBox;
        $container->style = 'width: 400px; margin: 50px auto;';
        $container->add($this->form);
        $container->add($info);
        
        parent::add($container);
    }
    
    public function onLogin()
    {
        try {
            $this->form->validate();
            $data = $this->form->getData();
            
            TTransaction::open('agendamento');
            
            $usuario = Usuario::where('email', '=', $data->email)
                             ->where('senha', '=', md5($data->senha))
                             ->where('ativo', '=', 1)
                             ->first();
            
            if ($usuario) {
                TSession::setValue('usuario_id', $usuario->id);
                TSession::setValue('usuario_nome', $usuario->nome);
                TSession::setValue('usuario_perfil', $usuario->perfil);
                TSession::setValue('usuario_unidade_id', $usuario->unidade_id);
                
                // Buscar nome da unidade
                if ($usuario->unidade_id) {
                    $unidade = new Unidade($usuario->unidade_id);
                    TSession::setValue('usuario_unidade_nome', $unidade->nome);
                }
                
                TApplication::gotoPage('Dashboard');
                new TMessage('info', "Bem-vindo, {$usuario->nome}!");
            } else {
                throw new Exception('Email ou senha incorretos');
            }
            
            TTransaction::close();
            
        } catch (Exception $e) {
            new TMessage('error', $e->getMessage());
            TTransaction::rollback();
        }
    }
}
