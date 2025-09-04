# Sistema de Agendamento de Provas - Versão Local

## Instalação e Configuração

### Pré-requisitos
- XAMPP ou servidor web com PHP 7.4+
- Extensão SQLite habilitada no PHP

### Passos para instalação:

1. **Copie os arquivos** para a pasta `htdocs/sistema-agendamento/` do XAMPP

2. **Inicie o Apache** no painel do XAMPP

3. **Acesse o sistema** em: `http://localhost/sistema-agendamento/`

4. **Inicialize o banco de dados** clicando no botão "Inicializar Banco de Dados" na página inicial

## Funcionalidades Disponíveis

### Área Administrativa
- **Gerenciar Salas**: Cadastrar, editar e excluir salas por unidade
- **Cadastrar Agenda**: Criar calendários de horários disponíveis
- **Agenda de Provas**: Visualizar e gerenciar agendamentos existentes
- **Agendar Candidato**: Agendar provas para candidatos específicos

### Área do Candidato
- **Agendar Prova**: Interface para autoagendamento
- **Visualizar Agendamentos**: Consultar agendamentos existentes

## Dados de Exemplo

O sistema vem com dados pré-configurados:

### Unidades:
- Unidade São Paulo
- Unidade Rio de Janeiro  
- Unidade Belo Horizonte

### Provas:
- Prova ANTT - Condutor
- Prova ANTT - Instrutor

### Salas:
- Sala A (20 computadores) - São Paulo
- Sala B (15 computadores) - São Paulo
- Sala C (25 computadores) - Rio de Janeiro
- Sala D (18 computadores) - Belo Horizonte

## Fluxo de Uso

1. **Administrador** acessa "Gerenciar Salas" e cadastra salas se necessário
2. **Administrador** acessa "Cadastrar Agenda" e cria horários disponíveis
3. **Candidato** acessa "Agendar Prova" e seleciona prova, unidade, data e horário
4. **Administrador** pode visualizar todos os agendamentos em "Agenda de Provas"

## Estrutura de Arquivos

```
sistema-agendamento/
├── config/
│   ├── database.php          # Configuração do SQLite
│   └── init_db.php          # Inicialização do banco
├── database/
│   └── agendamentos.db      # Banco SQLite (criado automaticamente)
├── index.php               # Página inicial
├── agendar-prova-local.php # Agendamento para candidatos
├── agenda-de-provas-local.php # Gestão de agendamentos
├── cadastrar-agenda-local.php # Cadastro de horários
├── gerenciar-salas-local.php # Gestão de salas
└── [outros arquivos de apoio]
```

## Tecnologias Utilizadas

- **Backend**: PHP com SQLite
- **Frontend**: Bootstrap 5, jQuery, SweetAlert2
- **Banco**: SQLite (arquivo local)

## Observações

- O sistema simula um usuário logado (ID = 1)
- Não há autenticação real implementada
- Os dados são persistidos no arquivo SQLite local
- Interface responsiva e moderna com Bootstrap 5