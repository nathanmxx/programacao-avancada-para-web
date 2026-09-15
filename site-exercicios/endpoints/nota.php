<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

use App\Models\Nota;

$error = null;
$nota = null;
$media = null;
$situacao = null;
$tone = 'secondary';

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        throw new RuntimeException('Envie o formulario de notas para processar os dados.');
    }

    $nota = new Nota(
        (string) ($_POST['nomeAluno'] ?? ''),
        parse_decimal($_POST['nota1'] ?? null, 'nota 1'),
        parse_decimal($_POST['nota2'] ?? null, 'nota 2')
    );

    $media = $nota->calcularMedia();
    $situacao = $nota->determinarSituacao();

    $tone = match ($situacao) {
        'Aprovado' => 'success',
        'Recuperacao' => 'warning',
        default => 'danger',
    };
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

render_header('Resultado das Notas', 'nota');
?>
<section class="result-panel">
    <span class="eyebrow">Resultado</span>
    <h1 class="mt-2">Desempenho do aluno</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger mt-4" role="alert">
            <?= e($error) ?>
        </div>
    <?php else: ?>
        <div class="alert alert-<?= e($tone) ?> mt-4" role="alert">
            <strong><?= e($nota->getNomeAluno()) ?></strong> ficou em <strong><?= e($situacao) ?></strong>.
        </div>

        <div class="metric-grid mt-4">
            <div class="metric-box">
                <span>Nota 1</span>
                <strong><?= e(format_number($nota->getNota1())) ?></strong>
            </div>
            <div class="metric-box">
                <span>Nota 2</span>
                <strong><?= e(format_number($nota->getNota2())) ?></strong>
            </div>
            <div class="metric-box">
                <span>Media final</span>
                <strong><?= e(format_number((float) $media)) ?></strong>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-4">
        <a href="<?= e(app_url('pages/nota.php')) ?>" class="btn btn-outline-dark">Novo calculo</a>
        <a href="<?= e(app_url()) ?>" class="btn btn-warning">Voltar ao menu</a>
    </div>
</section>
<?php render_footer(); ?>
