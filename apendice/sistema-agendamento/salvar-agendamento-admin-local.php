<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$unidade = limpaDados($_POST['unidade'] ?? '');
$prova = limpaDados($_POST['prova'] ?? '');
$cpf = limpaDados($_POST['cpf'] ?? '');
$data = limpaDados($_POST['data'] ?? '');
$horario = limpaDados($_POST['horario'] ?? '');
$status = limpaDados($_POST['status'] ?? '1');
$usuario_id = limpaDados($_POST['usuario_id'] ?? '');

if (empty($unidade) || empty($prova) || empty($data) || empty($horario)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos são obrigatórios']);
    exit;
}

try {
    // Se não tem usuario_id, criar um novo usuário baseado no CPF
    if (empty($usuario_id)) {
        $cpf_limpo = preg_replace('/\D/', '', $cpf);
        
        // Verificar se usuário já existe
        $usuario_existente = $wpdb->get_var("SELECT ID FROM usuarios WHERE cpf = '$cpf_limpo'");
        
        if ($usuario_existente) {
            $usuario_id = $usuario_existente;
        } else {
            // Criar novo usuário
            $pdo->exec("
                INSERT INTO usuarios (display_name, user_email, cpf) 
                VALUES ('Candidato CPF $cpf', 'candidato$cpf_limpo@email.com', '$cpf_limpo')
            ");
            $usuario_id = $pdo->lastInsertId();
        }
    }
    
    // Verificar conflitos
    $existe = $wpdb->get_var("
        SELECT COUNT(*) 
        FROM sa_agendamentos_horarios ah
        JOIN sa_agendamentos a ON a.Id = ah.IdAgendamento
        WHERE ah.DataReal = '$data' 
        AND ah.HoraReal = '$horario'
        AND a.IdUnidade = $unidade
        AND ah.UsuarioAgendado IS NOT NULL
        AND (ah.Cancelado IS NULL OR ah.Cancelado = 0)
    ");
    
    if ($existe > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Já existe um agendamento para esta data e horário']);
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
        VALUES ($agendamento_id, '$data', '$horario', $usuario_id, $status, $prova, datetime('now'))
    ");
    
    echo json_encode(['sucesso' => true, 'mensagem' => 'Agendamento realizado com sucesso!']);
    
} catch (Exception $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar agendamento: ' . $e->getMessage()]);
}
?>