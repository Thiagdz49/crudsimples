# 📋 CRUD de Clientes

Sistema web para gerenciamento de clientes, com operações de **Criar, Ler, Atualizar e Excluir (CRUD)**, desenvolvido em **PHP** com banco de dados **MySQL**.

## 🎯 Sobre

Este projeto é uma aplicação web simples que permite gerenciar o cadastro de clientes, oferecendo as quatro operações básicas de manipulação de dados através de uma interface web.

## 🛠️ Tecnologias

- **PHP**
- **MySQL**
- **HTML/CSS**

## ⚙️ Funcionalidades

- ✅ Cadastrar novos clientes
- ✅ Listar todos os clientes cadastrados
- ✅ Editar dados de um cliente
- ✅ Excluir cliente

## 📋 Pré-requisitos

- [PHP](https://www.php.net/downloads) instalado (recomendado 7.4+)
- [MySQL](https://www.mysql.com/downloads/) instalado
- Servidor local, como [XAMPP](https://www.apachefriends.org/) ou [WAMP](https://www.wampserver.com/)

## 🚀 Como rodar o projeto

1. Clone este repositório:
   ```bash
   git clone https://github.com/seu-usuario/crud-clientes.git
   ```
2. Mova a pasta do projeto para o diretório do seu servidor local (ex: `htdocs` no XAMPP).
3. Crie o banco de dados no MySQL e importe o arquivo `.sql` disponível no projeto (ex: `banco.sql`).
4. Configure a conexão com o banco no arquivo de configuração (ex: `config.php`), ajustando usuário, senha e nome do banco.
5. Inicie o Apache e o MySQL pelo painel do XAMPP/WAMP.
6. Acesse pelo navegador:
   ```
   http://localhost/crud-clientes
   ```

## 🗄️ Estrutura do banco de dados

Tabela principal: `clientes`

| Campo      | Tipo         | Descrição              |
|------------|--------------|-------------------------|
| id         | INT (PK)     | Identificador único     |
| nome       | VARCHAR      | Nome do cliente         |
| email      | VARCHAR      | E-mail do cliente       |
| telefone   | VARCHAR      | Telefone de contato     |

*(ajuste a tabela conforme os campos reais do seu projeto)*

## 📂 Estrutura do projeto

```
crud-clientes/
├── config.php
├── index.php
├── cadastrar.php
├── editar.php
├── excluir.php
├── banco.sql
└── README.md
```

## 📄 Licença

Este projeto está sob a licença MIT.

## 👤 Autor

Desenvolvido como projeto de estudo em PHP e MySQL, aplicando o conceito de CRUD e conexão com banco de dados.
