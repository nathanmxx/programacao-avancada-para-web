# Programação Avançada para WEB

Três projetos em PHP da disciplina de Programação Avançada para WEB, no 2º ano do
ensino médio técnico.

## api-condominio/

API REST para gestão de condomínio, com Slim 4 e injeção de dependência via
PHP-DI. Seis recursos com CRUD completo e contagem: apartamentos, moradores,
veículos, áreas comuns, reservas e ocorrências, cada um em `/recurso`,
`/recurso/count` e `/recurso/{id}`.

Código em camadas: `models`, `dao` (PDO), `services`, `controllers` e `routes`.
Erros saem em JSON num formato único, e há middleware de CORS.

### Como executar

    cd api-condominio
    composer install
    mysql -u root -p < docs/banco.sql
    php -S localhost:8080 -t public/

A conexão lê `DB_HOST`, `DB_USER`, `DB_PASSWORD`, `DB_NAME` e `DB_PORT`, e cai em
`127.0.0.1`, `root`, senha vazia e `condominio_db` quando não definidas.

## condominio-web/

Mesma API acrescida de login por JWT e um front-end em HTML e JavaScript. O
login (`POST /usuarios/login`) devolve um token, e um middleware exige esse
token em todas as outras rotas. No front, o token fica guardado no navegador e
segue em todo pedido; sem ele, a tela volta para o login.

- **Apartamentos**, **Áreas comuns** e **Moradores**: cadastro, alteração e exclusão
- **Listagem**: os seis recursos em tabela, com os IDs trocados pelo nome

### Como executar

    cd condominio-web
    composer install
    mysql -u root -p < docs/banco.sql
    mysql -u root -p < docs/usuarios.sql
    export JWT_SECRET="uma-chave-longa-e-aleatoria-com-32-ou-mais-caracteres"
    php -S localhost:8080 -t public/

Abra `http://localhost:8080/login.html`. Usuário de exemplo:
`admin@condominio.com` / `admin123`.

## site-exercicios/

Site em PHP puro com cinco exercícios de orientação a objetos, cada um com
página, formulário e endpoint próprios:

- **IMC**: cadastra uma pessoa e classifica o índice em abaixo do peso, normal, sobrepeso ou obesidade
- **Produtos**: controla entrada e saída de estoque e calcula o valor total
- **Notas**: calcula a média do aluno e a situação acadêmica
- **Funcionário**: calcula o salário final com horas normais e horas extras
- **Triângulo**: valida os lados, identifica o tipo e calcula perímetro e área pela fórmula de Heron

Sem framework nem Composer: autoload manual em `src/Support/autoload.php`.
Layout em Bootstrap com CSS próprio por cima.

### Como executar

    cd site-exercicios
    php -S localhost:8080

## Tecnologias

PHP 8, Slim 4, PHP-DI, MySQL, JWT (firebase/php-jwt), JavaScript e Bootstrap.

Projeto desenvolvido em equipe.
