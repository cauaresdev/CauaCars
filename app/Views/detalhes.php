<?php
/**
 * @var array<string, mixed> $produto
 * @var array<int, array<string, mixed>> $relacionados
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caua Cars | <?= esc($produto['nome']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .car-gallery-img {
            height: 400px;
            object-fit: cover;
            width: 100%;
            border-radius: 0.75rem;
        }
        .related-img {
            height: 180px;
            object-fit: cover;
        }
    </style>
</head>
<body class="bg-light">

    <?= view('partials/navbar', ['paginaAtiva' => 'catalogo']) ?>

    <main class="container my-5">
        <div class="row mb-3">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>">Catálogo</a></li>
                        <li class="breadcrumb-item">
                            <a href="<?= site_url('/') . '?categoria=' . urlencode((string) $produto['categoria']) ?>">
                                <?= esc($produto['categoria']) ?>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><?= esc($produto['nome']) ?></li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-7">
                <img
                    src="<?= esc(base_url($produto['imagem'])) ?>"
                    class="car-gallery-img shadow-sm mb-4"
                    alt="<?= esc($produto['nome']) ?>"
                >

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">Descrição e Especificações</h4>
                        <p class="text-muted mb-4"><?= esc($produto['descricao']) ?></p>

                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Marca</span>
                                <strong><?= esc($produto['marca']) ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Categoria</span>
                                <strong><?= esc($produto['categoria']) ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Ano / Modelo</span>
                                <strong><?= esc($produto['ano']) ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Quilometragem</span>
                                <strong><?= (int) $produto['km'] === 0 ? '0 km (Zero KM)' : number_format((int) $produto['km'], 0, ',', '.') . ' km' ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Combustível</span>
                                <strong><?= esc($produto['combustivel']) ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Câmbio</span>
                                <strong><?= esc($produto['cambio']) ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between px-0">
                                <span class="text-muted">Cor</span>
                                <strong><?= esc($produto['cor']) ?></strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary"><?= esc($produto['categoria']) ?></span>
                            <?php if (! empty($produto['destaque'])): ?>
                                <span class="badge bg-dark"><?= esc($produto['destaque']) ?></span>
                            <?php endif; ?>
                        </div>
                        <h2 class="fw-bold mb-1"><?= esc($produto['nome']) ?></h2>
                        <p class="text-muted mb-3"><?= esc($produto['marca']) ?> &bull; <?= esc($produto['ano']) ?> &bull; <?= esc($produto['cor']) ?></p>
                        <h1 class="text-primary fw-bold mb-4">
                            R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                        </h1>

                        <hr>

                        <h5 class="fw-bold mb-3">Solicitar Proposta / Financiamento</h5>
                        <div id="propostaFeedback" class="alert alert-success d-none" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>Proposta enviada! Um consultor da Caua Cars entrará em contato em breve.
                        </div>
                        <form id="formProposta">
                            <div class="mb-3">
                                <input type="text" class="form-control" placeholder="Nome Completo" required>
                            </div>
                            <div class="mb-3">
                                <input type="email" class="form-control" placeholder="E-mail" required>
                            </div>
                            <div class="mb-3">
                                <input type="tel" class="form-control" placeholder="Telefone / WhatsApp" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small" for="entrada">Valor da Entrada (R$)</label>
                                <input id="entrada" type="number" min="0" step="500" class="form-control" placeholder="Ex: 50000">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 fw-bold btn-lg">
                                <i class="bi bi-send-fill me-2"></i>Enviar Proposta
                            </button>
                            <a href="https://wa.me/5527999998888?text=<?= urlencode('Olá! Tenho interesse no veículo ' . $produto['nome']) ?>" target="_blank" rel="noopener" class="btn btn-success w-100 fw-bold mt-2">
                                <i class="bi bi-whatsapp me-2"></i>Chamar no WhatsApp
                            </a>
                            <a href="<?= site_url('/') ?>#estoque" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="bi bi-arrow-left me-2"></i>Voltar ao Catálogo
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <?php if (! empty($relacionados)): ?>
            <section class="mt-5 pt-4 border-top">
                <h3 class="fw-bold mb-4">Outros veículos na categoria <?= esc($produto['categoria']) ?></h3>
                <div class="row g-4">
                    <?php foreach ($relacionados as $rel): ?>
                        <div class="col-12 col-md-4">
                            <div class="card h-100 shadow-sm border-0 rounded-4 overflow-hidden">
                                <img src="<?= esc(base_url($rel['imagem'])) ?>" class="card-img-top related-img" alt="<?= esc($rel['nome']) ?>">
                                <div class="card-body d-flex flex-column">
                                    <h6 class="fw-bold mb-1"><?= esc($rel['nome']) ?></h6>
                                    <p class="text-muted small mb-2 flex-grow-1"><?= esc($rel['ano']) ?> &bull; <?= esc($rel['cambio']) ?></p>
                                    <p class="fw-bold text-primary mb-2">R$ <?= number_format((float) $rel['preco'], 2, ',', '.') ?></p>
                                    <a href="<?= site_url('produto/' . $rel['id']) ?>" class="btn btn-sm btn-outline-primary w-100">Ver Detalhes</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>
    </main>

    <?= view('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('formProposta')?.addEventListener('submit', function (event) {
            event.preventDefault();
            document.getElementById('propostaFeedback')?.classList.remove('d-none');
            this.reset();
        });
    </script>
</body>
</html>
