# Programação Avançada para WEB

Dois projetos em PHP da disciplina de Programação Avançada para WEB, no 2º ano do
ensino médio técnico.

## api-condominio/

API REST para gestão de condomínio, construída com Slim 4 e injeção de
dependência via PHP-DI. São seis recursos, cada um com CRUD completo e contagem:
apartamentos, moradores, veículos, áreas comuns, reservas e ocorrências.

    POST   /apartamentos
    GET    /apartamentos
    GET    /apartamentos/count
    GET    /apartamentos/{id}
    PUT    /apartamentos/{id}
    DELETE /apartamentos/{id}

O mesmo conjunto de rotas existe para `/moradores`, `/veiculos`, `/areas`,
`/reservas` e `/ocorrencias`.

O código é dividido em camadas: `models` (entidades), `dao` (acesso ao banco via
PDO), `services` (regras de negócio), `controllers` (entrada e saída HTTP) e
`routes` (registro das rotas). A conexão MySQL fica em `MysqlDatabase`, que
mantém um PDO em singleton. Erros são devolvidos em JSON num formato único, e há
middleware de CORS.

### Como executar

Requer PHP 8.1+, Composer e MySQL.

    cd api-condominio
    composer install
    mysql -u root -p < docs/banco.sql
    php -S localhost:8080 -t public/

A conexão lê as variáveis de ambiente `DB_HOST`, `DB_USER`, `DB_PASSWORD`,
`DB_NAME` e `DB_PORT`, e cai em `127.0.0.1`, `root`, senha vazia e
`condominio_db` quando elas não estão definidas.

## site-exercicios/

Site em PHP puro que reúne cinco exercícios de orientação a objetos, cada um com
sua página, seu formulário e seu endpoint de processamento:

- **IMC**: cadastra uma pessoa e classifica o índice em abaixo do peso, normal, sobrepeso ou obesidade
- **Produtos**: controla entrada e saída de estoque e calcula o valor total
- **Notas**: calcula a média do aluno e a situação acadêmica
- **Funcionário**: calcula o salário final com horas normais e horas extras
- **Triângulo**: valida os lados, identifica o tipo e calcula perímetro e área pela fórmula de Heron

Não usa framework nem Composer: o autoload é registrado à mão em
`src/Support/autoload.php`, e as funções auxiliares de formatação e validação
ficam em `helpers.php`. O layout usa Bootstrap com CSS próprio por cima.

### Como executar

Requer PHP 8.1+.

    cd site-exercicios
    php -S localhost:8080

## Tecnologias

PHP 8, Slim 4, PHP-DI, MySQL e Bootstrap.

Projeto desenvolvido em equipe.
