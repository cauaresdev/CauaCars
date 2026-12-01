<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caua Cars | Nossa Equipe</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .team-img {
            height: 300px;
            object-fit: cover;
            object-position: top;
        }
        .hero-team {
            background-color: #212529;
            color: #fff;
            padding: 60px 0;
        }
    </style>
</head>
<body class="bg-light">

    <?= view('partials/navbar', ['paginaAtiva' => 'equipe']) ?>

    <header class="hero-team text-center">
        <div class="container">
            <h1 class="display-5 fw-bold">Conheça Nossos Especialistas</h1>
            <p class="lead fw-light mb-0">Profissionais qualificados prontos para encontrar o veículo ideal para você.</p>
        </div>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=500&q=80" class="card-img-top team-img" alt="Consultor Sênior">
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Roberto Silva</h5>
                        <p class="text-primary mb-3">Gerente de Vendas</p>
                        <p class="text-muted small">Especialista em veículos de luxo e importados com mais de 15 anos de experiência no mercado automotivo.</p>
                        <a href="mailto:roberto@cauacars.com.br" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-envelope-fill me-2"></i>roberto@cauacars.com.br
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=500&q=80" class="card-img-top team-img" alt="Consultora">
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Camila Ferreira</h5>
                        <p class="text-primary mb-3">Consultora de Seminovos</p>
                        <p class="text-muted small">Foco em atendimento personalizado e em encontrar a melhor taxa de financiamento para o seu perfil.</p>
                        <a href="mailto:camila@cauacars.com.br" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-envelope-fill me-2"></i>camila@cauacars.com.br
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=500&q=80" class="card-img-top team-img" alt="Especialista Técnico">
                    <div class="card-body text-center">
                        <h5 class="fw-bold mb-1">Thiago Mendes</h5>
                        <p class="text-primary mb-3">Avaliador Técnico</p>
                        <p class="text-muted small">Responsável por garantir que todos os veículos do estoque passem pelo rigoroso padrão de qualidade da loja.</p>
                        <a href="mailto:thiago@cauacars.com.br" class="btn btn-outline-dark btn-sm">
                            <i class="bi bi-envelope-fill me-2"></i>thiago@cauacars.com.br
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?= view('partials/footer') ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
