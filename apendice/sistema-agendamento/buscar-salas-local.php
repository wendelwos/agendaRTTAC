<?php
require_once 'config/database.php';

$unidade = limpaDados($_GET['unidade'] ?? '');

echo '<option value="">SELECIONE</option>';

if (!empty($unidade)) {
    $salas = $wpdb->get_results("
        SELECT Id, Nome, QuantidadeComputadores 
        FROM sa_agendamentos_salas 
        WHERE Unidade = $unidade
    ");
    
    foreach($salas as $sala) {
        echo "<option value='{$sala->Id}' data-quantidade='{$sala->QuantidadeComputadores}'>{$sala->Nome} ({$sala->QuantidadeComputadores} computadores)</option>";
    }
}
?>