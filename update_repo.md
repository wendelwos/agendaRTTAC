# Comandos para Atualizar o Repositório

Execute estes comandos na pasta do projeto:

## 1. Inicializar Git (se necessário)
```bash
git init
```

## 2. Adicionar o repositório remoto
```bash
git remote add origin https://github.com/wendelwos/agendaRTTAC.git
```

## 3. Criar branch principal
```bash
git checkout -b main
```

## 4. Adicionar todos os arquivos
```bash
git add .
```

## 5. Fazer commit
```bash
git commit -m "Sistema completo TAC-RT com Adianti Framework

- Dashboard com estatísticas
- Controle de acesso por perfil (Admin/Gestor)
- Gestão de agendamentos TAC e RT
- Cadastro de alunos com validação CPF
- Sistema de unidades
- Interface responsiva
- Banco SQLite integrado"
```

## 6. Forçar push (apaga tudo do repositório e sobe novo)
```bash
git push -f origin main
```

## Alternativa: Limpar histórico primeiro
Se quiser limpar todo o histórico:

```bash
# Remove pasta .git
rm -rf .git

# Reinicia git
git init
git remote add origin https://github.com/wendelwos/agendaRTTAC.git
git checkout -b main
git add .
git commit -m "Sistema TAC-RT completo"
git push -f origin main
```

## Estrutura que será enviada:
- ✅ Código fonte completo
- ✅ Framework Adianti
- ✅ Configurações
- ✅ README.md atualizado
- ✅ .gitignore configurado
- ❌ Bancos de dados (ignorados)
- ❌ Arquivos temporários
