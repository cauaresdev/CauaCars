<?php /** @var array<int, array<string, mixed>> $listaDeCarros */ ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caua Cars | Tabela de Estoque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>
<body class="bg-light">

    <?= view('partials/navbar', ['paginaAtiva' => 'vitrine']) ?>

    <main class="container my-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-2">
            <div>
                <h2 class="fw-bold mb-1">Tabela de Estoque Rápido</h2>
                <p class="text-muted mb-0">Acelere seu sonho! Listagem rápida dos veículos cadastrados.</p>
            </div>
            <a href="<?= site_url('/') ?>" class="btn btn-primary">
                <i class="bi bi-grid-fill me-2"></i>Ver Catálogo em Cards
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Marca</th>
                            <th scope="col">Modelo</th>
                            <th scope="col">Motor</th>
                            <th scope="col">Ano</th>
                            <th scope="col">KM</th>
                            <th scope="col">Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listaDeCarros as $item): ?>
                            <tr>
                                <th scope="row"><?= esc((string) $item['id']) ?></th>
                                <td><?= esc($item['marca']) ?></td>
                                <td class="fw-semibold"><?= esc($item['modelo']) ?></td>
                                <td><?= esc($item['motor']) ?></td>
                                <td><?= esc((string) $item['ano']) ?></td>
                                <td><?= number_format((int) $item['km'], 0, ',', '.') ?> km</td>
                                <td class="fw-bold text-primary">R$ <?= number_format((float) $item['valor'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <?= view('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>