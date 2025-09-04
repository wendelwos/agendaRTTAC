<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$unidade = limpaDados($_POST['unidade'] ?? '');
$sala = limpaDados($_POST['sala'] ?? '');
$quantidade = limpaDados($_POST['quantidade_computadores'] ?? '');
$ano = limpaDados($_POST['ano'] ?? '');
$mes = limpaDados($_POST['mes'] ?? '');
$horarios_json = $_POST['horarios_selecionados'] ?? '[]';

if (empty($unidade) || empty($sala) || empty($quantidade) || empty($ano) || empty($mes)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos são obrigatórios']);
    exit;
}

try {
    $horarios = json_decode($horarios_json, true);
    
    if (empty($horarios)) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Selecione pelo menos um horário']);
        exit;
    }
    
    // Verificar se já existe agenda para este período
    $agenda_existente = $wpdb->get_var("
        SELECT Id FROM sa_agendamentos 
        WHERE IdUnidade = $unidade 
        AND IdSala = $sala 
        AND Ano = $ano 
        AND Mes = $mes
    ");
    
    if ($agenda_existente) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Já existe uma agenda cadastrada para este período']);
        exit;
    }
    
    // Criar agenda
    $pdo->exec("
        INSERT INTO sa_agendamentos (IdUnidade, IdSala, Ano, Mes, QuantidadeComputadores) 
        VALUES ($unidade, $sala, $ano, $mes, $quantidade)
    ");
    
    $agenda_id = $pdo->lastInsertId();
    
    // Inserir horários
    foreach($horarios as $horario) {
        list($data, $hora) = explode('_', $horario);
        
        $pdo->exec("
            INSERT INTO sa_agendamentos_horarios (IdAgendamento, DataReal, HoraReal) 
            VALUES ($agenda_id, '$data', '$hora')
        ");
    }
    
    echo json_encode(['sucesso' => true, 'mensagem' => 'Agenda cadastrada com sucesso!']);
    
} catch (Exception $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar agenda: ' . $e->getMessage()]);
}
?>