<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Support/bootstrap.php';

render_header('Projeto PAW - Inicio', 'home');

$items = [
    [
        'titulo' => 'Pessoa e IMC',
        'descricao' => 'Cadastro de uma pessoa com calculo e classificacao do IMC.',
        'rota' => app_url('pages/imc.php'),
        'etiqueta' => 'Item 1',
        'tom' => 'success',
    ],
    [
        'titulo' => 'Produtos em Estoque',
        'descricao' => 'Entrada, saida e valor total em estoque para cinco produtos.',
        'rota' => app_url('pages/produtos.php'),
        'etiqueta' => 'Item 2',
        'tom' => 'primary',
    ],
    [
        'titulo' => 'Notas do Aluno',
        'descricao' => 'Calculo de media e situacao academica de um estudante.',
        'rota' => app_url('pages/nota.php'),
        'etiqueta' => 'Item 3',
        'tom' => 'warning',
    ],
    [
        'titulo' => 'Folha do Funcionario',
        'descricao' => 'Calculo de salario final com horas normais e extras.',
        'rota' => app_url('pages/funcionario.php'),
        'etiqueta' => 'Item 4',
        'tom' => 'info',
    ],
    [
        'titulo' => 'Analise de Triangulo',
        'descricao' => 'Validacao dos lados, tipo, perimetro e area com formula de Heron.',
        'rota' => app_url('pages/triangulo.php'),
        'etiqueta' => 'Item 5',
        'tom' => 'danger',
    ],
];
?>
<section class="hero-panel mb-4">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <span class="eyebrow text-uppercase">Projeto do 1o bimestre</span>
            <h1 class="display-5 fw-semibold mt-2">Site completo em PHP com classes, formularios e endpoints.</h1>
            <p class="lead mt-3 mb-4">
                Este projeto organiza os cinco exercicios pedidos no arquivo de instrucoes em uma unica aplicacao,
                com navegacao completa, Bootstrap e respostas visuais para facilitar a apresentacao.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-success btn-lg" href="<?= e(app_url('pages/imc.php')) ?>">Abrir exercicios</a>
                <span class="pill-note">Servidor local obrigatorio</span>
                <span class="pill-note">Bootstrap aplicado em todas as telas</span>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="summary-board">
                <div class="summary-item">
                    <strong>5</strong>
                    <span>classes de dominio</span>
                </div>
                <div class="summary-item">
                    <strong>5</strong>
                    <span>formularios com endpoint</span>
                </div>
                <div class="summary-item">
                    <strong>1</strong>
                    <span>menu central de navegacao</span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="row g-4">
    <?php foreach ($items as $item): ?>
        <div class="col-lg-4 col-md-6">
            <article class="card card-exercise h-100 border-0 shadow-sm">
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-<?= e($item['tom']) ?> align-self-start mb-3"><?= e($item['etiqueta']) ?></span>
                    <h2 class="h4 mb-3"><?= e($item['titulo']) ?></h2>
                    <p class="text-body-secondary flex-grow-1"><?= e($item['descricao']) ?></p>
                    <a class="btn btn-outline-dark mt-3" href="<?= e($item['rota']) ?>">Abrir pagina</a>
                </div>
            </article>
        </div>
    <?php endforeach; ?>
</section>

<section class="info-strip mt-4">
    <div>
        <h2 class="h5 mb-1">Requisitos atendidos</h2>
        <p class="mb-0 text-body-secondary">
            Navegacao completa, uso de CSS, Bootstrap, classes orientadas a objetos, validacoes e resultados destacados por cor.
        </p>
    </div>
</section>
<?php render_footer(); ?>
