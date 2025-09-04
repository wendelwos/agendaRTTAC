<?php

class InicializarSistema extends TPage
{
    function __construct()
    {
        parent::__construct();
        
        try {
            TTransaction::open('agendamento');
            $conn = TTransaction::get();
            
            // Dropar tabelas se existirem
            $conn->exec("DROP TABLE IF EXISTS agendamentos");
            $conn->exec("DROP TABLE IF EXISTS agenda");
            $conn->exec("DROP TABLE IF EXISTS salas");
            $conn->exec("DROP TABLE IF EXISTS usuarios");
            $conn->exec("DROP TABLE IF EXISTS alunos");
            $conn->exec("DROP TABLE IF EXISTS unidades");
            
            // Criar tabelas
            $conn->exec("CREATE TABLE unidades (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                ativo INTEGER DEFAULT 1
            )");
            
            $conn->exec("CREATE TABLE usuarios (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                email TEXT UNIQUE NOT NULL,
                senha TEXT NOT NULL,
                perfil TEXT DEFAULT 'gestor',
                unidade_id INTEGER,
                ativo INTEGER DEFAULT 1
            )");
            
            $conn->exec("CREATE TABLE salas (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                unidade_id INTEGER,
                nome TEXT NOT NULL,
                quantidade_computadores INTEGER DEFAULT 20,
                ativo INTEGER DEFAULT 1
            )");
            
            $conn->exec("CREATE TABLE alunos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nome TEXT NOT NULL,
                cpf TEXT UNIQUE NOT NULL,
                telefone TEXT,
                email TEXT,
                ativo INTEGER DEFAULT 1
            )");
            
            $conn->exec("CREATE TABLE agenda (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                unidade_id INTEGER,
                sala_id INTEGER,
                data_agenda DATE NOT NULL,
                horario TIME NOT NULL,
                vagas INTEGER DEFAULT 10,
                ativo INTEGER DEFAULT 1
            )");
            
            $conn->exec("CREATE TABLE agendamentos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                agenda_id INTEGER,
                unidade_id INTEGER,
                sala_id INTEGER,
                candidato_nome TEXT NOT NULL,
                candidato_cpf TEXT NOT NULL,
                prova TEXT NOT NULL,
                data_agendamento DATE NOT NULL,
                horario TIME NOT NULL,
                status TEXT DEFAULT 'Agendado',
                compareceu INTEGER DEFAULT 0,
                created_at DATETIME
            )");
            
            // Inserir unidades
            $conn->exec("INSERT INTO unidades (nome, ativo) VALUES 
                ('TACRT São Paulo - Centro', 1),
                ('TACRT São Paulo - Zona Sul', 1),
                ('TACRT Rio de Janeiro - Centro', 1)");
            
            // Inserir usuários
            $conn->exec("INSERT INTO usuarios (nome, email, senha, perfil, unidade_id, ativo) VALUES 
                ('Administrador', 'admin@tacrt.com', '" . md5('123456') . "', 'admin', NULL, 1),
                ('Gestor São Paulo', 'gestor.sp@tacrt.com', '" . md5('123456') . "', 'gestor', 1, 1),
                ('Gestor Rio de Janeiro', 'gestor.rj@tacrt.com', '" . md5('123456') . "', 'gestor', 3, 1)");
            
            // Inserir salas
            $conn->exec("INSERT INTO salas (unidade_id, nome, quantidade_computadores, ativo) VALUES 
                (1, 'Sala A', 20, 1),
                (1, 'Sala B', 15, 1),
                (2, 'Sala C', 25, 1),
                (3, 'Sala D', 18, 1)");
            
            // Inserir alunos de exemplo
            $conn->exec("INSERT INTO alunos (nome, cpf, telefone, email, ativo) VALUES 
                ('João Silva Santos', '123.456.789-00', '(11) 99999-1111', 'joao@email.com', 1),
                ('Maria Oliveira Costa', '987.654.321-00', '(11) 99999-2222', 'maria@email.com', 1),
                ('Pedro Henrique Lima', '456.789.123-00', '(21) 99999-3333', 'pedro@email.com', 1)");
            
            // Inserir agenda com salas
            $hoje = date('Y-m-d');
            $amanha = date('Y-m-d', strtotime('+1 day'));
            
            $conn->exec("INSERT INTO agenda (unidade_id, sala_id, data_agenda, horario, vagas, ativo) VALUES 
                (1, 1, '{$hoje}', '08:00', 20, 1),
                (1, 1, '{$hoje}', '14:00', 20, 1),
                (3, 4, '{$amanha}', '09:00', 18, 1)");
            
            TTransaction::close();
            
            new TMessage('info', 'Sistema inicializado! Use: gestor.sp@tacrt.com / 123456');
            
        } catch (Exception $e) {
            TTransaction::rollback();
            new TMessage('error', 'Erro: ' . $e->getMessage());
        }
        
        $container = new TVBox;
        $container->style = 'width: 100%';
        $container->add(new TXMLBreadCrumb('menu.xml', __CLASS__));
        $container->add('<h3>Sistema Inicializado</h3>');
        $container->add('<p><strong>Gestor SP:</strong> gestor.sp@tacrt.com / 123456</p>');
        $container->add('<p><strong>Gestor RJ:</strong> gestor.rj@tacrt.com / 123456</p>');
        
        parent::add($container);
    }
}