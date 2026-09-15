<?php
declare(strict_types=1);

$navItems = [
    ['id' => 'home', 'label' => 'Inicio', 'href' => app_url()],
    ['id' => 'imc', 'label' => 'Pessoa / IMC', 'href' => app_url('pages/imc.php')],
    ['id' => 'produtos', 'label' => 'Produtos', 'href' => app_url('pages/produtos.php')],
    ['id' => 'nota', 'label' => 'Notas', 'href' => app_url('pages/nota.php')],
    ['id' => 'funcionario', 'label' => 'Funcionario', 'href' => app_url('pages/funcionario.php')],
    ['id' => 'triangulo', 'label' => 'Triangulo', 'href' => app_url('pages/triangulo.php')],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?></title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= e(app_url('assets/css/styles.css')) ?>">
</head>
<body>
    <div class="page-shell">
        <nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
            <div class="container py-2">
                <a class="navbar-brand fw-semibold" href="<?= e(app_url()) ?>">Projeto PAW</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Alternar menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto gap-lg-2">
                        <?php foreach ($navItems as $item): ?>
                            <li class="nav-item">
                                <a class="nav-link<?= $activePage === $item['id'] ? ' active' : '' ?>" href="<?= e($item['href']) ?>">
                                    <?= e($item['label']) ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <main class="container py-4 py-lg-5">
