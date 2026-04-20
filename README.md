# Teste Técnico: Desenvolvedor Full Stack (PHP)

## Objetivo
O objetivo deste desafio é avaliar sua capacidade de construir uma aplicação robusta do zero utilizando PHP Puro, sem o auxílio de frameworks (Laravel, Symfony, etc.). Analisaremos sua compreensão de arquitetura, segurança, manipulação de dados com PostgreSQL e organização de ambiente com Docker.

## Instruções Gerais
Você deve implementar uma aplicação web para gerenciamento de clientes e usuários, garantindo a separação de responsabilidades (ex: MVC ou Pattern similar) e seguindo as boas práticas da PSR.

## Requisitos Funcionais

### 1. Autenticação e Gestão de Usuários (ACL) Diferente dos clientes, os Usuários são quem acessam o sistema administrativo.

- CRUD de Usuários: Cadastro de administradores do sistema.
- Roles (Papéis): Cada usuário deve ter um nível de acesso (Ex: Admin e Editor).
- Admin: Pode criar, editar e excluir qualquer registro.
- Editor: Pode apenas visualizar e editar, mas não excluir.
- Login: Sistema de autenticação seguro (Session-based) com proteção contra ataques de força bruta.
- Bloqueio: Usuários com status "Desativado" não podem realizar login.

### 2. CRUD de Clientes
- Campos: Nome, E-mail, CPF/CNPJ, Telefone, Data de Nascimento e Status (Ativo/Inativo).
- Regra de Negócio: Um cliente é identificado de forma única pelo E-mail ou CPF/CNPJ.
- Status: Se um cliente for "Desativado", ele deve permanecer na base, mas ser sinalizado visualmente na listagem.
- Segurança: Implementação de Google reCAPTCHA no formulário de cadastro de clientes.

### 3. Listagem e Interface
Para todos os CRUDs (Usuários e Clientes):

- Paginação: Limite de 20 itens por página.
- Filtros e Ordenação: Deve ser possível ordenar por qualquer coluna (asc/desc) e filtrar por nome ou status.
- Validação: Validação de campos obrigatórios e formatos de dados (Server-side e Client-side).

## Requisitos Técnicos

### Tecnologia e Ambiente
- Linguagem: PHP 8.x (Nativo/Puro).
- Banco de Dados: PostgreSQL.
- Frontend: HTML5, CSS3 e JavaScript (pode usar Bootstrap, Tailwind ou CSS/Sass puro).
- Infraestrutura: Utilizar Docker para subir o ambiente (`PHP-FPM`, `Nginx/Apache` e `PostgreSQL`).

### Banco de Dados
- Como não há Migrations de framework, você deve fornecer um script SQL (`setup.sql` ou `init.sql`) para a criação das tabelas e inserção de um usuário administrador inicial (Seed).
- O uso de PDO é obrigatório para evitar SQL Injection.

### Arquitetura Sugerida
Mesmo sem framework, espera-se uma organização profissional:

- Uso de Composer apenas para Autoload (`PSR-4`) e eventuais bibliotecas auxiliares (ex: `Dotenv` ou `reCAPTCHA SDK`).

- Separação de pastas: `public/`, `src/`, `views/`, `config/`.

### Bônus (Diferencial)
- API Rest JSON: Endpoints para os CRUDs operarem via AJAX.
- Deleção em massa: Seleção de múltiplos itens via checkbox para exclusão.
- Customização: Permitir que o usuário escolha a quantidade de itens por página (10, 20, 50).
- Testes: Implementação de testes unitários com PHPUnit.

### O que será analisado
- Organização do Código: Separação de lógica de negócio e apresentação.
- Segurança: Tratamento de senhas (`password_hash`), proteção contra XSS e SQL Injection.
- Domínio da Linguagem: Uso correto de tipos, classes e métodos do PHP.
- Manipulação de Erros: Exibição amigável de erros e logs.
- Docker: Facilidade para subir o projeto.

## Entrega
1. Faça um fork deste repositório.
2. Crie uma branch com o seu nome completo.
3. O README.md deve conter as instruções de:
    - Como buildar os containers Docker.
    - Como configurar as credenciais do reCAPTCHA (arquivo `.env`).
    - Credenciais padrão para o primeiro acesso ao sistema.
4. Envie o Pull Request após finalizar.

### Boa sorte!
