<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

render_header('Triangulo', 'triangulo');
?>
<section class="content-panel">
    <span class="eyebrow">Item 5</span>
    <h1 class="mt-2">Classe Triangulo com validacao, tipo, perimetro e area</h1>
    <p class="text-body-secondary mb-4">
        Informe os tres lados. O sistema valida a existencia do triangulo, define o tipo e calcula o perimetro
        e a area usando a formula de Heron.
    </p>

    <form action="<?= e(app_url('endpoints/triangulo.php')) ?>" method="post" class="row g-3">
        <div class="col-md-4">
            <label for="ladoA" class="form-label">Lado A</label>
            <input type="number" class="form-control" id="ladoA" name="ladoA" min="0.1" step="0.01" required>
        </div>
        <div class="col-md-4">
            <label for="ladoB" class="form-label">Lado B</label>
            <input type="number" class="form-control" id="ladoB" name="ladoB" min="0.1" step="0.01" required>
        </div>
        <div class="col-md-4">
            <label for="ladoC" class="form-label">Lado C</label>
            <input type="number" class="form-control" id="ladoC" name="ladoC" min="0.1" step="0.01" required>
        </div>
        <div class="col-12">
            <div class="alert alert-light border mb-0">
                Regras aplicadas: todos os lados devem ser maiores que zero e obedecer a desigualdade triangular.
            </div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-danger">Analisar triangulo</button>
            <a href="<?= e(app_url()) ?>" class="btn btn-outline-secondary">Voltar ao inicio</a>
        </div>
    </form>
</section>
<?php render_footer(); ?>
