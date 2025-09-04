# Teste do Controle de Acesso por Unidade

## Implementação Realizada

### 1. LoginForm Atualizado
- Armazena `usuario_unidade_id` e `usuario_unidade_nome` na sessão
- Permite login com diferentes perfis (admin/gestor)

### 2. AgendamentoForm
- **Gestores**: Só podem criar agendamentos para sua unidade
- **Administradores**: Podem criar para qualquer unidade
- Campo unidade fica bloqueado para gestores

### 3. AgendamentoList
- **Gestores**: Só visualizam agendamentos de sua unidade
- **Administradores**: Visualizam todos os agendamentos
- Filtro aplicado automaticamente no método `onReload()`

## Como Testar

### 1. Login como Gestor SP
```
Email: gestor.sp@tacrt.com
Senha: 123456
```
- Deve ver apenas agendamentos da unidade São Paulo
- Ao criar novo agendamento, unidade fica pré-selecionada como São Paulo

### 2. Login como Gestor RJ  
```
Email: gestor.rj@tacrt.com
Senha: 123456
```
- Deve ver apenas agendamentos da unidade Rio de Janeiro
- Ao criar novo agendamento, unidade fica pré-selecionada como Rio de Janeiro

### 3. Login como Admin
```
Email: admin@tacrt.com
Senha: 123456
```
- Vê todos os agendamentos de todas as unidades
- Pode criar agendamentos para qualquer unidade

## Código Implementado

### Filtro no AgendamentoList:
```php
// Filtrar por unidade do gestor
$usuario_unidade_id = TSession::getValue('usuario_unidade_id');
$usuario_perfil = TSession::getValue('usuario_perfil');

if ($usuario_perfil == 'gestor' && $usuario_unidade_id) {
    $criteria->add(new TFilter('unidade_id', '=', $usuario_unidade_id));
}
```

### Controle no AgendamentoForm:
```php
if ($usuario_perfil == 'gestor' && $usuario_unidade_id) {
    $unidade_id->addItems([$usuario_unidade_id => TSession::getValue('usuario_unidade_nome')]);
    $unidade_id->setValue($usuario_unidade_id);
    $unidade_id->setEditable(FALSE);
}
```

## Resultado Esperado
- Gestores só conseguem ver e gerenciar agendamentos de sua própria unidade
- Administradores têm acesso completo a todas as unidades
- Interface se adapta automaticamente baseada no perfil do usuário
