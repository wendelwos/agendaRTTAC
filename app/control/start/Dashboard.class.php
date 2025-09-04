<?php

class Dashboard extends TPage
{
    function __construct()
    {
        parent::__construct();
        
        // Verificar login
        if (!TSession::getValue('usuario_nome')) {
            TApplication::gotoPage('LoginForm');
            return;
        }
        
        // Incluir CSS personalizado
        TPage::include_css('app/resources/dashboard.css');
        
        try {
            TTransaction::open('agendamento');
            
            // Buscar estatísticas
            $total_unidades = Unidade::countObjects();
            $total_agenda = Agenda::countObjects();
            $total_agendamentos = Agendamento::countObjects();
            
            // Agendamentos para hoje (excluindo cancelados)
            $agendamentos_hoje = Agendamento::where('data_agendamento', '=', date('Y-m-d'))
                                           ->where('status', '!=', 'Cancelado')
                                           ->count();
            
            // Status
            $agendados = Agendamento::where('status', '=', 'Agendado')->count();
            $confirmados = Agendamento::where('status', '=', 'Confirmado')->count();
            $cancelados = Agendamento::where('status', '=', 'Cancelado')->count();
            $realizados = Agendamento::where('status', '=', 'Realizado')->count();
            
            // Próximos agendamentos
            $criteria = new TCriteria;
            $criteria->add(new TFilter('data_agendamento', '>=', date('Y-m-d')));
            $criteria->add(new TFilter('status', '!=', 'Cancelado'));
            $criteria->setProperty('order', 'data_agendamento ASC');
            $criteria->setProperty('limit', 5);
            $proximos = Agendamento::getObjects($criteria);
            
            TTransaction::close();
            
            // Cards de estatísticas
            $panel_stats = new TPanelGroup('Dashboard - Sistema de Agendamento TAC - RT');
            
            $row_cards = new TElement('div');
            $row_cards->class = 'row';
            
            $cards_data = [
                ['value' => $total_unidades, 'label' => 'Unidades', 'color' => 'blue', 'icon' => 'building'],
                ['value' => $total_agenda, 'label' => 'Agendas', 'color' => 'green', 'icon' => 'calendar-check'],
                ['value' => $total_agendamentos, 'label' => 'Total Agendamentos', 'color' => 'yellow', 'icon' => 'calendar'],
                ['value' => $agendamentos_hoje, 'label' => 'Agendados Hoje', 'color' => 'red', 'icon' => 'clock']
            ];
            
            foreach ($cards_data as $card_data) {
                $card = new TElement('div');
                $card->class = 'col-sm-3';
                $card->add('<div class="small-box bg-' . $card_data['color'] . '">
                    <div class="inner">
                        <h3>' . $card_data['value'] . '</h3>
                        <p>' . $card_data['label'] . '</p>
                    </div>
                    <div class="icon">
                        <i class="fa fa-' . $card_data['icon'] . '"></i>
                    </div>
                </div>');
                $row_cards->add($card);
            }
            
            $panel_stats->add($row_cards);
            
            // Gráfico de Status usando TElement com Chart.js
            $panel_chart = new TPanelGroup('Agendamentos por Status');
            
            $chart_container = new TElement('div');
            $chart_container->style = 'width: 100%; height: 400px; position: relative;';
            
            // Canvas para o gráfico
            $canvas = new TElement('canvas');
            $canvas->id = 'statusChart';
            $canvas->style = 'width: 100%; height: 100%;';
            
            $chart_container->add($canvas);
            $panel_chart->add($chart_container);
            
            // Script do gráfico
            $chart_data = [
                'labels' => ['Agendados', 'Confirmados', 'Cancelados', 'Realizados'],
                'datasets' => [[
                    'data' => [$agendados, $confirmados, $cancelados, $realizados],
                    'backgroundColor' => ['#5bc0de', '#5cb85c', '#d9534f', '#337ab7'],
                    'borderWidth' => 2,
                    'borderColor' => '#fff'
                ]]
            ];
            
            $script = new TElement('script');
            $script->add('
                if (typeof Chart !== "undefined") {
                    var ctx = document.getElementById("statusChart").getContext("2d");
                    var statusChart = new Chart(ctx, {
                        type: "doughnut",
                        data: ' . json_encode($chart_data) . ',
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: "bottom"
                                },
                                title: {
                                    display: true,
                                    text: "Distribuição por Status"
                                }
                            }
                        }
                    });
                }
            ');
            
            // Incluir Chart.js
            TPage::include_js('https://cdn.jsdelivr.net/npm/chart.js');
            
            // Tabela de Status como alternativa
            $panel_table = new TPanelGroup('Detalhamento por Status');
            
            $table_status = new TTable;
            $table_status->class = 'table table-striped table-hover';
            $table_status->style = 'width: 100%';
            
            $row = $table_status->addRow();
            $row->addCell('<strong>Status</strong>');
            $row->addCell('<strong>Quantidade</strong>');
            $row->addCell('<strong>Percentual</strong>');
            $row->class = 'info';
            
            $status_data = [
                ['label' => 'Agendados', 'value' => $agendados, 'class' => 'label-info'],
                ['label' => 'Confirmados', 'value' => $confirmados, 'class' => 'label-success'],
                ['label' => 'Cancelados', 'value' => $cancelados, 'class' => 'label-danger'],
                ['label' => 'Realizados', 'value' => $realizados, 'class' => 'label-primary']
            ];
            
            foreach ($status_data as $status) {
                $percentual = $total_agendamentos > 0 ? round(($status['value'] / $total_agendamentos) * 100, 1) : 0;
                $row = $table_status->addRow();
                $row->addCell($status['label']);
                $row->addCell('<span class="label ' . $status['class'] . '">' . $status['value'] . '</span>');
                $row->addCell('<div class="progress" style="margin: 0;">
                    <div class="progress-bar progress-bar-' . str_replace('label-', '', $status['class']) . '" 
                         style="width: ' . $percentual . '%">' . $percentual . '%</div>
                </div>');
            }
            
            $panel_table->add($table_status);
            
            // Painel de Próximos Agendamentos
            $panel_proximos = new TPanelGroup('Próximos Agendamentos');
            
            if ($proximos) {
                $table_proximos = new TTable;
                $table_proximos->class = 'table table-striped table-hover';
                $table_proximos->style = 'width: 100%';
                
                $row = $table_proximos->addRow();
                $row->addCell('<strong>Candidato</strong>');
                $row->addCell('<strong>Data</strong>');
                $row->addCell('<strong>Horário</strong>');
                $row->addCell('<strong>Status</strong>');
                $row->class = 'info';
                
                foreach ($proximos as $ag) {
                    $row = $table_proximos->addRow();
                    $row->addCell($ag->candidato_nome);
                    $row->addCell(TDate::date2br($ag->data_agendamento));
                    $row->addCell($ag->horario);
                    
                    $status_class = '';
                    switch($ag->status) {
                        case 'Agendado': $status_class = 'label label-info'; break;
                        case 'Confirmado': $status_class = 'label label-success'; break;
                    }
                    $row->addCell("<span class='{$status_class}'>{$ag->status}</span>");
                }
                
                $panel_proximos->add($table_proximos);
            } else {
                $panel_proximos->add('<div class="alert alert-info">
                    <i class="fa fa-info-circle"></i> Nenhum agendamento encontrado.
                </div>');
            }
            
            // Layout em três colunas
            $row_panels = new TElement('div');
            $row_panels->class = 'row';
            
            $col_chart = new TElement('div');
            $col_chart->class = 'col-md-6';
            $col_chart->add($panel_chart);
            $col_chart->add($script);
            
            $col_table = new TElement('div');
            $col_table->class = 'col-md-6';
            $col_table->add($panel_table);
            
            $row_panels->add($col_chart);
            $row_panels->add($col_table);
            
            $row_proximos = new TElement('div');
            $row_proximos->class = 'row';
            $col_proximos = new TElement('div');
            $col_proximos->class = 'col-md-12';
            $col_proximos->add($panel_proximos);
            $row_proximos->add($col_proximos);
            
            // Container principal
            $container = new TVBox;
            $container->style = 'width: 100%';
            $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
            $container->add($panel_stats);
            $container->add($row_panels);
            $container->add($row_proximos);
            
            parent::add($container);
            
        } catch (Exception $e) {
            TTransaction::rollback();
            new TMessage('error', $e->getMessage());
        }
    }
}
