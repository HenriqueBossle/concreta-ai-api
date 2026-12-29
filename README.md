# 🏗️ ConcretaAí API

**API para planejamento de concretagens com análise de risco climático.**

O ConcretaAí é um projeto desenvolvido em Laravel que utiliza dados meteorológicos do INMET para auxiliar no planejamento de concretagens, identificando condições climáticas que podem representar riscos durante a execução dos serviços.

A aplicação consulta previsões meteorológicas por município, armazena os dados em cache e calcula um índice de risco com base em regras configuráveis, considerando variáveis como temperatura, chuva e vento.

O objetivo é transformar dados meteorológicos em informações que auxiliem na tomada de decisão no planejamento de obras.

---

## 🎯 Problema

As condições climáticas podem comprometer a execução de concretagens, ocasionando atrasos, desperdícios e retrabalho.

A análise manual das previsões meteorológicas dificulta a identificação antecipada de situações que podem representar riscos para a execução dos serviços.

O ConcretaAí busca automatizar parte desse processo por meio da integração com fontes de dados meteorológicos e de um mecanismo de avaliação de risco.

## 💡 Solução

A aplicação utiliza o código IBGE do município de cada obra para consultar a previsão meteorológica disponibilizada pelo INMET.

Os dados são processados e utilizados pela calculadora de risco, que aplica regras configuráveis para determinar uma pontuação e identificar quais condições ultrapassaram os limites estabelecidos.

O projeto está sendo desenvolvido em etapas, com a proposta de evoluir para uma solução completa de gerenciamento e planejamento de concretagens.

## 🚀 Funcionalidades implementadas

### Etapa 1 — Fundação e integração meteorológica

- [x] Estrutura inicial da aplicação Laravel.
- [x] Modelagem do banco de dados com migrations e relacionamentos.
- [x] Cadastro de obras e concretagens com dados fictícios.
- [x] Configuração de regras de risco climático.
- [x] Integração com a API de previsão meteorológica do INMET.
- [x] Consulta de previsões por código IBGE do município.
- [x] Consulta de estações meteorológicas do INMET.
- [x] Cache de previsões meteorológicas por município.
- [x] Cache de informações das estações meteorológicas.
- [x] Tratamento de requisições HTTP com timeout e retry.
- [x] Tratamento de respostas HTTP com `throw()`.
- [x] Calculadora de risco climático baseada em regras configuráveis.
- [x] Identificação das condições que ultrapassam os limites estabelecidos.
- [x] Testes automatizados da calculadora e da integração.
- [x] Comando Artisan para importação de previsões.
- [x] Agendamento automático da importação diária.

## 🌦️ Cálculo de risco climático

O cálculo de risco é realizado pela classe `RiskCalculatorService`.

A aplicação recebe uma previsão meteorológica e um conjunto de regras configuradas no banco de dados.

Cada regra possui:

| Propriedade | Descrição                                                |
| ----------- | -------------------------------------------------------- |
| `variable`  | Variável meteorológica analisada                         |
| `threshold` | Limite estabelecido para a variável                      |
| `weight`    | Peso adicionado à pontuação quando a condição é atingida |
| `is_active` | Indica se a regra está ativa                             |

O funcionamento consiste em:

1. Percorrer as regras de risco configuradas.
2. Obter o valor da variável correspondente na previsão meteorológica.
3. Comparar o valor encontrado com o limite estabelecido.
4. Adicionar o peso da regra à pontuação quando a condição for atingida.
5. Registrar os motivos que contribuíram para o resultado.

A calculadora retorna uma estrutura contendo:

- `score`: pontuação total de risco.
- `reasons`: lista de condições que contribuíram para a pontuação.

As regras são configuráveis, permitindo modificar limites e pesos sem precisar alterar a implementação da calculadora.

## 🔌 Integração com o INMET

A integração é centralizada na classe `InmetClientService`, responsável por realizar as requisições HTTP à API do Instituto Nacional de Meteorologia.

### Previsão por município

A consulta utiliza o código IBGE do município cadastrado na obra.

**Estratégias utilizadas:**

- `Http::connectTimeout(3)`: limite para estabelecer a conexão.
- `Http::timeout(15)`: limite de duração da requisição.
- `Http::retry(3, 100)`: até três tentativas em caso de falha.
- `throw()`: transforma respostas HTTP de erro em exceções.
- `Cache::remember()`: armazena os resultados temporariamente.

O cache reduz requisições desnecessárias à API externa, evitando consultas repetidas para informações que ainda estão armazenadas.

### Fontes externas

- [INMET — API de previsão meteorológica](https://apiprevmet3.inmet.gov.br/) por cidade
- [INMET — API de estações meteorológicas](https://apitempo.inmet.gov.br/)
- [IBGE — API de localidades](https://servicodados.ibge.gov.br/api/v1/localidades/estados/43/municipios)

## ⏰ Importação agendada de previsões

O projeto possui o comando Artisan `ImportForecasts`, responsável por percorrer as obras cadastradas que possuem código IBGE e importar as previsões meteorológicas dos municípios correspondentes.

Para evitar consultas repetidas ao mesmo município, as obras são agrupadas pelo código IBGE antes da importação.

O comando também trata exceções individualmente, permitindo continuar o processamento dos demais municípios quando ocorre uma falha.

**Agendamento configurado:**

```php
Schedule::command(ImportForecasts::class)
->dailyAt('07:00');
```

A importação é executada diariamente às 07h.

Para executar o agendador durante o desenvolvimento:

```bash
php artisan schedule:work
```

## 🛠️ Tecnologias utilizadas

| Tecnologia          | Utilização                             |
| ------------------- | -------------------------------------- |
| PHP 8.3             | Linguagem de programação               |
| Laravel 13          | Framework back-end                     |
| Eloquent ORM        | Mapeamento objeto-relacional           |
| Laravel HTTP Client | Integração com APIs externas           |
| Laravel Cache       | Armazenamento temporário de dados      |
| Laravel Scheduler   | Agendamento de tarefas                 |
| Pest 4              | Testes automatizados                   |
| MySQL               | Banco de dados na configuração inicial |
| Git e GitHub        | Versionamento de código                |

## 🏛️ Organização do código

O projeto utiliza separação de responsabilidades para facilitar a manutenção e evolução da aplicação.

| Componente              | Responsabilidade                                        |
| ----------------------- | ------------------------------------------------------- |
| `InmetClientService`    | Comunicação com a API do INMET e gerenciamento de cache |
| `RiskCalculatorService` | Cálculo do índice de risco climático                    |
| `ImportForecasts`       | Importação das previsões meteorológicas                 |
| `Models`                | Representação das entidades do sistema                  |
| `Migrations`            | Estrutura e evolução do banco de dados                  |
| `Seeders`               | Inserção de dados fictícios para desenvolvimento        |

## 🔐 API e autenticação

A API utiliza autenticação por token do Laravel Sanctum. As rotas de cadastro e login são públicas; as demais rotas abaixo exigem o token enviado no cabeçalho `Authorization: Bearer <token>`. Os dados de entidades são validados por Form Requests e serializados com API Resources.

| Método | Rota | Acesso | Descrição |
| ------ | ---- | ------ | --------- |
| `POST` | `/api/register` | Público | Cadastra um usuário operador. |
| `POST` | `/api/login` | Público | Autentica e retorna o token de acesso. |
| `GET` | `/api/user` | Autenticado | Retorna os dados do usuário autenticado. |
| `POST` | `/api/logout` | Autenticado | Revoga o token atual. |
| `apiResource` | `/api/users` | Admin | Lista, consulta, cadastra, atualiza e remove usuários. |
| `apiResource` | `/api/constructions` | Admin e operador | Gerencia obras; exclusão é restrita a admin. |
| `GET`, `POST` | `/api/constructions/{construction}/concretings` | Admin e operador | Lista ou cadastra concretagens da obra. |
| `GET`, `PUT/PATCH`, `DELETE` | `/api/concretings/{concreting}` | Admin e operador | Consulta, atualiza ou remove uma concretagem; exclusão é restrita a admin. |
| `GET` | `/api/dashboard/weekly?start=YYYY-MM-DD` | Autenticado | Retorna os dados do painel semanal a partir da data informada. |
| `GET` | `/api/concretings/{concreting}/rescheduling-suggestion` | Autenticado | Busca um turno futuro com risco calculado igual a zero. |

Os endpoints de recursos seguem as rotas REST do Laravel. As rotas de gerenciamento de usuários são limitadas ao perfil `admin`; obras e concretagens têm autorização por policy para os perfis `admin` e `operator`, com remoção restrita ao admin.

O endpoint do painel semanal exige o parâmetro de consulta `start`, no formato `YYYY-MM-DD`. As rotas de listagem e detalhe não recebem parâmetros de consulta específicos; as rotas de criação e atualização validam os campos da entidade e retornam os dados serializados pelo Resource correspondente. Falhas de validação retornam HTTP `422`, e tentativas sem autenticação retornam HTTP `401`.

### Sugestão de reagendamento

`GET /api/concretings/{concreting}/rescheduling-suggestion` não recebe parâmetros adicionais. A resposta inclui o primeiro turno disponível após a concretagem original, dentro dos próximos sete dias, cuja pontuação de risco seja zero. Se não houver avaliação de risco aplicável ou turno elegível, `data` será `null`.

Exemplo de resposta com sugestão:

```json
{
  "message": "Sugestão de reagendamento encontrada.",
  "data": {
    "date": "2026-12-31",
    "shift": "MORNING",
    "score": 0,
    "reasons": []
  }
}
```

Exemplo sem sugestão:

```json
{
  "message": "Nenhuma sugestão de reagendamento disponível.",
  "data": null
}
```

## ⚙️ Como executar o projeto

### Pré-requisitos

- PHP 8.3 ou superior
- Composer
- Extensões PHP exigidas pelo Laravel

### 1. Clone o repositório

```bash
git clone [https://github.com/HenriqueBossle/concreta-ai-api.git](https://github.com/HenriqueBossle/concreta-ai-api.git)
cd concreta-ai-api
```

### 2. Instale as dependências

```bash
composer install
```

### 3. Configure o ambiente

```bash
cp .env.example .env
```

A configuração inicial do repositório utiliza SQLite. Confira as configurações do banco no arquivo `.env`.

### 4. Gere a chave da aplicação

```bash
php artisan key:generate
```

### 5. Execute as migrations e seeders

```bash
php artisan migrate --seed
```

### 6. Inicie a aplicação

```bash
php artisan serve
```

### 7. Execute os testes

```bash
php artisan test
```

### 8. Execute o agendador

Em outro terminal:

```bash
php artisan schedule:work
```

## 🗺️ Status e próximas etapas

### Etapa 2 — API e regras de acesso

| Item | Status | Situação |
| ---- | ------ | -------- |
| **P1 — Controllers, Form Requests e API Resources** | Concluído | Os endpoints usam Form Requests para validação e Resources para serializar os dados de entidades. |
| **P2 — Policies por perfil (operador/admin)** | Concluído para os endpoints existentes | Policies protegem obras e concretagens; o gerenciamento de usuários exige perfil admin. Há testes de autorização por perfil. |
| **P3 — Sugestão de reagendamento para o próximo turno de baixo risco** | Concluído | A sugestão procura, em ordem cronológica, previsões posteriores à concretagem dentro da janela de sete dias e retorna o primeiro turno cujo cálculo tenha `score === 0`, nenhuma regra ativa acionada. |
| **P4 — Testes de feature dos endpoints principais** | Parcial | Os principais fluxos têm testes. A rota de sugestão possui teste HTTP para resposta sem sugestão; o cenário positivo está coberto no serviço, mas ainda falta o teste HTTP correspondente. |
| **P5 — GitHub Actions com Pint e Pest em todo PR** | Concluído | O workflow `.github/workflows/ci.yml` executa Pint e Pest em pull requests. |

### Próximas etapas do projeto

- [x] **Etapa 1 — Fundação:** modelagem, integração com INMET, cache, cálculo de risco, testes e importação agendada.
- [ ] **Finalizar a Etapa 2 — API:** adicionar o teste HTTP positivo pendente do P4. A regra de reagendamento e a documentação das rotas, parâmetros e respostas já estão implementadas.
- [ ] **Etapa 3 — Inteligência Artificial e Front-end:** geração de comunicados com IA, processamento em filas e interface React.
- [ ] **Etapa 4 — Finalização:** integração com dados de custos do SINAPI/IBGE e deploy.

## 🔒 Segurança e dados

- Os dados utilizados para desenvolvimento e demonstração são fictícios.
- Credenciais e chaves de API devem ser armazenadas em variáveis de ambiente.
- O arquivo `.env` não deve ser versionado.
- A aplicação não deve depender exclusivamente da disponibilidade de serviços externos.

## 👨‍💻 Desenvolvedor

**Henrique Gonçalves Bossle**

Desenvolvedor Full Stack | PHP • Laravel • React
