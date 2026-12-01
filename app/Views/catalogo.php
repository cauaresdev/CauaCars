<?php
/**
 * @var array<int, array<string, mixed>> $produtos
 * @var list<string> $categorias
 * @var list<string> $marcas
 * @var int $totalProdutos
 * @var array{categoria: string, marca: string, busca: string} $filtros
 */
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caua Cars Automóveis | Catálogo de Veículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .hero-section {
            background: linear-gradient(rgba(15, 23, 42, 0.72), rgba(15, 23, 42, 0.78)),
                        url('<?= esc(base_url('assets/img/carros/carro-14.jpg')) ?>') center/cover no-repeat;
            color: #fff;
            padding: 90px 0;
        }
        .car-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .car-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.14) !important;
        }
        .car-card .card-img-top {
            height: 220px;
            object-fit: cover;
        }
        .feature-icon {
            color: #495057;
            font-size: 0.875rem;
        }
    </style>
</head>
<body class="bg-light">

    <?= view('partials/navbar', ['paginaAtiva' => 'catalogo']) ?>

    <header class="hero-section text-center text-md-start">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <span class="badge bg-primary text-uppercase px-3 py-2 mb-3">Concessionária Multimarcas</span>
                    <h1 class="display-4 fw-bold mb-3">Encontre o Carro dos Seus Sonhos</h1>
                    <p class="lead mb-4 fw-light">
                        Qualidade, laudo cautelar aprovado e as melhores condições de financiamento. Confira nosso catálogo selecionado.
                    </p>
                    <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                        <a href="#estoque" class="btn btn-primary btn-lg px-4 shadow">
                            <i class="bi bi-grid-fill me-2"></i>Explorar Catálogo
                        </a>
                        <a href="<?= site_url('Equipe') ?>" class="btn btn-outline-light btn-lg px-4 shadow">
                            <i class="bi bi-people-fill me-2"></i>Falar com Especialista
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main id="estoque" class="container my-5 pt-2">
        <div class="row mb-4 align-items-center g-3">
            <div class="col-lg-4">
                <h2 class="fw-bold mb-1">Catálogo de Veículos</h2>
                <p class="text-muted mb-0">
                    Mostrando <strong><?= esc((string) $totalProdutos) ?></strong> veículo(s) disponível(is)
                </p>
            </div>
            <div class="col-lg-8">
                <form action="<?= site_url('/') ?>#estoque" method="get" class="row g-2 justify-content-lg-end">
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="categoria" class="form-select" aria-label="Filtrar por categoria">
                            <option value="">Todas categorias</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?= esc($cat) ?>" <?= $filtros['categoria'] === $cat ? 'selected' : '' ?>>
                                    <?= esc($cat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-3">
                        <select name="marca" class="form-select" aria-label="Filtrar por marca">
                            <option value="">Todas marcas</option>
                            <?php foreach ($marcas as $marca): ?>
                                <option value="<?= esc($marca) ?>" <?= $filtros['marca'] === $marca ? 'selected' : '' ?>>
                                    <?= esc($marca) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-4 col-md-4">
                        <input
                            type="search"
                            name="busca"
                            class="form-control"
                            placeholder="Buscar veículo..."
                            value="<?= esc($filtros['busca']) ?>"
                            aria-label="Buscar veículo"
                        >
                    </div>
                    <div class="col-auto d-flex gap-2">
                        <button class="btn btn-dark" type="submit" title="Filtrar">
                            <i class="bi bi-search me-1"></i>Filtrar
                        </button>
                        <?php if ($filtros['categoria'] !== '' || $filtros['marca'] !== '' || $filtros['busca'] !== ''): ?>
                            <a href="<?= site_url('/') ?>#estoque" class="btn btn-outline-secondary" title="Limpar filtros">
                                Limpar
                            </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="<?= site_url('/') ?>#estoque" class="btn btn-sm <?= $filtros['categoria'] === '' ? 'btn-primary' : 'btn-outline-dark' ?>">
                Todos
            </a>
            <?php foreach ($categorias as $cat): ?>
                <a
                    href="<?= site_url('/') . '?categoria=' . urlencode($cat) ?>#estoque"
                    class="btn btn-sm <?= $filtros['categoria'] === $cat ? 'btn-primary' : 'btn-outline-dark' ?>"
                >
                    <?= esc($cat) ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($produtos)): ?>
            <div class="alert alert-info d-flex flex-column flex-sm-row align-items-center justify-content-between gap-3 shadow-sm">
                <div>
                    <i class="bi bi-info-circle-fill me-2"></i>
                    Nenhum veículo encontrado para os filtros selecionados.
                </div>
                <a href="<?= site_url('/') ?>#estoque" class="btn btn-sm btn-primary">Ver todos os veículos</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($produtos as $produto): ?>
                    <?php
                        $destaque = $produto['destaque'] ?? '';
                        $badgeCor = match ($destaque) {
                            'Oferta'    => 'bg-danger',
                            'Econômico' => 'bg-success',
                            'Zero KM'   => 'bg-primary',
                            'Exclusivo' => 'bg-warning text-dark',
                            'Premium'   => 'bg-dark',
                            default     => 'bg-secondary',
                        };
                    ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card car-card h-100 shadow-sm rounded-4 overflow-hidden border-0">
                            <img
                                src="<?= esc(base_url($produto['imagem'])) ?>"
                                class="card-img-top"
                                alt="<?= esc($produto['nome']) ?>"
                            >
                            <div class="card-body d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2 gap-2">
                                    <div class="d-flex flex-wrap gap-1">
                                        <span class="badge bg-primary"><?= esc($produto['categoria']) ?></span>
                                        <?php if ($destaque !== ''): ?>
                                            <span class="badge <?= $badgeCor ?>"><?= esc($destaque) ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-muted small fw-bold"><?= esc($produto['ano']) ?></span>
                                </div>

                                <h5 class="card-title fw-bold mb-2"><?= esc($produto['nome']) ?></h5>
                                <p class="card-text text-muted small mb-3 flex-grow-1"><?= esc($produto['descricao']) ?></p>

                                <div class="row g-2 mb-3 feature-icon">
                                    <div class="col-6">
                                        <i class="bi bi-speedometer2 text-primary me-1"></i>
                                        <?= (int) $produto['km'] === 0 ? '0 km' : number_format((int) $produto['km'], 0, ',', '.') . ' km' ?>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-gear-fill text-primary me-1"></i>
                                        <?= esc($produto['cambio']) ?>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-fuel-pump-fill text-primary me-1"></i>
                                        <?= esc($produto['combustivel']) ?>
                                    </div>
                                    <div class="col-6">
                                        <i class="bi bi-palette-fill text-primary me-1"></i>
                                        <?= esc($produto['cor']) ?>
                                    </div>
                                </div>

                                <h4 class="text-dark fw-bold mb-0">
                                    R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?>
                                </h4>
                            </div>
                            <div class="card-footer bg-white border-top-0 pt-0 pb-3 px-3">
                                <a href="<?= site_url('produto/' . $produto['id']) ?>" class="btn btn-outline-primary w-100 fw-bold">
                                    Ver Detalhes <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <section id="diferenciais" class="bg-white py-5 border-top">
        <div class="container my-2">
            <div class="row text-center g-4">
                <div class="col-md-4">
                    <i class="bi bi-shield-check display-5 text-primary mb-3 d-block"></i>
                    <h4 class="fw-bold">Garantia de Procedência</h4>
                    <p class="text-muted mb-0">Todos os nossos veículos passam por rigoroso laudo cautelar e revisão completa.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-cash-coin display-5 text-primary mb-3 d-block"></i>
                    <h4 class="fw-bold">Taxas Especiais</h4>
                    <p class="text-muted mb-0">Parceria com os principais bancos para aprovar o financiamento com as menores parcelas.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-car-front display-5 text-primary mb-3 d-block"></i>
                    <h4 class="fw-bold">Avaliação Justa</h4>
                    <p class="text-muted mb-0">Aceitamos o seu seminovo na troca com avaliação transparente e rápida.</p>
                </div>
            </div>
        </div>
    </section>

    <?= view('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
