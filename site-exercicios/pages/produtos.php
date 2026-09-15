<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/Support/bootstrap.php';

render_header('Produtos e Estoque', 'produtos');
?>
<section class="content-panel">
    <span class="eyebrow">Item 2</span>
    <h1 class="mt-2">Cinco produtos com entrada, saida e valor em estoque</h1>
    <p class="text-body-secondary mb-4">
        Preencha os cinco produtos solicitados. Cada item parte de estoque zero, recebe a entrada informada
        e depois sofre a saida para gerar o saldo final.
    </p>

    <form action="<?= e(app_url('endpoints/produtos.php')) ?>" method="post" class="d-grid gap-3">
        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Produto</th>
                            <th>Preco</th>
                            <th>Entrada</th>
                            <th>Saida</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                            <tr>
                                <td>
                                    <input type="text" name="nome[]" class="form-control" placeholder="Produto <?= $i ?>" required>
                                </td>
                                <td>
                                    <input type="number" name="preco[]" class="form-control" min="0" step="0.01" placeholder="0.00" required>
                                </td>
                                <td>
                                    <input type="number" name="entrada[]" class="form-control" min="0" step="1" placeholder="0" required>
                                </td>
                                <td>
                                    <input type="number" name="saida[]" class="form-control" min="0" step="1" placeholder="0" required>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="alert alert-light border mb-0">
            O sistema utiliza um vetor de objetos <strong>Produto</strong> para calcular o saldo e o valor total de cada produto.
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Processar estoque</button>
            <a href="<?= e(app_url()) ?>" class="btn btn-outline-secondary">Voltar ao inicio</a>
        </div>
    </form>
</section>
<?php render_footer(); ?>
