<?php
require_once 'config/database.php';

$unidade = limpaDados($_GET['unidade'] ?? '');

if (empty($unidade)) {
    echo '<tr><td colspan="6" class="text-center">Unidade não informada</td></tr>';
    exit;
}

$agendamentos = $wpdb->get_results("
    SELECT ah.Id, ah.DataReal, ah.HoraReal, p.Nome as Prova, 
           u.display_name as Candidato, ah.IdStatusAgendamento,
           ah.Cancelado, ah.Compareceu
    FROM sa_agendamentos_horarios ah
    JOIN sa_agendamentos a ON a.Id = ah.IdAgendamento
    LEFT JOIN sa_agendamentos_provas p ON p.Id = ah.IdProva
    LEFT JOIN usuarios u ON u.ID = ah.UsuarioAgendado
    WHERE a.IdUnidade = $unidade
    AND ah.UsuarioAgendado IS NOT NULL
    ORDER BY ah.DataReal, ah.HoraReal
");

if (empty($agendamentos)) {
    echo '<tr><td colspan="6" class="text-center">Nenhum agendamento encontrado</td></tr>';
    exit;
}

foreach ($agendamentos as $ag) {
    $status = 'Livre';
    $classe = '';
    
    if ($ag->UsuarioAgendado) {
        if ($ag->Cancelado) {
            $status = 'Cancelado';
            $classe = 'table-danger';
        } elseif ($ag->Compareceu) {
            $status = 'Compareceu';
            $classe = 'table-success';
        } else {
            $status = $ag->IdStatusAgendamento == 1 ? 'Agendado' : 'Confirmado';
            $classe = 'table-warning';
        }
    }
    
    $data_formatada = date('d/m/Y', strtotime($ag->DataReal));
    $hora_formatada = date('H:i', strtotime($ag->HoraReal));
    
    echo "<tr class='$classe'>
        <td>$data_formatada</td>
        <td>$hora_formatada</td>
        <td>" . ($ag->Prova ?? '-') . "</td>
        <td>" . ($ag->Candidato ?? '-') . "</td>
        <td>$status</td>
        <td>";
    
    if ($ag->UsuarioAgendado && !$ag->Cancelado) {
        echo "<button class='btn btn-sm btn-danger cancelar-agendamento' data-id='{$ag->Id}'>Cancelar</button>";
    }
    
    echo "</td></tr>";
}
?>