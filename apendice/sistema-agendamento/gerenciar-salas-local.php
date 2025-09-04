<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Salas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gerenciar Salas</h2>
            <a href="index.php" class="btn btn-secondary">Voltar</a>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <h5>Cadastrar/Editar Sala</h5>
            </div>
            <div class="card-body">
                <form id="formSala">
                    <input type="hidden" name="id">
                    
                    <div class="row mb-3">
                        <div class="col-md-4">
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
                        
                        <div class="col-md-4">
                            <label class="form-label">Nome da Sala:</label>
                            <input type="text" name="sala" class="form-control" required>
                        </div>
                        
                        <div class="col-md-4">
                            <label class="form-label">Qtd. Computadores:</label>
                            <select name="quantidade" class="form-select" required>
                                <option value="">SELECIONE</option>
                                <?php
                                for($i = 1; $i <= 50; $i++) {
                                    echo "<option value='$i'>$i</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <button type="button" id="cancelar-edicao" class="btn btn-secondary" style="display:none;">Cancelar</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Salas Cadastradas</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Unidade</th>
                            <th>Sala</th>
                            <th>Qtd. Computadores</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $salas = $wpdb->get_results("
                            SELECT s.Id, s.Nome, s.QuantidadeComputadores, u.Nome as NomeUnidade
                            FROM sa_agendamentos_salas s
                            JOIN unidades u ON u.IdUnidade = s.Unidade
                            ORDER BY u.Nome, s.Nome
                        ");
                        
                        foreach($salas as $sala) {
                            echo "<tr>
                                <td>{$sala->NomeUnidade}</td>
                                <td>{$sala->Nome}</td>
                                <td>{$sala->QuantidadeComputadores}</td>
                                <td>
                                    <button class='btn btn-sm btn-warning editar-sala' 
                                            data-id='{$sala->Id}' 
                                            data-nome='{$sala->Nome}' 
                                            data-quantidade='{$sala->QuantidadeComputadores}'>
                                        Editar
                                    </button>
                                    <button class='btn btn-sm btn-danger excluir-sala' 
                                            data-id='{$sala->Id}' 
                                            data-nome='{$sala->Nome}'>
                                        Excluir
                                    </button>
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Submeter formulário
            $('#formSala').on('submit', function(e) {
                e.preventDefault();
                
                $.post('salvar-sala-local.php', $(this).serialize())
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
            
            // Editar sala
            $('.editar-sala').on('click', function() {
                const id = $(this).data('id');
                const nome = $(this).data('nome');
                const quantidade = $(this).data('quantidade');
                
                $('input[name="id"]').val(id);
                $('input[name="sala"]').val(nome);
                $('select[name="quantidade"]').val(quantidade);
                $('#cancelar-edicao').show();
                
                $('html, body').animate({
                    scrollTop: $('#formSala').offset().top
                }, 500);
            });
            
            // Cancelar edição
            $('#cancelar-edicao').on('click', function() {
                $('#formSala')[0].reset();
                $('input[name="id"]').val('');
                $(this).hide();
            });
            
            // Excluir sala
            $('.excluir-sala').on('click', function() {
                const id = $(this).data('id');
                const nome = $(this).data('nome');
                
                Swal.fire({
                    title: 'Confirmar exclusão',
                    text: `Deseja excluir a sala "${nome}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sim, excluir',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.post('excluir-sala-local.php', {id: id})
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
                    }
                });
            });
        });
    </script>
</body>
</html>