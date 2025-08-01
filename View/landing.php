<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Archivers - Gestion documentaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #1a1a1a 0%, #333 100%);
            color: white;
            min-height: 100vh;
        }
        
        .hero-section {
            background-size: cover;
            background-position: center;
            position: relative;
            padding: 6rem 0;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(20, 20, 20, 0.8) 0%, rgba(50, 50, 50, 0.7) 100%);
            z-index: 1;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .brand-logo {
            font-size: 2rem;
            font-weight: bold;
        }
        
        .nav-link {
            color: rgba(255, 255, 255, 0.8);
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: white;
        }
        
        .btn-primary {
            background-color: #0e86d4;
            border-color: #0e86d4;
        }
        
        .btn-outline-light {
            border-width: 2px;
        }
        
        .main-heading {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
        }
        
        .description {
            font-size: 1.15rem;
            max-width: 650px;
            margin-bottom: 2rem;
        }
        
        .cta-buttons .btn {
            padding: 0.75rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            margin: 0.5rem;
        }
        
        .navbar-container {
            background-color: rgba(0, 0, 0, 0.4);
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .main-heading {
                font-size: 2.5rem;
            }
            
            .description {
                font-size: 1rem;
            }
            
            .hero-section {
                padding: 4rem 0;
            }
        }
    </style>
</head>
<body>
    <div class="hero-section">
        <div class="container hero-content">
            <!-- Navigation -->
            <nav class="navbar navbar-expand-lg navbar-dark py-3 navbar-container mb-5">
                <div class="container-fluid">
                    <a class="navbar-brand d-flex align-items-center" href="#">
                        <i class="bi bi-archive-fill text-primary me-2"></i>
                        <span class="brand-logo text-primary">Archivers</span>
                    </a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <a class="nav-link" href="#">Fonctionnalités</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Comment ça marche</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">Avantages</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">FAQ</a>
                            </li>
                        </ul>
                        <div class="d-flex">
                            <a href="login.php" class="btn btn-outline-light me-2">Connexion</a>
                            <a href="register.php" class="btn btn-primary">Créer un compte</a>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Hero Content -->
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <h1 class="main-heading">Simplifiez votre gestion documentaire</h1>
                    <p class="description">
                        Archivers vous offre une solution pour numériser, organiser et retrouver facilement tous vos documents importants. Dites adieu aux classeurs poussiéreux et aux heures perdues à chercher un document.
                    </p>
                    <div class="cta-buttons">
                        <a href="register.php" class="btn btn-primary btn-lg">Commencer gratuitement</a>
                        <a href="#" class="btn btn-outline-light btn-lg">Découvrir comment ça marche</a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                    <!-- This space is for the image shown in the background -->
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>