# Programação Avançada para WEB

Três projetos em PHP da disciplina de Programação Avançada para WEB, no 2º ano do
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

## condominio-web/

Sistema de condomínio com login, que junta uma API REST e um front-end em HTML e
JavaScript servidos juntos. Cobre os mesmos seis recursos da `api-condominio` e
acrescenta usuários e autenticação por JWT.

O login é feito em `POST /usuarios/login`, que devolve um token assinado. Todas
as outras rotas passam por um middleware que confere esse token e respondem 401
quando ele falta ou é inválido.

No front, a tela de login guarda o token no navegador, e a partir daí toda
requisição sai com o cabeçalho `Authorization`. Sem token, qualquer tela volta
para o login. São quatro telas:

- **Apartamentos**, **Áreas comuns** e **Moradores**: cadastro, alteração e exclusão
- **Listagem**: mostra os seis recursos em tabela, trocando os IDs das chaves
  estrangeiras pelo nome do apartamento, do morador ou da área

### Como executar

Requer PHP 8.1+, Composer e MySQL.

    cd condominio-web
    composer install
    mysql -u root -p < docs/banco.sql
    mysql -u root -p < docs/usuarios.sql

Além das variáveis do banco, que funcionam igual à `api-condominio`, o projeto
precisa de `JWT_SECRET`, a chave que assina os tokens, com pelo menos 32
caracteres:

    export JWT_SECRET="uma-chave-longa-e-aleatoria-com-32-ou-mais-caracteres"
    php -S localhost:8080 -t public/

Depois abra `http://localhost:8080/login.html`. O `usuarios.sql` cria um usuário
de exemplo, `admin@condominio.com` com a senha `admin123`, gravada com
`password_hash`.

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

PHP 8, Slim 4, PHP-DI, MySQL, JWT (firebase/php-jwt), JavaScript e Bootstrap.

Projeto desenvolvido em equipe.
