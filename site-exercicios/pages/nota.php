<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

render_header('Notas do Aluno', 'nota');
?>
<section class="content-panel">
    <span class="eyebrow">Item 3</span>
    <h1 class="mt-2">Classe Nota com media e situacao</h1>
    <p class="text-body-secondary mb-4">
        Informe o aluno e duas notas. O sistema calcula a media e classifica o resultado como aprovado,
        recuperacao ou reprovado.
    </p>

    <form action="<?= e(app_url('endpoints/nota.php')) ?>" method="post" class="row g-3">
        <div class="col-12">
            <label for="nomeAluno" class="form-label">Nome do aluno</label>
            <input type="text" class="form-control form-control-lg" id="nomeAluno" name="nomeAluno" placeholder="Ex.: Joao Pedro" required>
        </div>
        <div class="col-md-6">
            <label for="nota1" class="form-label">Nota 1</label>
            <input type="number" class="form-control" id="nota1" name="nota1" min="0" max="10" step="0.01" required>
        </div>
        <div class="col-md-6">
            <label for="nota2" class="form-label">Nota 2</label>
            <input type="number" class="form-control" id="nota2" name="nota2" min="0" max="10" step="0.01" required>
        </div>
        <div class="col-12">
            <div class="alert alert-light border mb-0">
                Criterio adotado: media menor que 3 reprova, de 3 ate 5,99 vai para recuperacao e a partir de 6 aprova.
            </div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-warning">Calcular media</button>
            <a href="<?= e(app_url()) ?>" class="btn btn-outline-secondary">Voltar ao inicio</a>
        </div>
    </form>
</section>
<?php render_footer(); ?>
