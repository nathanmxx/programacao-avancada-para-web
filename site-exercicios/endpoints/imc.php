<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

use App\Models\Pessoa;

$error = null;
$pessoa = null;
$imc = null;
$classificacao = null;
$tone = 'secondary';

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        throw new RuntimeException('Envie o formulario da pagina de IMC para processar os dados.');
    }

    $pessoa = new Pessoa(
        (string) ($_POST['nome'] ?? ''),
        parse_decimal($_POST['peso'] ?? null, 'peso'),
        parse_decimal($_POST['altura'] ?? null, 'altura')
    );

    $imc = $pessoa->calcularImc();
    $classificacao = $pessoa->classificarImc();

    $tone = match ($classificacao) {
        'Peso normal' => 'success',
        'Sobrepeso', 'Abaixo do peso' => 'warning',
        default => 'danger',
    };
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

render_header('Resultado do IMC', 'imc');
?>
<section class="result-panel">
    <span class="eyebrow">Resultado</span>
    <h1 class="mt-2">Pessoa e IMC</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger mt-4" role="alert">
            <?= e($error) ?>
        </div>
    <?php else: ?>
        <div class="alert alert-<?= e($tone) ?> mt-4" role="alert">
            <strong><?= e($pessoa->getNome()) ?></strong> foi classificado como <strong><?= e($classificacao) ?></strong>.
        </div>

        <div class="metric-grid mt-4">
            <div class="metric-box">
                <span>Peso informado</span>
                <strong><?= e(format_number($pessoa->getPeso())) ?> kg</strong>
            </div>
            <div class="metric-box">
                <span>Altura informada</span>
                <strong><?= e(format_number($pessoa->getAltura())) ?> m</strong>
            </div>
            <div class="metric-box">
                <span>IMC calculado</span>
                <strong><?= e(format_number((float) $imc)) ?></strong>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-4">
        <a href="<?= e(app_url('pages/imc.php')) ?>" class="btn btn-outline-dark">Novo calculo</a>
        <a href="<?= e(app_url()) ?>" class="btn btn-success">Voltar ao menu</a>
    </div>
</section>
<?php render_footer(); ?>
