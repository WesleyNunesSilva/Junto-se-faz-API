# Junto Se Faz - API

API REST para criação e consulta de pagamentos, desenvolvida em Laravel 12, utilizando Laravel Sail (Docker + MySQL) e integrada ao gateway de pagamentos Juntos Se Faz Sandbox.

## Tecnologias utilizadas

- PHP 8.5
- Laravel 12
- Laravel Sail
- Docker e Docker Compose
- MySQL 8.4
- Pest 3
- Swagger / OpenAPI
- Juntos Se Faz Sandbox

## Funcionalidades

- Cadastro de clientes.
- Criação de pagamentos via Pix.
- Integração com gateway externo.
- Consulta de pagamentos.
- Listagem paginada de pagamentos.
- Filtros por status e cliente.
- Armazenamento local das transações.
- Documentação interativa com Swagger.
- Testes automatizados com Pest.

## 1. Passos para executar a aplicação localmente

### Pré-requisitos

- Git
- Docker e Docker Compose
- PHP 8.2 ou superior
- Composer

Para utilizar a integração com o gateway, também é necessário possuir um token válido do Juntos Se Faz Sandbox.

### Instalação local

**1. Clone o repositório**

```bash
git clone git@github.com:WesleyNunesSilva/Junto-se-faz-API.git
cd Junto-se-faz-API
```

**2. Instale as dependências do Composer**

```bash
composer install
```

**3. Copie o arquivo `.env.example` para `.env`**

```bash
cp .env.example .env
```

**4. Configure as variáveis de ambiente**

No arquivo `.env`, configure as credenciais do banco de dados e do gateway:

```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=sail
DB_PASSWORD=password

PAYMENT_GATEWAY=juntos_se_faz
JUNTOS_SE_FAZ_BASE_URL=https://www.juntosefaz.com.br/gateway/api/v1
JUNTOS_SE_FAZ_TOKEN=SEU_TOKEN_AQUI
JUNTOS_SE_FAZ_SIMULATED_STATUS=
```

**Importante:** substitua `SEU_TOKEN_AQUI` por um token válido do Sandbox Juntos Se Faz. Não compartilhe suas credenciais.

**5. Suba os contêineres utilizando Laravel Sail**

```bash
./vendor/bin/sail up -d
```

**6. Gere a chave da aplicação**

```bash
./vendor/bin/sail artisan key:generate
```

**7. Execute as migrations**

```bash
./vendor/bin/sail artisan migrate
```

A aplicação estará disponível em `http://localhost`.

## 2. Endpoints disponíveis

Todas as rotas utilizam o prefixo `/api`.

| Método | Endpoint | Descrição |
|---|---|---|
| POST | `/api/customers` | Cadastrar cliente |
| POST | `/api/payments` | Criar pagamento |
| GET | `/api/payments` | Listar pagamentos |
| GET | `/api/payments/{payment}` | Consultar pagamento |

### Cadastro de cliente

**POST** `/api/customers`

Exemplo de requisição:

```json
{
    "name": "Cliente Teste",
    "email": "cliente@teste.com",
    "document": "12345678900"
}
```

### Criação de pagamento

**POST** `/api/payments`

Exemplo de requisição:

```json
{
    "customer_id": 1,
    "amount": 150.00,
    "payment_method": "pix"
}
```

### Listagem de pagamentos

**GET** `/api/payments`

Filtros opcionais:

- `status`: filtra pelo status do pagamento.
- `customer_id`: filtra pelo ID do cliente.

Exemplo:

```http
GET /api/payments?status=pending&customer_id=1
```

A listagem utiliza paginação de 15 registros por página.

### Consulta de pagamento

**GET** `/api/payments/{payment}`

Exemplo:

```http
GET /api/payments/1
```

A consulta utiliza o ID interno do pagamento armazenado no banco de dados local.

## 3. Integração com Juntos Se Faz

A aplicação utiliza o gateway Juntos Se Faz Sandbox para realizar solicitações de criação de pagamentos.

A comunicação é realizada por requisições HTTP autenticadas utilizando Bearer Token.

Após a criação do pagamento, a resposta do gateway é armazenada e utilizada para atualizar as informações da transação no banco de dados local.

Os identificadores interno (`id`) e externo (`external_id`) são armazenados separadamente.

O ambiente Sandbox é destinado a testes e simulações, não representando transações financeiras reais.

### Simulação de status

Para facilitar os testes locais, é possível configurar o status retornado pelo Sandbox através da variável `JUNTOS_SE_FAZ_SIMULATED_STATUS`.

Valores disponíveis:

- `pending`
- `approved`
- `declined`
- `failed`

A simulação é aplicada somente nos ambientes `local` e `testing`.

Para utilizar o comportamento padrão do Sandbox, mantenha a variável vazia.

## 4. Status dos pagamentos

| Status | Descrição |
|---|---|
| `pending` | Pagamento pendente |
| `paid` | Pagamento aprovado |
| `failed` | Pagamento recusado ou com falha |
| `cancelled` | Pagamento cancelado |
| `refunded` | Pagamento reembolsado |

Os status recebidos do gateway são mapeados para os estados internos da aplicação.

## 5. Documentação Swagger

A documentação interativa da API está disponível em:

`http://localhost/api/documentation`

Através dela é possível consultar os endpoints, parâmetros, exemplos de requisição e respostas, além de testar as operações disponíveis.

## 6. Testes automatizados

Os testes foram desenvolvidos utilizando Pest.

As chamadas ao gateway são simuladas nos testes utilizando `Http::fake()`, evitando dependência de serviços externos durante a execução da suíte.

Para executar os testes:

```bash
./vendor/bin/sail artisan test
```

## 7. Tratamento de erros

A API utiliza os seguintes códigos HTTP:

| Código | Descrição |
|---|---|
| 200 | Requisição realizada com sucesso |
| 201 | Recurso criado com sucesso |
| 404 | Recurso não encontrado |
| 422 | Dados inválidos |
| 502 | Falha na comunicação com o gateway |

## Autor

Desenvolvido como desafio técnico utilizando Laravel 12 e integração com o gateway Juntos Se Faz.