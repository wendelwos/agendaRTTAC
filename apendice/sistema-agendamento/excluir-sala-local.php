<?php
session_start();
require_once 'config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
    exit;
}

$id = limpaDados($_POST['id'] ?? '');

if (empty($id)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID da sala não informado']);
    exit;
}

try {
    // Verificar se a sala tem agendamentos
    $tem_agendamentos = $wpdb->get_var("
        SELECT COUNT(*) FROM sa_agendamentos 
        WHERE IdSala = $id
    ");
    
    if ($tem_agendamentos > 0) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Não é possível excluir esta sala pois ela possui agendamentos']);
        exit;
    }
    
    $pdo->exec("DELETE FROM sa_agendamentos_salas WHERE Id = $id");
    
    echo json_encode(['sucesso' => true, 'mensagem' => 'Sala excluída com sucesso!']);
    
} catch (Exception $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao excluir sala: ' . $e->getMessage()]);
}
?>