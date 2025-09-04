<?php

require('/var/www/html/ead.sestsenat.org.br/wp-content/themes/boxshop/funcoes.php');

$usuario = get_current_user_id();
$prova = $_POST['prova'];
$unidade = $_POST['unidade'];
$data = $_POST['data'];
$horario = limpaDados($_REQUEST["horario"]);
$horarioReal = "$horario:00";
$dataHora = "$data $horario:00";


//verificar data disponíivel
$idVaga = $wpdb->get_var(" SELECT DISTINCT TOP 1 agh.Id
    FROM sa_agendamentos_horarios agh 
    INNER JOIN dbo.sa_agendamentos ag ON ag.Id = agh.IdAgendamento
    WHERE agh.IdProva IS NULL  
    AND (Cancelado IS NULL OR Cancelado = 0 )
    AND ag.IdUnidade = $unidade 
    AND DataReal = '$data'
    AND HoraReal = '$horarioReal'");

if (isset($idVaga) && $idVaga == 0) {
    echo json_encode(["status" => "erro", "mensagem" => "Que pena, já existe agendamento para esta data."]);
    exit;
}




$query = $wpdb->prepare("
    UPDATE sa_agendamentos_horarios
    SET 
        UsuarioAgendado = %d,
        IdStatusAgendamento = %d,
        IdProva = %d,
        DataRealizacaoAgendamento = GETDATE()
    WHERE Id = %d
", $usuario, $idStatusAgendamento, $prova, $idVaga);

$ok = $wpdb->query($query);

echo json_encode([
    "status" => $ok ? "ok" : "erro",
    "mensagem" => $ok ? "Agendamento confirmado." : "Não foi possível confirmar o agendamento, tente outro horário."
]);