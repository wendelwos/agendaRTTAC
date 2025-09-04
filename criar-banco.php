<?php
try {
    $pdo = new PDO('sqlite:app/database/agendamento.db');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Criar tabelas
    $pdo->exec("CREATE TABLE IF NOT EXISTS unidades (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        ativo INTEGER DEFAULT 1
    )");
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS agendamentos (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        unidade_id INTEGER,
        candidato_nome TEXT NOT NULL,
        candidato_cpf TEXT NOT NULL,
        prova TEXT NOT NULL,
        data_agendamento DATE NOT NULL,
        horario TIME NOT NULL,
        status TEXT DEFAULT 'Agendado',
        compareceu INTEGER DEFAULT 0,
        created_at DATETIME
    )");
    
    // Inserir dados
    $pdo->exec("INSERT OR IGNORE INTO unidades (id, nome) VALUES 
        (1, 'Unidade São Paulo'),
        (2, 'Unidade Rio de Janeiro'),
        (3, 'Unidade Belo Horizonte')");
    
    $pdo->exec("INSERT OR IGNORE INTO agendamentos VALUES 
        (1, 1, 'João Silva', '123.456.789-00', 'ANTT Condutor', '2024-01-15', '08:00', 'Agendado', 0, '2024-01-10 10:00:00'),
        (2, 1, 'Maria Santos', '987.654.321-00', 'ANTT Instrutor', '2024-01-15', '10:00', 'Confirmado', 0, '2024-01-10 11:00:00'),
        (3, 2, 'Pedro Costa', '456.789.123-00', 'ANTT Condutor', '2024-01-16', '14:00', 'Agendado', 0, '2024-01-10 12:00:00')");
    
    echo "Banco criado com sucesso!<br>";
    echo "<a href='index.php?class=AgendamentoList'>Ver Agendamentos</a>";
    
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>