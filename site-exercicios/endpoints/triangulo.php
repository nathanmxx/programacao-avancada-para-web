<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

use App\Models\Triangulo;

$error = null;
$triangulo = null;
$tipo = null;
$perimetro = null;
$area = null;

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        throw new RuntimeException('Envie o formulario do triangulo para processar os lados.');
    }

    $triangulo = new Triangulo(
        parse_decimal($_POST['ladoA'] ?? null, 'lado A'),
        parse_decimal($_POST['ladoB'] ?? null, 'lado B'),
        parse_decimal($_POST['ladoC'] ?? null, 'lado C')
    );

    $tipo = $triangulo->determinarTipo();
    $perimetro = $triangulo->calcularPerimetro();
    $area = $triangulo->calcularArea();
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

render_header('Resultado do Triangulo', 'triangulo');
?>
<section class="result-panel">
    <span class="eyebrow">Resultado</span>
    <h1 class="mt-2">Analise do triangulo</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger mt-4" role="alert">
            <?= e($error) ?>
        </div>
    <?php else: ?>
        <div class="alert alert-danger mt-4" role="alert">
            Triangulo classificado como <strong><?= e($tipo) ?></strong>.
        </div>

        <div class="metric-grid mt-4">
            <div class="metric-box">
                <span>Lados</span>
                <strong><?= e(format_number($triangulo->getLadoA())) ?> / <?= e(format_number($triangulo->getLadoB())) ?> / <?= e(format_number($triangulo->getLadoC())) ?></strong>
            </div>
            <div class="metric-box">
                <span>Perimetro</span>
                <strong><?= e(format_number((float) $perimetro)) ?></strong>
            </div>
            <div class="metric-box">
                <span>Area por Heron</span>
                <strong><?= e(format_number((float) $area)) ?></strong>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-4">
        <a href="<?= e(app_url('pages/triangulo.php')) ?>" class="btn btn-outline-dark">Novo calculo</a>
        <a href="<?= e(app_url()) ?>" class="btn btn-danger">Voltar ao menu</a>
    </div>
</section>
<?php render_footer(); ?>
