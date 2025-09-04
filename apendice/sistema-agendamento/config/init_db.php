<?php
require_once 'database.php';

// Criar tabelas
$tables = [
    "CREATE TABLE IF NOT EXISTS unidades (
        IdUnidade INTEGER PRIMARY KEY,
        Nome TEXT NOT NULL,
        Ativo INTEGER DEFAULT 1
    )",
    
    "CREATE TABLE IF NOT EXISTS sa_agendamentos_salas (
        Id INTEGER PRIMARY KEY AUTOINCREMENT,
        Nome TEXT NOT NULL,
        QuantidadeComputadores INTEGER NOT NULL,
        Unidade INTEGER,
        FOREIGN KEY (Unidade) REFERENCES unidades(IdUnidade)
    )",
    
    "CREATE TABLE IF NOT EXISTS sa_agendamentos_provas (
        Id INTEGER PRIMARY KEY,
        Nome TEXT NOT NULL
    )",
    
    "CREATE TABLE IF NOT EXISTS sa_agendamentos (
        Id INTEGER PRIMARY KEY AUTOINCREMENT,
        IdUnidade INTEGER,
        IdSala INTEGER,
        Ano INTEGER,
        Mes INTEGER,
        QuantidadeComputadores INTEGER,
        FOREIGN KEY (IdUnidade) REFERENCES unidades(IdUnidade),
        FOREIGN KEY (IdSala) REFERENCES sa_agendamentos_salas(Id)
    )",
    
    "CREATE TABLE IF NOT EXISTS sa_agendamentos_horarios (
        Id INTEGER PRIMARY KEY AUTOINCREMENT,
        IdAgendamento INTEGER,
        DataReal DATE,
        HoraReal TIME,
        UsuarioAgendado INTEGER,
        IdStatusAgendamento INTEGER DEFAULT 1,
        IdStatusProva INTEGER,
        IdProva INTEGER,
        Compareceu INTEGER DEFAULT 0,
        Cancelado INTEGER DEFAULT 0,
        DataRealizacaoAgendamento DATETIME,
        FOREIGN KEY (IdAgendamento) REFERENCES sa_agendamentos(Id),
        FOREIGN KEY (IdProva) REFERENCES sa_agendamentos_provas(Id)
    )",
    
    "CREATE TABLE IF NOT EXISTS usuarios (
        ID INTEGER PRIMARY KEY,
        display_name TEXT,
        user_email TEXT,
        cpf TEXT
    )",
    
    "CREATE TABLE IF NOT EXISTS sa_usuario_ambiente (
        IdUsuarioAmbiente INTEGER PRIMARY KEY AUTOINCREMENT,
        IdAmbiente INTEGER,
        IdUsuario INTEGER
    )"
];

foreach($tables as $sql) {
    $pdo->exec($sql);
}

// Inserir dados de exemplo
$insert_data = [
    "INSERT OR IGNORE INTO unidades (IdUnidade, Nome) VALUES 
        (1, 'Unidade São Paulo'),
        (2, 'Unidade Rio de Janeiro'),
        (3, 'Unidade Belo Horizonte')",
    
    "INSERT OR IGNORE INTO sa_agendamentos_salas (Nome, QuantidadeComputadores, Unidade) VALUES 
        ('Sala A', 20, 1),
        ('Sala B', 15, 1),
        ('Sala C', 25, 2),
        ('Sala D', 18, 3)",
    
    "INSERT OR IGNORE INTO sa_agendamentos_provas (Id, Nome) VALUES 
        (17, 'Prova ANTT - Condutor'),
        (18, 'Prova ANTT - Instrutor')",
    
    "INSERT OR IGNORE INTO usuarios (ID, display_name, user_email, cpf) VALUES 
        (1, 'Admin Sistema', 'admin@sistema.com', '12345678901'),
        (2, 'João Silva', 'joao@email.com', '98765432100'),
        (3, 'Maria Santos', 'maria@email.com', '11122233344')",
    
    "INSERT OR IGNORE INTO sa_usuario_ambiente (IdAmbiente, IdUsuario) VALUES 
        (11, 1),
        (17, 1)"
];

foreach($insert_data as $sql) {
    $pdo->exec($sql);
}

echo "Banco de dados inicializado com sucesso!";
?>