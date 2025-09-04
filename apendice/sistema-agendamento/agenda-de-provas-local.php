<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Provas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Agenda de Provas</h2>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <form class="row g-3">
                    <div class="col-md-8">
                        <label for="unidade" class="form-label">Unidade:</label>
                        <select name="unidade" id="unidade" class="form-select">
                            <option value="">SELECIONE</option>
                            <?php
                            $unidades = $wpdb->get_results("SELECT IdUnidade, Nome FROM unidades WHERE Ativo = 1");
                            foreach($unidades as $unidade) {
                                echo "<option value='{$unidade->IdUnidade}'>{$unidade->Nome}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="button" id="agendar-agora" class="btn btn-success">Agendar Candidato Agora</button>
                    </div>
                </form>
            </div>
        </div>

        <div id="lista-agenda-de-provas">
            <div class="card">
                <div class="card-header">
                    <h5>Agendamentos por Unidade</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Horário</th>
                                <th>Prova</th>
                                <th>Candidato</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="tabela-agendamentos">
                            <tr>
                                <td colspan="6" class="text-center">Selecione uma unidade para ver os agendamentos</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Agendar Candidato -->
    <div class="modal fade" id="modalAgendarCandidato" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Agendar Candidato</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formAgendarCandidato">
                        <div class="mb-3">
                            <label class="form-label">Unidade:</label>
                            <select name="unidade_modal" class="form-select" required>
                                <option value="">SELECIONE</option>
                                <?php
                                foreach($unidades as $unidade) {
                                    echo "<option value='{$unidade->IdUnidade}'>{$unidade->Nome}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Prova:</label>
                            <select name="prova" class="form-select" required>
                                <option value="">SELECIONE</option>
                                <?php
                                $provas = $wpdb->get_results("SELECT Id, Nome FROM sa_agendamentos_provas");
                                foreach($provas as $prova) {
                                    echo "<option value='{$prova->Id}'>{$prova->Nome}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">CPF:</label>
                            <input type="text" name="cpf" class="form-control cpf" maxlength="14" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Nome do Candidato:</label>
                            <input type="text" name="nome_candidato" class="form-control" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Data:</label>
                            <input type="date" name="data" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Horário:</label>
                            <select name="horario" class="form-select" required>
                                <option value="">Selecione a data primeiro</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Status Pagamento:</label>
                            <select name="status" class="form-select" required>
                                <option value="1">Agendado (Não Pago)</option>
                                <option value="2">Agendado (Pago)</option>
                                <option value="3">Agendado (Gratuito)</option>
                            </select>
                        </div>
                        
                        <input type="hidden" name="usuario_id">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" id="salvar-agendamento" class="btn btn-primary">Salvar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('.cpf').mask('000.000.000-00');
            
            // Carregar agendamentos por unidade
            $('#unidade').on('change', function() {
                const unidade = $(this).val();
                if (unidade) {
                    $.get('listar-agendamentos-local.php', {unidade: unidade})
                    .done(function(data) {
                        $('#tabela-agendamentos').html(data);
                    });
                } else {
                    $('#tabela-agendamentos').html('<tr><td colspan="6" class="text-center">Selecione uma unidade</td></tr>');
                }
            });
            
            // Abrir modal agendar candidato
            $('#agendar-agora').on('click', function() {
                $('#modalAgendarCandidato').modal('show');
            });
            
            // Buscar candidato por CPF
            $('.cpf').on('blur', function() {
                const cpf = $(this).val().replace(/\D/g, '');
                if (cpf.length === 11) {
                    // Simular busca de candidato
                    $('input[name="nome_candidato"]').val('Candidato Teste - CPF: ' + $(this).val());
                    $('input[name="usuario_id"]').val('2');
                }
            });
            
            // Carregar horários ao selecionar data
            $('input[name="data"]').on('change', function() {
                const horarios = ['08:00', '10:00', '14:00', '16:00'];
                let options = '<option value="">Selecione</option>';
                horarios.forEach(h => {
                    options += `<option value="${h}">${h}</option>`;
                });
                $('select[name="horario"]').html(options);
            });
            
            // Salvar agendamento
            $('#salvar-agendamento').on('click', function() {
                const form = $('#formAgendarCandidato');
                const dados = {
                    unidade: form.find('[name="unidade_modal"]').val(),
                    prova: form.find('[name="prova"]').val(),
                    cpf: form.find('[name="cpf"]').val(),
                    data: form.find('[name="data"]').val(),
                    horario: form.find('[name="horario"]').val(),
                    status: form.find('[name="status"]').val(),
                    usuario_id: form.find('[name="usuario_id"]').val()
                };
                
                $.post('salvar-agendamento-admin-local.php', dados)
                .done(function(response) {
                    const res = JSON.parse(response);
                    if (res.sucesso) {
                        Swal.fire('Sucesso!', res.mensagem, 'success');
                        $('#modalAgendarCandidato').modal('hide');
                        $('#unidade').trigger('change');
                    } else {
                        Swal.fire('Erro!', res.mensagem, 'error');
                    }
                });
            });
        });
    </script>
</body>
</html>