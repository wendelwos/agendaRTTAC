<?php
echo "<h2>Teste do Banco de Dados</h2>";

try {
    $pdo = new PDO('sqlite:app/database/agendamento.db');
    echo "✅ Conexão OK<br>";
    
    // Verificar tabelas existentes
    $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll();
    echo "<h3>Tabelas existentes:</h3>";
    foreach ($tables as $table) {
        echo "- " . $table['name'] . "<br>";
    }
    
    // Criar tabelas se não existirem
    echo "<h3>Criando tabelas...</h3>";
    
    $pdo->exec("DROP TABLE IF EXISTS agendamentos");
    $pdo->exec("DROP TABLE IF EXISTS agenda");
    $pdo->exec("DROP TABLE IF EXISTS unidades");
    
    $pdo->exec("CREATE TABLE unidades (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT NOT NULL,
        ativo INTEGER DEFAULT 1
    )");
    echo "✅ Tabela unidades criada<br>";
    
    $pdo->exec("CREATE TABLE agenda (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        unidade_id INTEGER,
        data_agenda DATE NOT NULL,
        horario TIME NOT NULL,
        vagas INTEGER DEFAULT 10,
        ativo INTEGER DEFAULT 1
    )");
    echo "✅ Tabela agenda criada<br>";
    
    $pdo->exec("CREATE TABLE agendamentos (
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
    echo "✅ Tabela agendamentos criada<br>";
    
    // Inserir dados de teste
    $pdo->exec("INSERT INTO unidades (nome, ativo) VALUES 
        ('TACRT São Paulo - Centro', 1),
        ('TACRT São Paulo - Zona Sul', 1),
        ('TACRT Rio de Janeiro - Centro', 1)");
    echo "✅ Unidades inseridas<br>";
    
    $hoje = date('Y-m-d');
    $amanha = date('Y-m-d', strtotime('+1 day'));
    
    $pdo->exec("INSERT INTO agenda (unidade_id, data_agenda, horario, vagas, ativo) VALUES 
        (1, '{$hoje}', '08:00', 5, 1),
        (1, '{$amanha}', '14:00', 10, 1),
        (2, '{$amanha}', '09:00', 8, 1)");
    echo "✅ Agenda inserida<br>";
    
    echo "<h3>✅ Banco configurado com sucesso!</h3>";
    echo "<p><a href='index.php?class=AgendaList'>Testar Lista de Agenda</a></p>";
    echo "<p><a href='index.php?class=AgendaForm'>Testar Formulário de Agenda</a></p>";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage();
}
?>
