<?php
session_start();
require_once 'config/database.php';

// Simular login simples
if (!isset($_SESSION['user_id'])) {
    $_SESSION['user_id'] = 1;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Agendamento de Provas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="container mt-4">
        <h1>Sistema de Agendamento de Provas</h1>
        
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Área Administrativa</h5>
                    </div>
                    <div class="card-body">
                        <a href="agenda-de-provas-local.php" class="btn btn-primary mb-2 d-block">Agenda de Provas</a>
                        <a href="cadastrar-agenda-local.php" class="btn btn-secondary mb-2 d-block">Cadastrar Agenda</a>
                        <a href="gerenciar-salas-local.php" class="btn btn-info mb-2 d-block">Gerenciar Salas</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5>Área do Candidato</h5>
                    </div>
                    <div class="card-body">
                        <a href="agendar-prova-local.php" class="btn btn-success mb-2 d-block">Agendar Prova</a>
                        <a href="meus-agendamentos-local.php" class="btn btn-warning mb-2 d-block">Meus Agendamentos</a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4">
            <a href="config/init_db.php" class="btn btn-danger">Inicializar Banco de Dados</a>
        </div>
    </div>
</body>
</html>