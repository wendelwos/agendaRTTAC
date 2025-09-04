<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$id = limpaDados($_POST['id'] ?? '');
$unidade = limpaDados($_POST['unidade'] ?? '');
$sala = limpaDados($_POST['sala'] ?? '');
$quantidade = limpaDados($_POST['quantidade'] ?? '');

if (empty($unidade) || empty($sala) || empty($quantidade)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos são obrigatórios']);
    exit;
}

try {
    if (empty($id)) {
        // Inserir nova sala
        $existe = $wpdb->get_var("
            SELECT COUNT(*) FROM sa_agendamentos_salas 
            WHERE Nome = '$sala' AND Unidade = $unidade
        ");
        
        if ($existe > 0) {
            echo json_encode(['sucesso' => false, 'mensagem' => 'Já existe uma sala com este nome nesta unidade']);
            exit;
        }
        
        $pdo->exec("
            INSERT INTO sa_agendamentos_salas (Nome, QuantidadeComputadores, Unidade) 
            VALUES ('$sala', $quantidade, $unidade)
        ");
        
        echo json_encode(['sucesso' => true, 'mensagem' => 'Sala cadastrada com sucesso!']);
    } else {
        // Atualizar sala existente
        $pdo->exec("
            UPDATE sa_agendamentos_salas 
            SET Nome = '$sala', QuantidadeComputadores = $quantidade, Unidade = $unidade
            WHERE Id = $id
        ");
        
        echo json_encode(['sucesso' => true, 'mensagem' => 'Sala atualizada com sucesso!']);
    }
    
} catch (Exception $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao salvar sala: ' . $e->getMessage()]);
}
?>