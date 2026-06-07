# Sistema de Gerenciamento de Treinos

## Tema

Sistema web para gerenciamento de treinos de academia, desenvolvido em PHP utilizando arquitetura MVC. Professores podem cadastrar exercícios, criar treinos e associá-los aos alunos. Alunos podem visualizar seus treinos e exercícios.

## Integrantes

* Isabela Selbmann Nascimento
* Gabriela SelbmannNascimento
* Leticia Silva Braz

## Credenciais de Teste

### Administrador / Professor

**Usuário:** [joao@gmail.com]
**Senha:** 123456

### Aluno 1
**Usuário:** [valentina@gmail.com]
**Senha:** 123456

### Aluno 2
**Usuário:** [isabela@gmail.com]
**Senha:** 123456

## Funcionalidades
* Login e controle de acesso por perfil
* CRUD de Usuários
* CRUD de Exercícios
* CRUD de Treinos
* Associação de Treinos a Alunos
* Associação de Exercícios a Treinos
* Visualização de treinos pelo aluno
* Sessões, Cookies e Proteção CSRF

## Como Executar
1. Copie a pasta do projeto para o diretório `htdocs` do XAMPP.
2. Inicie os serviços Apache e MySQL no XAMPP.
3. Abra o phpMyAdmin.
4. Crie um banco de dados chamado `academia`.
5. Importe o arquivo `academia.sql`.
6. Verifique as configurações de conexão em `config/database.php`.
7. Acesse no navegador:
    http://localhost/projeto_academia/public/


## Tecnologias Utilizadas
* PHP
* MySQL
* PDO
* HTML5
* CSS3
* Arquitetura MVC