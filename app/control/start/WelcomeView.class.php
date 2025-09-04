<?php
/**
 * WelcomeView
 *
 * @version    1.0
 * @package    samples
 * @subpackage tutor
 * @author     Pablo Dall'Oglio
 * @copyright  Copyright (c) 2006-2012 Adianti Solutions Ltd. (http://www.adianti.com.br)
 * @license    https://adiantiframework.com.br/license
 */
class WelcomeView extends TPage
{
    private $html;
    
    /**
     * Class constructor
     * Creates the page
     */
    function __construct()
    {
        parent::__construct();
        
        // Verificar login
        if (!TSession::getValue('usuario_nome')) {
            TApplication::gotoPage('LoginForm');
            return;
        }
        
        $this->html = new THtmlRenderer('app/resources/welcome.html');

        // define replacements for the main section
        $replace = array();
        $replace['sistema'] = 'Sistema de Agendamento TAC - RT';
        $replace['descricao'] = 'Sistema para gerenciamento de agendamentos de provas TAC (Transporte Autônomo de Cargas) e RT (Responsável Técnico)';
        $replace['funcionalidades'] = '
            <div class="row">
                <div class="col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-blue"><i class="fa fa-calendar"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Agendamentos</span>
                            <span class="info-box-number">Controle completo de datas e horários</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-green"><i class="fa fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Candidatos</span>
                            <span class="info-box-number">Gestão de alunos e dados</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <span class="info-box-icon bg-yellow"><i class="fa fa-building"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Unidades</span>
                            <span class="info-box-number">Controle por localização</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <h4>O que o sistema atende:</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-success"></i> Agendamento de provas TAC (Transporte Autônomo de Cargas)</li>
                        <li><i class="fa fa-check text-success"></i> Agendamento de provas RT (Responsável Técnico)</li>
                        <li><i class="fa fa-check text-success"></i> Controle de disponibilidade por unidade e horário</li>
                        <li><i class="fa fa-check text-success"></i> Gestão de candidatos com validação de CPF</li>
                        <li><i class="fa fa-check text-success"></i> Dashboard com estatísticas em tempo real</li>
                        <li><i class="fa fa-check text-success"></i> Controle de acesso por perfil (Admin/Gestor)</li>
                        <li><i class="fa fa-check text-success"></i> Relatórios de comparecimento e status</li>
                    </ul>
                </div>
            </div>';
        
        // replace the main section variables
        $this->html->enableSection('main', $replace);
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add($this->html);
        
        // add the build to the page
        parent::add($container);
    }
}
