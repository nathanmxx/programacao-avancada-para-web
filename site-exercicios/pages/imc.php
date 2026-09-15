<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

render_header('Pessoa e IMC', 'imc');
?>
<section class="content-panel">
    <span class="eyebrow">Item 1</span>
    <h1 class="mt-2">Classe Pessoa com calculo de IMC</h1>
    <p class="text-body-secondary mb-4">
        Informe os dados da pessoa para calcular o IMC e receber a classificacao em abaixo do peso, peso normal,
        sobrepeso ou obesidade.
    </p>

    <form action="<?= e(app_url('endpoints/imc.php')) ?>" method="post" class="row g-3">
        <div class="col-12">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control form-control-lg" id="nome" name="nome" placeholder="Ex.: Maria da Silva" required>
        </div>
        <div class="col-md-6">
            <label for="peso" class="form-label">Peso (kg)</label>
            <input type="number" class="form-control" id="peso" name="peso" min="0.1" step="0.01" placeholder="Ex.: 68.5" required>
        </div>
        <div class="col-md-6">
            <label for="altura" class="form-label">Altura (m)</label>
            <input type="number" class="form-control" id="altura" name="altura" min="0.1" step="0.01" placeholder="Ex.: 1.72" required>
        </div>
        <div class="col-12">
            <div class="alert alert-light border mb-0">
                Faixas adotadas: abaixo de 18,5, normal entre 18,5 e 24,9, sobrepeso entre 25 e 29,9 e obesidade a partir de 30.
            </div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-success">Calcular IMC</button>
            <a href="<?= e(app_url()) ?>" class="btn btn-outline-secondary">Voltar ao inicio</a>
        </div>
    </form>
</section>
<?php render_footer(); ?>
