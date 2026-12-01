<?php $paginaAtiva = $paginaAtiva ?? 'catalogo'; ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-uppercase" href="<?= site_url('/') ?>">
            <i class="bi bi-car-front-fill text-primary me-2"></i>Caua Cars
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Alternar navegação">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link <?= $paginaAtiva === 'catalogo' ? 'active fw-semibold' : '' ?>" href="<?= site_url('/') ?>">Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>#diferenciais">Diferenciais</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaAtiva === 'equipe' ? 'active fw-semibold' : '' ?>" href="<?= site_url('Equipe') ?>">Equipe</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $paginaAtiva === 'vitrine' ? 'active fw-semibold' : '' ?>" href="<?= site_url('Vitrine') ?>">Tabela de Estoque</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
