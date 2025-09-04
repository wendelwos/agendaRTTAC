<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar Prova</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Agendar Prova</h2>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>

        <!-- Tabela de agendamentos existentes -->
        <div class="card mb-4">
            <div class="card-header">
                <h5>Meus Agendamentos</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Prova</th>
                            <th>Data/Horário</th>
                            <th>Status</th>
                            <th>Compareceu</th>
                            <th>Data Agendamento</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $agendamentos = $wpdb->get_results("
                            SELECT p.Nome, ah.DataReal, ah.HoraReal, ah.IdStatusAgendamento, 
                                   ah.Compareceu, ah.DataRealizacaoAgendamento
                            FROM sa_agendamentos_horarios ah
                            JOIN sa_agendamentos_provas p ON p.Id = ah.IdProva
                            WHERE ah.UsuarioAgendado = " . get_current_user_id() . "
                            ORDER BY ah.DataReal, ah.HoraReal
                        ");
                        
                        foreach($agendamentos as $ag) {
                            echo "<tr>
                                <td>{$ag->Nome}</td>
                                <td>" . date('d/m/Y H:i', strtotime($ag->DataReal . ' ' . $ag->HoraReal)) . "</td>
                                <td>" . ($ag->IdStatusAgendamento == 1 ? 'Agendado' : 'Confirmado') . "</td>
                                <td>" . ($ag->Compareceu ? 'Sim' : 'Não') . "</td>
                                <td>" . date('d/m/Y H:i', strtotime($ag->DataRealizacaoAgendamento)) . "</td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Formulário de agendamento -->
        <div class="card">
            <div class="card-header">
                <h5>Novo Agendamento</h5>
            </div>
            <div class="card-body">
                <form id="formAgendamento">
                    <div class="mb-3">
                        <label for="prova" class="form-label">Prova:</label>
                        <select id="prova" class="form-select" required>
                            <option value="">Selecione</option>
                            <?php
                            $provas = $wpdb->get_results("SELECT Id, Nome FROM sa_agendamentos_provas");
                            foreach($provas as $prova) {
                                echo "<option value='{$prova->Id}'>{$prova->Nome}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="unidade" class="form-label">Unidade:</label>
                        <select id="unidade" class="form-select" required>
                            <option value="">Selecione</option>
                            <?php
                            $unidades = $wpdb->get_results("SELECT IdUnidade, Nome FROM unidades WHERE Ativo = 1");
                            foreach($unidades as $unidade) {
                                echo "<option value='{$unidade->IdUnidade}'>{$unidade->Nome}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="data" class="form-label">Data:</label>
                        <input type="text" id="data" class="form-control" required placeholder="Selecione uma data" readonly>
                    </div>
                    
                    <div class="mb-3">
                        <label for="horario" class="form-label">Horário:</label>
                        <select id="horario" class="form-select" required>
                            <option value="">Selecione a data primeiro</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Confirmar Agendamento</button>
                </form>
                
                <div id="mensagem" class="mt-4"></div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $(document).ready(function() {
            // Carregar datas disponíveis ao selecionar unidade
            $("#unidade").on("change", function() {
                const unidade = $(this).val();
                if (unidade) {
                    // Simular datas disponíveis (próximos 30 dias úteis)
                    const datas = [];
                    const hoje = new Date();
                    for(let i = 1; i <= 30; i++) {
                        const data = new Date(hoje);
                        data.setDate(hoje.getDate() + i);
                        if(data.getDay() !== 0 && data.getDay() !== 6) { // Não domingo nem sábado
                            datas.push(data.toISOString().split('T')[0]);
                        }
                    }
                    
                    flatpickr("#data", {
                        dateFormat: "Y-m-d",
                        enable: datas,
                        onChange: function(selectedDates, dateStr) {
                            $("#horario").html('<option value="">Carregando horários...</option>');
                            
                            // Simular horários disponíveis
                            const horarios = ['08:00', '10:00', '14:00', '16:00'];
                            let options = '<option value="">Selecione</option>';
                            horarios.forEach(h => {
                                options += `<option value="${h}">${h}</option>`;
                            });
                            $("#horario").html(options);
                        }
                    });
                }
            });

            // Submeter agendamento
            $("#formAgendamento").on("submit", function(e) {
                e.preventDefault();
                
                const dados = {
                    prova: $("#prova").val(),
                    unidade: $("#unidade").val(),
                    data: $("#data").val(),
                    horario: $("#horario").val()
                };
                
                $.post("salvar-agendamento-local.php", dados)
                .done(function(response) {
                    const res = JSON.parse(response);
                    if(res.sucesso) {
                        Swal.fire('Sucesso!', res.mensagem, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Erro!', res.mensagem, 'error');
                    }
                })
                .fail(function() {
                    Swal.fire('Erro!', 'Erro na solicitação', 'error');
                });
            });
        });
    </script>
</body>
</html>