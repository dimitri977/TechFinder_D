<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>TechFinder | Trouvez votre expert</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .hero-section { padding: 100px 0; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); }
        footer { background-color: #212529; color: white; padding: 40px 0; margin-top: 50px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">TechFinder</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="/web/competences">Compétences</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('web.utilisateurs.index') }}">Utilisateurs</a></li>
                    <li class="nav-item"><a class="nav-link" href="/web/interventions">Intervention</a></li>
                    <li class="nav-item"><a class="nav-link" href="/web/usercompetences">UserCompetence</a></li>
                    <li class="nav-item"><input type="search" class="form-control" placeholder="Rechercher..." href="#"></li>   
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-primary" href="#">Connexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- <header class="hero-section text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Bienvenue sur <span class="text-primary">TechFinder</span></h1>
                    <p class="lead mb-4">
                        TechFinder est la plateforme de référence qui simplifie la mise en relation entre clients et techniciens qualifiés.
                        Que vous cherchiez un expert ou que vous souhaitiez proposer vos services, notre solution
                        vous permet de gérer vos interventions, de consulter des profils spécialisés et de noter la qualité des prestations en toute transparence.
                    </p>
                    <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                        <button type="button" class="btn btn-primary btn-lg px-4 gap-3">Trouver un technicien</button>
                        <button type="button" class="btn btn-outline-secondary btn-lg px-4">En savoir plus</button>
                    </div>
                </div>
            </div>
        </div>
    </header> -->


    @yield('main')

<!--footer-->
    <footer>
        <div class="container text-center">
            <div class="row">
                <div class="col-md-12">
                    <h5>TechFinder</h5>
                    <p class="text-muted">Votre plateforme de services techniques de confiance.</p>
                    <hr class="bg-secondary">
                    <p class="mb-0">&copy; 3IL3 2023 - 2026 TechFinder. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
