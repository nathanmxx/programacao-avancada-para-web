<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

use App\Models\Funcionario;

$error = null;
$funcionario = null;

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        throw new RuntimeException('Envie o formulario do funcionario para calcular o salario.');
    }

    $funcionario = new Funcionario(
        (string) ($_POST['nome'] ?? ''),
        parse_decimal($_POST['valorHora'] ?? null, 'valor da hora normal'),
        parse_decimal($_POST['valorHoraExtra'] ?? null, 'valor da hora extra'),
        parse_int($_POST['qtdHoras'] ?? null, 'quantidade de horas normais'),
        parse_int($_POST['qtdHorasExtras'] ?? null, 'quantidade de horas extras')
    );
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

render_header('Resultado do Salario', 'funcionario');
?>
<section class="result-panel">
    <span class="eyebrow">Resultado</span>
    <h1 class="mt-2">Salario do funcionario</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger mt-4" role="alert">
            <?= e($error) ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info mt-4" role="alert">
            Salario final de <strong><?= e($funcionario->getNome()) ?></strong> calculado com sucesso.
        </div>

        <div class="metric-grid mt-4">
            <div class="metric-box">
                <span>Salario base</span>
                <strong><?= e(format_currency($funcionario->calcularSalarioBase())) ?></strong>
            </div>
            <div class="metric-box">
                <span>Total de horas extras</span>
                <strong><?= e(format_currency($funcionario->calcularSalarioExtra())) ?></strong>
            </div>
            <div class="metric-box">
                <span>Salario final</span>
                <strong><?= e(format_currency($funcionario->calcularSalarioFinal())) ?></strong>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-4">
        <a href="<?= e(app_url('pages/funcionario.php')) ?>" class="btn btn-outline-dark">Novo calculo</a>
        <a href="<?= e(app_url()) ?>" class="btn btn-info text-white">Voltar ao menu</a>
    </div>
</section>
<?php render_footer(); ?>
