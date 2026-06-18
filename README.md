# HyperF Users API

Projeto de estudo do framework **HyperF** (PHP + Swoole) com Docker e MySQL.

## Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado e rodando

## Como rodar

```bash
cd Projetos/hyperf
docker-compose up
```

Na primeira execução, o Docker irá:
1. Baixar as imagens (HyperF + MySQL)
2. Rodar `composer install` automaticamente
3. Aguardar o MySQL subir
4. Rodar as migrations (criação da tabela `users`)
5. Iniciar o servidor HyperF na porta **9501**

A API estará disponível em: **http://localhost:9501**

---

## Endpoints

| Método | URL              | Descrição                    |
|--------|------------------|------------------------------|
| GET    | `/`              | Health check                 |
| GET    | `/users`         | Listar todos os usuários     |
| POST   | `/users`         | Criar novo usuário           |
| GET    | `/users/{id}`    | Buscar usuário por ID        |
| PUT    | `/users/{id}`    | Atualizar usuário            |
| DELETE | `/users/{id}`    | Remover usuário              |

---

## Exemplos de uso (curl)

### Criar usuário
```bash
curl -X POST http://localhost:9501/users \
  -H "Content-Type: application/json" \
  -d '{"name":"João Silva","email":"joao@example.com","password":"senha123","phone":"11999999999"}'
```

### Listar usuários
```bash
curl http://localhost:9501/users
```

### Listar com paginação
```bash
curl "http://localhost:9501/users?per_page=5"
```

### Buscar por ID
```bash
curl http://localhost:9501/users/1
```

### Atualizar usuário
```bash
curl -X PUT http://localhost:9501/users/1 \
  -H "Content-Type: application/json" \
  -d '{"name":"João Atualizado","phone":"11888888888"}'
```

### Deletar usuário
```bash
curl -X DELETE http://localhost:9501/users/1
```

---

## Tabela `users`

| Coluna       | Tipo         | Descrição                     |
|-------------|--------------|-------------------------------|
| id           | bigint       | PK auto-incremento            |
| name         | varchar(100) | Nome completo                 |
| email        | varchar(150) | E-mail único                  |
| password     | varchar(255) | Senha em hash bcrypt          |
| phone        | varchar(20)  | Telefone (opcional)           |
| active       | boolean      | Usuário ativo (padrão: true)  |
| created_at   | timestamp    | Data de criação               |
| updated_at   | timestamp    | Data de atualização           |

---

## Estrutura do projeto

```
hyperf/
├── Dockerfile
├── docker-compose.yml
├── composer.json
├── .env
├── bin/
│   └── hyperf.php              # Ponto de entrada da aplicação
├── config/
│   ├── container.php           # Container de injeção de dependência
│   ├── config.php              # Configuração geral
│   ├── routes.php              # Definição de rotas
│   └── autoload/
│       ├── databases.php       # Configuração do MySQL
│       ├── server.php          # Configuração do servidor Swoole
│       ├── logger.php          # Configuração de logs
│       └── exceptions.php      # Handlers de exceção
├── app/
│   ├── Controller/
│   │   └── UsersController.php # Recebe requests HTTP
│   ├── Service/
│   │   └── UsersService.php    # Regras de negócio
│   ├── Repository/
│   │   └── UserRepository.php  # Acesso ao banco de dados
│   ├── Model/
│   │   └── User.php            # Modelo Eloquent
│   └── Exception/Handler/
│       └── AppExceptionHandler.php
├── migrations/
│   └── 2024_01_01_..._create_users_table.php
├── docker/
│   ├── entrypoint.sh           # Script de inicialização automática
│   └── mysql/init.sql
├── runtime/                    # Arquivos gerados pelo HyperF (cache)
└── storage/logs/               # Logs da aplicação
```

## Parar o projeto

```bash
docker-compose down
```

Para remover também os dados do MySQL:

```bash
docker-compose down -v
```
