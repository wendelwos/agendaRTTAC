<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Agenda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Cadastrar Agenda</h2>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form id="formCadastrarAgenda">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Unidade:</label>
                            <select name="unidade" class="form-select" required>
                                <option value="">SELECIONE</option>
                                <?php
                                $unidades = $wpdb->get_results("SELECT IdUnidade, Nome FROM unidades WHERE Ativo = 1");
                                foreach($unidades as $unidade) {
                                    echo "<option value='{$unidade->IdUnidade}'>{$unidade->Nome}</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Sala:</label>
                            <select name="sala" class="form-select" required>
                                <option value="">SELECIONE</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Qtd. Computadores:</label>
                            <select name="quantidade_computadores" class="form-select" required>
                                <option value="">SELECIONE</option>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Ano:</label>
                            <select name="ano" class="form-select" required>
                                <option value="">SELECIONE UM ANO</option>
                                <?php
                                $ano_atual = date('Y');
                                for($i = $ano_atual; $i <= $ano_atual + 2; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Mês:</label>
                            <select name="mes" class="form-select" required>
                                <option value="">SELECIONE UM MÊS</option>
                                <?php
                                $meses = [
                                    1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março', 4 => 'Abril',
                                    5 => 'Maio', 6 => 'Junho', 7 => 'Julho', 8 => 'Agosto',
                                    9 => 'Setembro', 10 => 'Outubro', 11 => 'Novembro', 12 => 'Dezembro'
                                ];
                                foreach($meses as $num => $nome) {
                                    echo "<option value='$num'>$nome</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Horários Semanais:</label>
                        <div id="calendario" class="mt-3">
                            <p class="text-muted">Selecione ano e mês para configurar os horários</p>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Cadastrar Agenda</button>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Carregar salas ao selecionar unidade
            $('select[name="unidade"]').on('change', function() {
                const unidade = $(this).val();
                $('select[name="sala"]').html('<option value="">SELECIONE</option>');
                $('select[name="quantidade_computadores"]').html('<option value="">SELECIONE</option>');
                
                if (unidade) {
                    $.get('buscar-salas-local.php', {unidade: unidade})
                    .done(function(data) {
                        $('select[name="sala"]').html(data);
                    });
                }
            });
            
            // Carregar quantidade de computadores ao selecionar sala
            $('select[name="sala"]').on('change', function() {
                const sala = $(this).val();
                const quantidade = $(this).find(':selected').data('quantidade');
                
                $('select[name="quantidade_computadores"]').html('<option value="">SELECIONE</option>');
                
                if (quantidade) {
                    for(let i = 1; i <= quantidade; i++) {
                        $('select[name="quantidade_computadores"]').append(`<option value="${i}">${i}</option>`);
                    }
                }
            });
            
            // Gerar calendário ao selecionar mês
            $('select[name="mes"]').on('change', function() {
                const ano = $('select[name="ano"]').val();
                const mes = $(this).val();
                
                if (ano && mes) {
                    gerarCalendario(ano, mes);
                }
            });
            
            function gerarCalendario(ano, mes) {
                const diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
                const horarios = ['08:00', '10:00', '14:00', '16:00'];
                
                let html = '<div class="table-responsive"><table class="table table-bordered">';
                html += '<thead><tr><th>Dia</th>';
                
                horarios.forEach(h => {
                    html += `<th>${h}</th>`;
                });
                html += '</tr></thead><tbody>';
                
                // Gerar dias do mês
                const diasNoMes = new Date(ano, mes, 0).getDate();
                
                for(let dia = 1; dia <= diasNoMes; dia++) {
                    const data = new Date(ano, mes - 1, dia);
                    const diaSemana = data.getDay();
                    
                    // Pular fins de semana
                    if (diaSemana === 0 || diaSemana === 6) continue;
                    
                    html += `<tr><td><strong>${dia}</strong><br>${diasSemana[diaSemana]}</td>`;
                    
                    horarios.forEach((h, index) => {
                        const id = `horario_${dia}_${index}`;
                        html += `<td><input type="checkbox" name="horarios[]" value="${ano}-${mes.toString().padStart(2,'0')}-${dia.toString().padStart(2,'0')}_${h}" id="${id}"> <label for="${id}">${h}</label></td>`;
                    });
                    
                    html += '</tr>';
                }
                
                html += '</tbody></table></div>';
                $('#calendario').html(html);
            }
            
            // Submeter formulário
            $('#formCadastrarAgenda').on('submit', function(e) {
                e.preventDefault();
                
                const horariosSelecionados = [];
                $('input[name="horarios[]"]:checked').each(function() {
                    horariosSelecionados.push($(this).val());
                });
                
                if (horariosSelecionados.length === 0) {
                    Swal.fire('Atenção!', 'Selecione pelo menos um horário', 'warning');
                    return;
                }
                
                const dados = $(this).serialize() + '&horarios_selecionados=' + JSON.stringify(horariosSelecionados);
                
                $.post('salvar-agenda-local.php', dados)
                .done(function(response) {
                    const res = JSON.parse(response);
                    if (res.sucesso) {
                        Swal.fire('Sucesso!', res.mensagem, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Erro!', res.mensagem, 'error');
                    }
                });
            });
        });
    </script>
</body>
</html>