<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

render_header('Salario do Funcionario', 'funcionario');
?>
<section class="content-panel">
    <span class="eyebrow">Item 4</span>
    <h1 class="mt-2">Classe Funcionario com salario final</h1>
    <p class="text-body-secondary mb-4">
        Informe os valores da hora normal, da hora extra e as respectivas quantidades para gerar o salario final calculado.
    </p>

    <form action="<?= e(app_url('endpoints/funcionario.php')) ?>" method="post" class="row g-3">
        <div class="col-12">
            <label for="nome" class="form-label">Nome do funcionario</label>
            <input type="text" class="form-control form-control-lg" id="nome" name="nome" placeholder="Ex.: Carla Mendes" required>
        </div>
        <div class="col-md-6">
            <label for="valorHora" class="form-label">Valor da hora normal</label>
            <input type="number" class="form-control" id="valorHora" name="valorHora" min="0" step="0.01" required>
        </div>
        <div class="col-md-6">
            <label for="valorHoraExtra" class="form-label">Valor da hora extra</label>
            <input type="number" class="form-control" id="valorHoraExtra" name="valorHoraExtra" min="0" step="0.01" required>
        </div>
        <div class="col-md-6">
            <label for="qtdHoras" class="form-label">Quantidade de horas normais</label>
            <input type="number" class="form-control" id="qtdHoras" name="qtdHoras" min="0" step="1" required>
        </div>
        <div class="col-md-6">
            <label for="qtdHorasExtras" class="form-label">Quantidade de horas extras</label>
            <input type="number" class="form-control" id="qtdHorasExtras" name="qtdHorasExtras" min="0" step="1" required>
        </div>
        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-info text-white">Calcular salario</button>
            <a href="<?= e(app_url()) ?>" class="btn btn-outline-secondary">Voltar ao inicio</a>
        </div>
    </form>
</section>
<?php render_footer(); ?>
