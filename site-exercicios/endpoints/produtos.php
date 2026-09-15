<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

use App\Models\Produto;

$error = null;
$produtos = [];
$totalItens = 0;
$valorTotalGeral = 0.0;

try {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        throw new RuntimeException('Envie o formulario de produtos para processar o estoque.');
    }

    $nomes = $_POST['nome'] ?? [];
    $precos = $_POST['preco'] ?? [];
    $entradas = $_POST['entrada'] ?? [];
    $saidas = $_POST['saida'] ?? [];

    if (count($nomes) !== 5 || count($precos) !== 5 || count($entradas) !== 5 || count($saidas) !== 5) {
        throw new RuntimeException('Os cinco produtos precisam ser informados para o calculo.');
    }

    for ($i = 0; $i < 5; $i++) {
        $produto = new Produto(
            (string) $nomes[$i],
            parse_decimal($precos[$i] ?? null, 'preco do produto ' . ($i + 1))
        );

        $entrada = parse_int($entradas[$i] ?? null, 'entrada do produto ' . ($i + 1));
        $saida = parse_int($saidas[$i] ?? null, 'saida do produto ' . ($i + 1));

        $produto->adicionarAoEstoque($entrada);
        $produto->removerDoEstoque($saida);

        $produtos[] = $produto;
        $totalItens += $produto->getQtdEstoque();
        $valorTotalGeral += $produto->calcularValorTotalEstoque();
    }
} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

render_header('Resultado do Estoque', 'produtos');
?>
<section class="result-panel">
    <span class="eyebrow">Resultado</span>
    <h1 class="mt-2">Relatorio de estoque</h1>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger mt-4" role="alert">
            <?= e($error) ?>
        </div>
    <?php else: ?>
        <div class="metric-grid mt-4 mb-4">
            <div class="metric-box">
                <span>Total de itens em estoque</span>
                <strong><?= e((string) $totalItens) ?></strong>
            </div>
            <div class="metric-box">
                <span>Valor total geral</span>
                <strong><?= e(format_currency($valorTotalGeral)) ?></strong>
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade final</th>
                            <th>Preco unitario</th>
                            <th>Valor total em estoque</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($produtos as $produto): ?>
                            <tr class="<?= $produto->getQtdEstoque() > 0 ? 'table-success' : 'table-warning' ?>">
                                <td><?= e($produto->getNome()) ?></td>
                                <td><?= e((string) $produto->getQtdEstoque()) ?></td>
                                <td><?= e(format_currency($produto->getPreco())) ?></td>
                                <td><?= e(format_currency($produto->calcularValorTotalEstoque())) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>

    <div class="d-flex gap-2 mt-4">
        <a href="<?= e(app_url('pages/produtos.php')) ?>" class="btn btn-outline-dark">Novo relatorio</a>
        <a href="<?= e(app_url()) ?>" class="btn btn-primary">Voltar ao menu</a>
    </div>
</section>
<?php render_footer(); ?>
