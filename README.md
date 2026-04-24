# Teste Tecnico - Desenvolvedor Full Stack PHP

Aplicacao web em PHP puro para autenticacao, usuarios e clientes, usando PostgreSQL e Docker.

## Tecnologias

- PHP 8.2
- PostgreSQL 15
- Nginx
- TailwindCSS
- Composer com autoload PSR-4
- PDO

## Como executar

1. Crie um arquivo `.env` na raiz do projeto a partir de `.env.example`.
2. Suba os containers:

```bash
docker-compose up -d --build
```

3. Acesse:

```text
http://localhost:8080
```

4. Para derrubar:

```bash
docker-compose down
```

## Variaveis de ambiente

Exemplo em `.env.example`:

```env
DB_HOST=db
DB_DATABASE=app_db
DB_USERNAME=app_user
DB_PASSWORD=secret
RECAPTCHA_SITE_KEY=your_site_key_here
RECAPTCHA_SECRET_KEY=your_secret_key_here
SESSION_TIMEOUT=1800
```

## Credenciais padrao

```text
Admin
Email: admin@email.com
Senha: 123456

Editor
Email: editor@email.com
Senha: 123456
```

## O que esta implementado no basico

- Login com sessao
- Bloqueio de usuarios inativos
- Rate limiting no login contra forca bruta
- Expiracao de sessao por inatividade
- CRUD de usuarios
- CRUD de clientes
- ACL com perfis Admin e Editor
- Soft delete por status
- Paginacao de 20 itens
- Filtros por nome/email e status
- Ordenacao por colunas principais
- Validacao server-side
- Protecao CSRF em formularios
- Validacao de `id` como inteiro
- Headers HTTP basicos de seguranca
- Integracao com Google reCAPTCHA no cadastro de clientes
- Docker com PHP-FPM, Nginx e PostgreSQL

## Estrutura

```text
project/
  config/
  public/
  src/
  views/
  sql/
```

## Banco de dados

O script inicial esta em:

```text
project/sql/init.sql
```

Ele cria as tabelas e insere os usuarios iniciais.

## Observacoes

- O arquivo `.env` nao deve ser versionado. Use `.env.example` como base.
- O reCAPTCHA precisa ser configurado com chaves validas do Google.
- Para reCAPTCHA com checkbox, crie chaves do tipo `reCAPTCHA v2`.

