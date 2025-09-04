<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$prova = limpaDados($_POST['prova'] ?? '');
$unidade = limpaDados($_POST['unidade'] ?? '');
$data = limpaDados($_POST['data'] ?? '');
$horario = limpaDados($_POST['horario'] ?? '');
$usuario = get_current_user_id();

if (empty($prova) || empty($unidade) || empty($data) || empty($horario)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos são obrigatórios']);
    exit;
}

try {
    // Verificar se já existe agendamento para este usuário na mesma data/hora
    $existe = $wpdb->get_var("
        SELECT COUNT(*) 
        FROM sa_agendamentos_horarios ah
        JOIN sa_agendamentos a ON a.Id = ah.IdAgendamento
        WHERE ah.UsuarioAgendado = $usuario 
        AND ah.DataReal = '$data' 
        AND ah.HoraReal = '$horario'
        AND a.IdUnidade = $unidade
        AND (ah.Cancelado IS NULL OR ah.Cancelado = 0)
    ");
    
    if ($existe > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Você já possui um agendamento para esta data e horário']);
        exit;
    }
    
    // Criar agendamento base se não existir
    $agendamento_id = $wpdb->get_var("
        SELECT Id FROM sa_agendamentos 
        WHERE IdUnidade = $unidade 
        AND Ano = " . date('Y', strtotime($data)) . "
        AND Mes = " . date('n', strtotime($data)) . "
        LIMIT 1
    ");
    
    if (!$agendamento_id) {
        $pdo->exec("
            INSERT INTO sa_agendamentos (IdUnidade, Ano, Mes, QuantidadeComputadores) 
            VALUES ($unidade, " . date('Y', strtotime($data)) . ", " . date('n', strtotime($data)) . ", 20)
        ");
        $agendamento_id = $pdo->lastInsertId();
    }
    
    // Inserir horário de agendamento
    $pdo->exec("
        INSERT INTO sa_agendamentos_horarios 
        (IdAgendamento, DataReal, HoraReal, UsuarioAgendado, IdStatusAgendamento, IdProva, DataRealizacaoAgendamento) 
        VALUES ($agendamento_id, '$data', '$horario', $usuario, 1, $prova, datetime('now'))
    ");
    
    echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento realizado com sucesso!']);
    
} catch (Exception $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar agendamento: ' . $e->getMessage()]);
}
?>