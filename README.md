# Sistema de Agendamento TAC - RT

Sistema para gerenciamento de agendamentos de provas TAC (Transporte Autônomo de Cargas) e RT (Responsável Técnico).

## Funcionalidades

- **Agendamentos**: Controle completo de datas e horários para provas
- **Candidatos**: Gestão de alunos com validação de CPF
- **Unidades**: Controle por localização
- **Dashboard**: Estatísticas em tempo real
- **Controle de Acesso**: Perfis Admin e Gestor
- **Relatórios**: Comparecimento e status dos agendamentos

## Tipos de Prova

### TAC - Transporte Autônomo de Cargas
Certificação para profissionais que atuam no transporte rodoviário de cargas por conta própria ou mediante remuneração.

### RT - Responsável Técnico
Certificação para profissionais que assumem a responsabilidade técnica por empresas de transporte.

## Tecnologias

- **Framework**: Adianti Framework 7.x
- **Banco de Dados**: SQLite
- **Frontend**: Bootstrap + FontAwesome
- **Backend**: PHP 7.4+

## Instalação

1. Clone o repositório
2. Configure o servidor web (Apache/Nginx)
3. Acesse o sistema via navegador
4. Execute "Inicializar Sistema" no menu para criar as tabelas
5. Use as credenciais padrão para login

## Usuários Padrão

- **Admin**: admin@tacrt.com / 123456
- **Gestor SP**: gestor.sp@tacrt.com / 123456
- **Gestor RJ**: gestor.rj@tacrt.com / 123456

## Estrutura do Projeto

```
app/
├── control/          # Controllers
├── model/           # Models
├── resources/       # Templates HTML
└── config/          # Configurações

lib/                 # Adianti Framework
vendor/              # Dependências
```

## Licença

Este projeto é de uso interno.
